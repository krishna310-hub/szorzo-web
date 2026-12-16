@extends('backend.layouts.master')
@section('title', 'Monthly Attendance')
@section('content')
@include('backend.attendance._styles')
<div class="main-content atl-shell">
    <div class="page-content">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <h3 class="mb-0">Monthly Attendance</h3>
                <div class="d-flex gap-2">
                    @if(auth()->user()?->can('create', \App\Models\Attendance::class) || auth()->user()?->can('edit', \App\Models\Attendance::class))
                        <button type="button" class="btn btn-primary" onclick="openMonthlyOtModal('', {{ $month }}, {{ $year }})">
                            <i class="ri-time-line me-1"></i> Enter OT
                        </button>
                    @endif
                    <a class="btn btn-success" href="{{ route('admin.attendance.monthly.export', ['month' => $month, 'year' => $year, 'user_id' => request('user_id')]) }}">
                        <i class="ri-file-excel-2-line me-1"></i> Export Excel
                    </a>
                    <a class="btn btn-outline-dark" href="{{ route('admin.attendance.dashboard') }}">Dashboard</a>
                </div>
            </div>

            <div class="card atl-card mb-3">
                <div class="card-body">
                    <form class="row g-2">
                        <div class="col-md-3">
                            <select name="month" class="form-select">
                                @for($m = 1; $m <= 12; $m++)
                                    <option value="{{ $m }}" @selected($month === $m)>{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-2">
                            <input name="year" type="number" min="2000" max="2100" value="{{ $year }}" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <select name="user_id" class="form-select">
                                <option value="">All users</option>
                                @foreach($allUsers as $u)
                                    <option value="{{ $u->id }}" @selected(request('user_id') == $u->id)>{{ $u->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-dark w-100">View</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="mb-3 d-flex flex-wrap gap-2">
                @foreach(['present' => 'P', 'absent' => 'A', 'half_day' => 'HD', 'on_leave' => 'L', 'holiday' => 'H', 'week_off' => 'WO', 'unmarked' => '—'] as $s => $code)
                    <span class="status-badge s-{{ $s }}">{{ $code }} {{ ucwords(str_replace('_', ' ', $s)) }}</span>
                @endforeach
            </div>

            <div class="card atl-card">
                <div class="table-responsive">
                    <table class="table table-bordered attendance-table mb-0">
                        <thead>
                            <tr>
                                <th>User</th>
                                @foreach($days as $day)
                                    @php
                                        $hHead = $holidaysMap[$day] ?? null;
                                    @endphp
                                    <th class="calendar-cell {{ $hHead ? 'table-warning text-dark fw-bold' : '' }}" title="{{ $hHead ? 'Holiday: '.$hHead->title : '' }}">{{ $day }}</th>
                                @endforeach
                                <th>P</th>
                                <th>A</th>
                                <th>HD</th>
                                <th>L</th>
                                <th>H</th>
                                <th>WO</th>
                                <th>UM</th>
                                <th>Working</th>
                                <th>Total Hours (Worked / Req)</th>
                                <th>OT Hours / Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                                @php
                                    $map = $user->attendances->keyBy(fn($a) => (int)$a->attendance_date->day);
                                    $totals = array_fill_keys(\App\Models\Attendance::STATUSES, 0);
                                    $unmarked = 0;
                                @endphp
                                <tr>
                                    <td><strong>{{ $user->name }}</strong></td>
                                    @foreach($days as $day)
                                        @php
                                            $att = $map->get($day);
                                            $hInfo = $holidaysMap[$day] ?? null;
                                            $status = $att?->status;
                                            if (!$status || $status === 'unmarked') {
                                                $status = $hInfo ? 'holiday' : 'unmarked';
                                            }
                                            if ($status === 'unmarked') {
                                                $unmarked++;
                                            } else {
                                                $totals[$status] = ($totals[$status] ?? 0) + 1;
                                            }
                                            $titleText = $hInfo ? ('Holiday: ' . $hInfo->title) : ucwords(str_replace('_', ' ', $status));
                                        @endphp
                                        <td class="calendar-cell">
                                            <span class="calendar-dot s-{{ $status }}" title="{{ $titleText }}">
                                                {{ ['present' => 'P', 'absent' => 'A', 'half_day' => '½', 'on_leave' => 'L', 'holiday' => 'H', 'week_off' => 'W', 'unmarked' => '—'][$status] ?? '—' }}
                                            </span>
                                        </td>
                                    @endforeach
                                    <td>{{ $totals['present'] ?? 0 }}</td>
                                    <td>{{ $totals['absent'] ?? 0 }}</td>
                                    <td>{{ $totals['half_day'] ?? 0 }}</td>
                                    <td>{{ $totals['on_leave'] ?? 0 }}</td>
                                    <td>{{ $totals['holiday'] ?? 0 }}</td>
                                    <td>{{ $totals['week_off'] ?? 0 }}</td>
                                    <td>{{ $unmarked }}</td>
                                    <td>{{ ($totals['present'] ?? 0) + ($totals['half_day'] ?? 0) * 0.5 }}</td>
                                    <td class="font-monospace fw-bold text-dark">
                                        @php
                                            $mWork = $user->attendances->sum(fn($a) => $a->current_work_seconds);
                                            $uFirstDate = $user->attendances->filter(fn($a) => !empty($a->check_in) || in_array($a->status, ['present', 'half_day'], true) || $a->current_work_seconds > 0)->min(fn($a) => $a->attendance_date?->toDateString()) ?? ($user->employee?->date_of_joining ? \Carbon\Carbon::parse($user->employee->date_of_joining)->toDateString() : null);
                                            $mReq = $user->attendances->sum(function($a) use ($uFirstDate) {
                                                $aDate = $a->attendance_date?->toDateString();
                                                if ($uFirstDate && $aDate && $aDate < $uFirstDate) return 0;
                                                if (in_array($a->status, ['week_off', 'holiday', 'on_leave'], true) || !empty($a->leave_request_id)) return 0;
                                                return $a->status === 'half_day' ? 14400 : 28800;
                                            });
                                        @endphp
                                        {{ \App\Models\Attendance::formatSecondsHuman($mWork) }} / {{ \App\Models\Attendance::formatSecondsHuman($mReq) }}
                                    </td>
                                    <td>
                                        @php
                                            $linkedEmp = $userEmployeeMap[$user->id] ?? $user->linkedEmployee();
                                            $monthlyOt = ($linkedEmp && isset($monthlyOtMap)) ? $monthlyOtMap->get($linkedEmp->id) : null;
                                            $userOtHours = $monthlyOt ? (float) $monthlyOt->ot_hours : round((float) $user->attendances->sum('ot_hours'), 2);
                                            $userOtRate = (float) ($monthlyOt?->ot_hourly_rate ?? ($linkedEmp?->overtime_hourly_rate ?? 0));
                                            $userOtAmount = $monthlyOt ? (float) $monthlyOt->ot_amount : round($userOtHours * $userOtRate, 2);
                                        @endphp
                                        <div class="d-flex align-items-center justify-content-between gap-2">
                                            <div>
                                                <span class="fw-semibold {{ $userOtHours > 0 ? 'text-primary' : 'text-muted' }}">{{ rtrim(rtrim(number_format($userOtHours, 2, '.', ''), '0'), '.') ?: '0' }}h</span>
                                                @if($userOtAmount > 0)
                                                    <small class="d-block text-success fw-semibold">₹{{ number_format($userOtAmount, 2) }}</small>
                                                @endif
                                            </div>
                                            @if($linkedEmp && (auth()->user()->can('create', \App\Models\Attendance::class) || auth()->user()->can('edit', \App\Models\Attendance::class)))
                                                <button type="button" class="btn btn-xs btn-outline-primary py-0 px-1" title="Update OT Hours"
                                                    onclick="openMonthlyOtModal({{ $linkedEmp->id }}, {{ $month }}, {{ $year }}, {{ $userOtHours }})">
                                                    <i class="ri-edit-line"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">
                    {{ $users->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>
@if(auth()->user()?->can('create', \App\Models\Attendance::class) || auth()->user()?->can('edit', \App\Models\Attendance::class))
@include('backend.attendance._monthly_ot_modal', ['otEmployees' => $otEmployees ?? collect(), 'defaultOtMonth' => $month, 'defaultOtYear' => $year])
@endif
@endsection
