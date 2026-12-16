<?php
namespace App\Http\Controllers\backend;
use App\Exports\AttendanceReportExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAttendanceRequest;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\EmployeeMonthlyOvertime;
use App\Models\LeaveRequest;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Maatwebsite\Excel\Facades\Excel;

class AttendanceController extends Controller
{
    use AuthorizesRequests;

    public function dashboard()
    {
        $this->authorize('read', Attendance::class);
        $today=now()->toDateString(); $eligible=User::eligibleForAttendance()->count();
        $counts=Attendance::eligible()->whereDate('attendance_date',$today)->selectRaw('status, COUNT(*) total')->groupBy('status')->pluck('total','status');
        $marked=(int)$counts->sum();
        $monthCounts=Attendance::eligible()->whereYear('attendance_date',now()->year)->whereMonth('attendance_date',now()->month)->selectRaw('status, COUNT(*) total')->groupBy('status')->pluck('total','status');
        return view('backend.attendance.dashboard',['eligible'=>$eligible,'counts'=>$counts,'unmarked'=>max(0,$eligible-$marked),'monthCounts'=>$monthCounts,'recentAttendance'=>Attendance::eligible()->with('user')->latest('updated_at')->limit(8)->get(),'recentLeaves'=>LeaveRequest::eligible()->with('user')->latest()->limit(8)->get()]);
    }

    public function index(Request $request)
    {
        $this->authorize('read', Attendance::class);
        $filters = $request->validate(['date'=>['nullable','date_format:Y-m-d'],'user_id'=>['nullable','integer'],'resource_type'=>['nullable','string','max:100'],'status'=>['nullable','in:'.implode(',',Attendance::STATUSES)]]);
        $date = $filters['date'] ?? now()->toDateString();
        $isHoliday = \App\Models\Holiday::whereDate('date', $date)->first();
        $users = User::employedOn($date)->with(['attendances'=>fn($q)=>$q->whereDate('attendance_date',$date)])->when($filters['user_id']??null,fn($q,$id)=>$q->whereKey($id))->when($filters['resource_type']??null,fn($q,$v)=>$q->where('resource_type',$v))->orderBy('name')->paginate(50)->withQueryString();
        $recent = Attendance::eligible()->with('user')->when($filters['status']??null,fn($q,$v)=>$q->where('status',$v))->when($filters['user_id']??null,fn($q,$id)=>$q->where('user_id',$id))->latest('attendance_date')->latest('id')->paginate(20,['*'],'recent_page')->withQueryString();
        $otEmployees = Employee::with(['mode', 'client'])->where('status', 1)->orderBy('employee_name')->get();
        $employeeOtRates = [];
        foreach ($users as $u) {
            $emp = $this->findMatchingEmployee($u, $otEmployees) ?? $u->linkedEmployee();
            $employeeOtRates[$u->id] = [
                'employee_id' => $emp?->id,
                'employee_no' => $emp?->employee_no ?? '—',
                'rate' => (float) ($emp?->overtime_hourly_rate ?? 0),
            ];
        }
        return view('backend.attendance.index',['users'=>$users,'recent'=>$recent,'date'=>$date,'isHoliday'=>$isHoliday,'filters'=>$filters,'allUsers'=>User::employedOn($date)->orderBy('name')->get(['id','name']),'resourceTypes'=>User::employedOn($date)->whereNotNull('resource_type')->distinct()->orderBy('resource_type')->pluck('resource_type'),'otEmployees'=>$otEmployees,'employeeOtRates'=>$employeeOtRates]);
    }

    public function store(StoreAttendanceRequest $request)
    {
        $data = $request->validated();
        $existingUserIds=Attendance::whereDate('attendance_date',$data['attendance_date'])->whereIn('user_id',collect($data['records'])->pluck('user_id'))->pluck('user_id');
        if($existingUserIds->isNotEmpty() && ! $request->user()->can('edit',Attendance::class)) abort(403,'You do not have permission to edit existing attendance.');
        $hasOtCol = $this->hasOtHoursColumn();
        DB::transaction(function () use ($data,$request,$hasOtCol) {
            foreach ($data['records'] as $record) {
                $values = collect($record)->only(['status','check_in','check_out','remarks'])->all();
                if (!in_array($values['status'],['present','half_day'],true)) $values['check_in']=$values['check_out']=null;

                if ($hasOtCol) {
                    $values['ot_hours'] = in_array($values['status'], ['absent', 'on_leave'], true)
                        ? 0.0
                        : (isset($record['ot_hours']) && is_numeric($record['ot_hours'])
                            ? round(max(0.0, (float) $record['ot_hours']), 2)
                            : 0.0);
                }
                
                $user = User::find($record['user_id']);
                $employee = $user?->linkedEmployee() ?? $user?->getOrCreateEmployee();
                $employeeId = $employee?->id;

                $attendance = null;
                if ($employeeId) {
                    $attendance = Attendance::where('employee_id', $employeeId)->whereDate('attendance_date', $data['attendance_date'])->first();
                }
                if (!$attendance) {
                    $attendance = Attendance::where('user_id', $record['user_id'])->whereDate('attendance_date', $data['attendance_date'])->first();
                }

                $previousOt = (float) ($attendance?->ot_hours ?? 0);

                $leaveRequestId = null;
                if ($values['status'] === 'on_leave') {
                    $leaveReq = LeaveRequest::where('user_id', $record['user_id'])
                        ->where('status', 'approved')
                        ->where('from_date', '<=', $data['attendance_date'])
                        ->where('to_date', '>=', $data['attendance_date'])
                        ->first();
                    $leaveRequestId = $leaveReq?->id ?? ($attendance?->leave_request_id);
                }

                $saveValues = $values + [
                    'employee_id' => $employeeId,
                    'user_id' => $record['user_id'],
                    'attendance_date' => $data['attendance_date'],
                    'marked_by' => $request->user()->id,
                    'leave_request_id' => $leaveRequestId,
                ];

                if (!empty($values['check_out'])) {
                    $saveValues['timer_status'] = Attendance::TIMER_COMPLETED;
                    if (!empty($values['check_in'])) {
                        $grossSecs = max(0, (int) \Carbon\Carbon::parse($data['attendance_date'] . ' ' . $values['check_in'])->diffInSeconds(\Carbon\Carbon::parse($data['attendance_date'] . ' ' . $values['check_out']), false));
                        $breakSecs = $attendance ? $attendance->combined_break_seconds : 0;
                        $saveValues['total_work_seconds'] = max(0, $grossSecs - $breakSecs);
                    }
                } elseif (!empty($values['check_in']) && (!$attendance || $attendance->timer_status === Attendance::TIMER_NOT_STARTED)) {
                    $saveValues['timer_status'] = Attendance::TIMER_RUNNING;
                }

                $attendance ? $attendance->update($saveValues) : Attendance::create($saveValues);

                if ($hasOtCol && $employee && abs($previousOt - (float) ($values['ot_hours'] ?? 0)) > 0.0001) {
                    EmployeeMonthlyOvertime::syncFromAttendance($employee, $data['attendance_date'], $request->user()->id);
                }
            }
        });
        return back()->with('success','Attendance saved successfully.');
    }

    public function update(Request $request, Attendance $attendance)
    {
        $this->authorize('edit', Attendance::class);
        abort_unless(User::eligibleForAttendance()->whereKey($attendance->user_id)->exists(),404);
        $data=$request->validate(['status'=>['required','in:'.implode(',',Attendance::STATUSES)],'check_in'=>['nullable','date_format:H:i'],'check_out'=>['nullable','date_format:H:i','after:check_in'],'ot_hours'=>['nullable','numeric','min:0','max:24'],'remarks'=>['nullable','string','max:1000']]);
        if (!in_array($data['status'],['present','half_day'],true)) $data['check_in']=$data['check_out']=null;

        $hasOtCol = $this->hasOtHoursColumn();
        $previousOt = (float) ($attendance->ot_hours ?? 0);
        if ($hasOtCol) {
            if (in_array($data['status'], ['absent', 'on_leave'], true)) {
                $data['ot_hours'] = 0.0;
            } elseif (array_key_exists('ot_hours', $data)) {
                $data['ot_hours'] = is_numeric($data['ot_hours']) ? round(max(0.0, (float) $data['ot_hours']), 2) : 0.0;
            }
        } else {
            unset($data['ot_hours']);
        }
        
        if (!$attendance->employee_id && $attendance->user) {
            $attendance->employee_id = $attendance->user->linkedEmployee()?->id ?? $attendance->user->getOrCreateEmployee()->id;
        }

        if (!empty($data['check_out'])) {
            $data['timer_status'] = Attendance::TIMER_COMPLETED;
            $inTime = $data['check_in'] ?? $attendance->check_in;
            if (!empty($inTime)) {
                $attDate = $attendance->attendance_date?->toDateString() ?? now()->toDateString();
                $grossSecs = max(0, (int) \Carbon\Carbon::parse($attDate . ' ' . $inTime)->diffInSeconds(\Carbon\Carbon::parse($attDate . ' ' . $data['check_out']), false));
                $breakSecs = $attendance->combined_break_seconds;
                $data['total_work_seconds'] = max(0, $grossSecs - $breakSecs);
            }
        } elseif (!empty($data['check_in']) && $attendance->timer_status === Attendance::TIMER_NOT_STARTED) {
            $data['timer_status'] = Attendance::TIMER_RUNNING;
        }

        $leaveRequestId = null;
        if ($data['status'] === 'on_leave') {
            $leaveReq = LeaveRequest::where('user_id', $attendance->user_id)
                ->where('status', 'approved')
                ->where('from_date', '<=', $attendance->attendance_date->toDateString())
                ->where('to_date', '>=', $attendance->attendance_date->toDateString())
                ->first();
            $leaveRequestId = $leaveReq?->id ?? $attendance->leave_request_id;
        }

        $attendance->update($data + ['marked_by' => $request->user()->id, 'leave_request_id' => $leaveRequestId]);
        if ($hasOtCol && $attendance->employee_id && array_key_exists('ot_hours', $data) && abs($previousOt - (float) $data['ot_hours']) > 0.0001) {
            $emp = $attendance->employee ?? Employee::find($attendance->employee_id);
            EmployeeMonthlyOvertime::syncFromAttendance($emp, $attendance->attendance_date->toDateString(), $request->user()->id);
        }
        return back()->with('success','Attendance updated successfully.');
    }

    public function monthly(Request $request)
    {
        $this->authorize('read', Attendance::class);
        $validated=$request->validate(['month'=>['nullable','integer','between:1,12'],'year'=>['nullable','integer','between:2000,2100'],'user_id'=>['nullable','integer']]);
        $month=(int)($validated['month']??now()->month); $year=(int)($validated['year']??now()->year);
        $start=CarbonImmutable::create($year,$month,1); $end=$start->endOfMonth(); $days=range(1,$start->daysInMonth);
        $startDate=$start->toDateString(); $endDate=$end->toDateString();
        $users=User::employedBetween($startDate,$endDate)->when($validated['user_id']??null,fn($q,$id)=>$q->whereKey($id))->with(['attendances'=>fn($q)=>$q->whereBetween('attendance_date',[$start,$end])])->orderBy('name')->paginate(25)->withQueryString();
        $holidaysMap = \App\Models\Holiday::whereYear('date', $year)->whereMonth('date', $month)->get()->keyBy(fn ($h) => (int) $h->date->day);
        $otEmployees = Employee::with(['mode', 'client'])->where('status', 1)->orderBy('employee_name')->get();
        $monthlyOtMap = $this->getMonthlyOvertimeMap($year, $month);
        $userEmployeeMap = [];
        foreach ($users as $u) {
            $userEmployeeMap[$u->id] = $this->findMatchingEmployee($u, $otEmployees) ?? $u->linkedEmployee();
        }
        return view('backend.attendance.monthly',compact('users','days','month','year','holidaysMap','otEmployees','monthlyOtMap','userEmployeeMap')+['allUsers'=>User::employedBetween($startDate,$endDate)->orderBy('name')->get(['id','name'])]);
    }

    public function monthlyExport(Request $request, string $format = 'xlsx')
    {
        $this->authorize('export', Attendance::class);
        abort_unless(in_array($format, ['csv', 'xlsx'], true), 404);

        $validated = $request->validate([
            'month' => ['nullable', 'integer', 'between:1,12'],
            'year' => ['nullable', 'integer', 'between:2000,2100'],
            'user_id' => ['nullable', 'integer'],
        ]);
        $month = (int) ($validated['month'] ?? now()->month);
        $year = (int) ($validated['year'] ?? now()->year);
        $start = CarbonImmutable::create($year, $month, 1);
        $end = $start->endOfMonth();
        $days = range(1, $start->daysInMonth);
        $startDate = $start->toDateString();
        $endDate = $end->toDateString();

        $users = User::employedBetween($startDate, $endDate)
            ->when($validated['user_id'] ?? null, fn ($q, $id) => $q->whereKey($id))
            ->with(['attendances' => fn ($q) => $q->whereBetween('attendance_date', [$start, $end])])
            ->orderBy('name')
            ->get();

        $monthName = date('F', mktime(0, 0, 0, $month, 1));
        $name = 'monthly-attendance-' . strtolower($monthName) . '-' . $year . '-' . now()->format('Ymd-His');
        $holidaysMap = \App\Models\Holiday::whereYear('date', $year)->whereMonth('date', $month)->get()->keyBy(fn ($h) => (int) $h->date->day);
        $monthlyOtMap = $this->getMonthlyOvertimeMap($year, $month);

        return Excel::download(
            new \App\Exports\AttendanceMonthlyExport($users, $days, $month, $year, $holidaysMap, $monthlyOtMap),
            $name . '.' . $format,
            $format === 'csv' ? \Maatwebsite\Excel\Excel::CSV : \Maatwebsite\Excel\Excel::XLSX
        );
    }

    public function saveMonthlyOvertime(Request $request)
    {
        abort_unless(
            $request->user()?->can('create', Attendance::class) || $request->user()?->can('edit', Attendance::class),
            403,
            'You do not have permission to update overtime.'
        );

        $data = $request->validate([
            'employee_id' => ['required', 'integer', 'exists:employees,id'],
            'month' => ['required', 'integer', 'between:1,12'],
            'year' => ['required', 'integer', 'between:2000,2100'],
            'ot_hours' => ['required', 'numeric', 'min:0', 'max:500'],
            'ot_amount' => ['nullable', 'numeric', 'min:0'],
        ]);

        if (! $this->hasMonthlyOvertimeTable()) {
            $msg = 'Overtime table not migrated yet. Please run php artisan migrate.';
            return $request->expectsJson()
                ? response()->json(['success' => false, 'message' => $msg], 422)
                : back()->with('error', $msg);
        }

        $employee = Employee::findOrFail($data['employee_id']);
        $rate = (float) ($employee->overtime_hourly_rate ?? 0);
        $otHours = round((float) $data['ot_hours'], 2);
        $otAmount = (isset($data['ot_amount']) && is_numeric($data['ot_amount']))
            ? round((float) $data['ot_amount'], 2)
            : round($otHours * $rate, 2);

        $record = EmployeeMonthlyOvertime::saveMonthlyOvertime(
            $employee,
            (int) $data['year'],
            (int) $data['month'],
            $otHours,
            $rate > 0 ? $rate : null,
            $otAmount,
            'attendance',
            $request->user()->id
        );

        $msg = sprintf(
            'Overtime saved for %s (%s %d): %s hrs = INR %s.',
            $employee->employee_name,
            date('F', mktime(0, 0, 0, (int) $data['month'], 1)),
            (int) $data['year'],
            rtrim(rtrim(number_format($otHours, 2, '.', ''), '0'), '.'),
            number_format((float) $record->ot_amount, 2)
        );

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $msg,
                'data' => $record,
            ]);
        }

        return back()->with('success', $msg);
    }

    public function report(Request $request)
    {
        $this->authorize('read', Attendance::class);
        [$records,$filters,$users,$summary,$timeMetrics,$employeeTotals]=$this->reportRecords($request,true);
        return view('backend.attendance.report',compact('records','filters','users','summary','timeMetrics','employeeTotals'));
    }

    public function export(Request $request,string $format)
    {
        $this->authorize('export', Attendance::class);
        abort_unless(in_array($format,['csv','xlsx','pdf','print'],true),404);
        [$records,$filters,$users,$summary,$timeMetrics,$employeeTotals]=$this->reportRecords($request,false); $name='attendance-report-'.now()->format('Ymd-His');
        if ($format==='pdf') return Pdf::loadView('backend.attendance.pdf',compact('records','filters','timeMetrics','employeeTotals'))->setPaper('a4','landscape')->download($name.'.pdf');
        if ($format==='print') return view('backend.attendance.pdf',compact('records','filters','timeMetrics','employeeTotals')+['print'=>true]);
        return Excel::download(new AttendanceReportExport($records,$employeeTotals),$name.'.'.$format, $format==='csv'?\Maatwebsite\Excel\Excel::CSV:\Maatwebsite\Excel\Excel::XLSX);
    }

    private function reportRecords(Request $request,bool $paginate): array
    {
        $filters=$request->validate(['from_date'=>['nullable','date_format:Y-m-d'],'to_date'=>['nullable','date_format:Y-m-d','after_or_equal:from_date'],'month'=>['nullable','integer','between:1,12'],'year'=>['nullable','integer','between:2000,2100'],'user_id'=>['nullable','integer'],'status'=>['nullable','in:'.implode(',',Attendance::STATUSES)]]);
        $query=Attendance::eligible()->with(['user','employee','leaveRequest'])->when($filters['user_id']??null,fn($q,$v)=>$q->where('user_id',$v))->when($filters['status']??null,fn($q,$v)=>$q->where('status',$v))->when($filters['from_date']??null,fn($q,$v)=>$q->whereDate('attendance_date','>=',$v))->when($filters['to_date']??null,fn($q,$v)=>$q->whereDate('attendance_date','<=',$v))->when($filters['month']??null,fn($q,$v)=>$q->whereMonth('attendance_date',$v))->when($filters['year']??null,fn($q,$v)=>$q->whereYear('attendance_date',$v))->latest('attendance_date')->latest('id');
        $summary=(clone $query)->reorder()->selectRaw('status, COUNT(*) total')->groupBy('status')->pluck('total','status');

        // Fetch all matching records across filtered dates to calculate accurate totals (not just first 50 paginated rows)
        $allFilteredRecords = (clone $query)->get();

        // Resolve first attendance date per user / employee
        // Rule: Only calculate required hours starting from the employee's first attendance date!
        $userFirstDates = [];
        $employeeFirstDates = [];

        try {
            $userFirstDates = Attendance::where(function ($q) {
                    $q->whereIn('status', ['present', 'half_day'])
                      ->orWhereNotNull('check_in')
                      ->orWhere('total_work_seconds', '>', 0);
                })
                ->whereNotNull('user_id')
                ->selectRaw('user_id, MIN(attendance_date) as first_date')
                ->groupBy('user_id')
                ->pluck('first_date', 'user_id')
                ->all();

            $employeeFirstDates = Attendance::where(function ($q) {
                    $q->whereIn('status', ['present', 'half_day'])
                      ->orWhereNotNull('check_in')
                      ->orWhere('total_work_seconds', '>', 0);
                })
                ->whereNotNull('employee_id')
                ->selectRaw('employee_id, MIN(attendance_date) as first_date')
                ->groupBy('employee_id')
                ->pluck('first_date', 'employee_id')
                ->all();
        } catch (\Throwable $e) {}

        $recordsGrouped = $allFilteredRecords->groupBy(fn ($r) => $r->user_id ? 'u_' . $r->user_id : ('e_' . $r->employee_id));
        $resolvedFirstDates = [];

        foreach ($recordsGrouped as $k => $recs) {
            $sample = $recs->first();
            $fDate = null;
            if ($sample->user_id && isset($userFirstDates[$sample->user_id])) {
                $fDate = $userFirstDates[$sample->user_id];
            } elseif ($sample->employee_id && isset($employeeFirstDates[$sample->employee_id])) {
                $fDate = $employeeFirstDates[$sample->employee_id];
            }

            $empObj = $sample->employee ?? $sample->user?->linkedEmployee();
            $joinDate = $empObj?->date_of_joining ? \Carbon\Carbon::parse($empObj->date_of_joining)->toDateString() : null;

            if ($joinDate) {
                $fDate = $fDate ? min($fDate, $joinDate) : $joinDate;
            }

            if (!$fDate) {
                $activeRec = $recs->filter(fn ($r) => !empty($r->check_in) || in_array($r->status, ['present', 'half_day'], true) || $r->current_work_seconds > 0)->sortBy('attendance_date')->first();
                $fDate = $activeRec?->attendance_date?->toDateString() ?? $recs->sortBy('attendance_date')->first()?->attendance_date?->toDateString();
            }

            $resolvedFirstDates[$k] = $fDate;
        }

        $totalWorkSeconds = 0;
        $totalRequiredSeconds = 0;
        $totalBreakSeconds = 0;
        $totalLunchSeconds = 0;
        $totalOtHours = 0.0;
        $employeeTotals = [];

        foreach ($allFilteredRecords as $rec) {
            $workSecs = $rec->current_work_seconds;
            $otHrs = (float) ($rec->ot_hours ?? 0);
            $totalWorkSeconds += $workSecs;
            $totalBreakSeconds += $rec->break_seconds;
            $totalLunchSeconds += $rec->lunch_seconds;
            $totalOtHours += $otHrs;

            $empKey = $rec->user_id ? 'u_' . $rec->user_id : ('e_' . $rec->employee_id);
            $empFirstDate = $resolvedFirstDates[$empKey] ?? null;

            $recDate = $rec->attendance_date instanceof \Carbon\CarbonInterface
                ? $rec->attendance_date->toDateString()
                : substr((string) $rec->attendance_date, 0, 10);

            // Calculation Rules:
            // 1. Only start calculating required hours from the employee's first attendance date
            // 2. Do NOT calculate required hours for leave dates (status === 'on_leave' or approved leave request)
            // 3. Do NOT calculate required hours for week offs or holidays
            $isBeforeFirstDate = $empFirstDate && ($recDate < $empFirstDate);
            $isLeaveDate = ($rec->status === 'on_leave') || !empty($rec->leave_request_id);
            $isOffDay = in_array($rec->status, ['week_off', 'holiday'], true);

            $dayReqSecs = 0;
            if (!$isBeforeFirstDate && !$isLeaveDate && !$isOffDay) {
                $dayReqSecs = ($rec->status === 'half_day') ? (4 * 3600) : (8 * 3600);
            }
            $totalRequiredSeconds += $dayReqSecs;
            if (!isset($employeeTotals[$empKey])) {
                $employeeTotals[$empKey] = [
                    'employee_id' => $rec->employee_id,
                    'user_id' => $rec->user_id,
                    'name' => $rec->display_name,
                    'employee_no' => $rec->employee_no,
                    'email' => $rec->user?->email ?? $rec->employee?->official_mail ?? '—',
                    'total_work_seconds' => 0,
                    'total_required_seconds' => 0,
                    'total_ot_hours' => 0.0,
                    'total_break_seconds' => 0,
                    'total_lunch_seconds' => 0,
                    'total_combined_seconds' => 0,
                    'total_records' => 0,
                    'present_count' => 0,
                    'half_day_count' => 0,
                    'absent_count' => 0,
                    'leave_count' => 0,
                    'holiday_count' => 0,
                    'week_off_count' => 0,
                ];
            }
            $employeeTotals[$empKey]['total_work_seconds'] += $workSecs;
            $employeeTotals[$empKey]['total_required_seconds'] += $dayReqSecs;
            $employeeTotals[$empKey]['total_ot_hours'] += $otHrs;
            $employeeTotals[$empKey]['total_break_seconds'] += $rec->break_seconds;
            $employeeTotals[$empKey]['total_lunch_seconds'] += $rec->lunch_seconds;
            $employeeTotals[$empKey]['total_combined_seconds'] += $rec->combined_break_seconds;
            $employeeTotals[$empKey]['total_records']++;

            if ($rec->status === 'present') {
                $employeeTotals[$empKey]['present_count']++;
            } elseif ($rec->status === 'half_day') {
                $employeeTotals[$empKey]['half_day_count']++;
            } elseif ($rec->status === 'absent') {
                $employeeTotals[$empKey]['absent_count']++;
            } elseif ($rec->status === 'on_leave') {
                $employeeTotals[$empKey]['leave_count']++;
            } elseif ($rec->status === 'holiday') {
                $employeeTotals[$empKey]['holiday_count']++;
            } elseif ($rec->status === 'week_off') {
                $employeeTotals[$empKey]['week_off_count']++;
            }
        }

        foreach ($employeeTotals as &$emp) {
            $emp['formatted_work_time'] = Attendance::formatSecondsToTime($emp['total_work_seconds']);
            $emp['formatted_work_human'] = Attendance::formatSecondsHuman($emp['total_work_seconds']);
            $emp['formatted_required_time'] = Attendance::formatSecondsToTime($emp['total_required_seconds']);
            $emp['formatted_required_human'] = Attendance::formatSecondsHuman($emp['total_required_seconds']);
            $emp['worked_vs_required_time'] = $emp['formatted_work_time'] . ' / ' . $emp['formatted_required_time'];
            $emp['worked_vs_required_human'] = $emp['formatted_work_human'] . ' / ' . $emp['formatted_required_human'];
            $emp['formatted_break_human'] = Attendance::formatSecondsHuman($emp['total_break_seconds']);
            $emp['formatted_lunch_human'] = Attendance::formatSecondsHuman($emp['total_lunch_seconds']);
            $emp['formatted_combined_break_human'] = Attendance::formatSecondsHuman($emp['total_combined_seconds']);
            $workDays = $emp['present_count'] + ($emp['half_day_count'] * 0.5);
            $emp['avg_daily_work_seconds'] = $workDays > 0 ? (int) round($emp['total_work_seconds'] / $workDays) : 0;
            $emp['avg_daily_work_formatted'] = Attendance::formatSecondsHuman($emp['avg_daily_work_seconds']);
        }
        unset($emp);

        $records = $paginate ? $query->paginate(50)->withQueryString() : $allFilteredRecords;

        $timeMetrics = [
            'total_work_seconds' => $totalWorkSeconds,
            'total_required_seconds' => $totalRequiredSeconds,
            'total_ot_hours' => round($totalOtHours, 2),
            'total_work_time' => Attendance::formatSecondsToTime($totalWorkSeconds),
            'total_required_time' => Attendance::formatSecondsToTime($totalRequiredSeconds),
            'total_work_formatted' => Attendance::formatSecondsHuman($totalWorkSeconds),
            'total_required_formatted' => Attendance::formatSecondsHuman($totalRequiredSeconds),
            'total_break_seconds' => $totalBreakSeconds,
            'total_lunch_seconds' => $totalLunchSeconds,
            'total_combined_seconds' => $totalBreakSeconds + $totalLunchSeconds,
            'total_break_formatted' => Attendance::formatSecondsHuman($totalBreakSeconds),
            'total_lunch_formatted' => Attendance::formatSecondsHuman($totalLunchSeconds),
            'total_combined_break_formatted' => Attendance::formatSecondsHuman($totalBreakSeconds + $totalLunchSeconds),
        ];

        return [$records,$filters,User::eligibleForAttendance()->orderBy('name')->get(['id','name']),$summary,$timeMetrics,$employeeTotals];
    }

    private function hasOtHoursColumn(): bool
    {
        try {
            return Schema::hasColumn('attendances', 'ot_hours');
        } catch (\Throwable) {
            return false;
        }
    }

    private function hasMonthlyOvertimeTable(): bool
    {
        try {
            return Schema::hasTable('employee_monthly_overtimes');
        } catch (\Throwable) {
            return false;
        }
    }

    private function getMonthlyOvertimeMap(int $year, int $month)
    {
        try {
            if (! $this->hasMonthlyOvertimeTable()) {
                return collect();
            }
            return EmployeeMonthlyOvertime::where('year', $year)
                ->where('month', $month)
                ->get()
                ->keyBy('employee_id');
        } catch (\Throwable) {
            return collect();
        }
    }

    private function findMatchingEmployee(User $user, $employees): ?Employee
    {
        $email = mb_strtolower(trim((string) $user->email));
        if ($email !== '') {
            $match = $employees->first(function ($emp) use ($email) {
                return mb_strtolower(trim((string) $emp->official_mail)) === $email
                    || mb_strtolower(trim((string) $emp->personal_mail)) === $email;
            });
            if ($match) {
                return $match;
            }
        }
        if (! empty($user->ref)) {
            $match = $employees->firstWhere('employee_no', $user->ref);
            if ($match) {
                return $match;
            }
        }
        $name = mb_strtolower(trim((string) $user->name));
        return $name !== '' ? $employees->first(fn ($emp) => mb_strtolower(trim((string) $emp->employee_name)) === $name) : null;
    }
}
