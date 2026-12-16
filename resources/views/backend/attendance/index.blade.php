@extends('backend.layouts.master')
@section('title','Daily Attendance')
@section('content')
@include('backend.attendance._styles')
<div class="main-content atl-shell"><div class="page-content"><div class="container-fluid">
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2"><div><h3 class="mb-1">Daily Attendance</h3><p class="text-muted mb-0">Unmarked users are outlined in red.</p></div><div class="btn-group">@if(auth()->user()?->can('create',\App\Models\Attendance::class) || auth()->user()?->can('edit',\App\Models\Attendance::class))<button type="button" class="btn btn-primary" onclick="openMonthlyOtModal('', {{ (int) \Carbon\Carbon::parse($date)->month }}, {{ (int) \Carbon\Carbon::parse($date)->year }})"><i class="ri-time-line me-1"></i>Monthly OT Entry</button>@endif<a class="btn btn-outline-dark" href="{{route('admin.attendance.dashboard')}}">Dashboard</a><a class="btn btn-outline-dark" href="{{route('admin.attendance.monthly')}}">Monthly</a><a class="btn btn-outline-dark" href="{{route('admin.attendance.report')}}">Reports</a></div></div>
<div class="card atl-card mb-4"><div class="card-body"><form method="GET" class="row g-2"><div class="col-md-3"><input class="form-control" type="date" name="date" value="{{$date}}"></div><div class="col-md-3"><select class="form-select" name="user_id"><option value="">All users</option>@foreach($allUsers as $u)<option value="{{$u->id}}" @selected(($filters['user_id']??'')==$u->id)>{{$u->name}}</option>@endforeach</select></div><div class="col-md-3"><select class="form-select" name="resource_type"><option value="">All resource types</option>@foreach($resourceTypes as $type)<option @selected(($filters['resource_type']??'')===$type)>{{$type}}</option>@endforeach</select></div><div class="col-md-3 d-flex gap-2"><button class="btn btn-dark flex-grow-1">Apply</button><a class="btn btn-light" href="{{route('admin.attendance.index')}}">Reset</a></div></form></div></div>
@if(!empty($isHoliday))
<div class="alert alert-info border-0 shadow-sm d-flex align-items-center mb-3">
    <i class="ri-calendar-event-fill fs-20 me-2 text-primary"></i>
    <div>
        <strong>Holiday Notice:</strong> {{\Carbon\Carbon::parse($date)->format('d F Y')}} is marked as <strong>{{ $isHoliday->title }}</strong> ({{ $isHoliday->type ?: 'Company Holiday' }}). Unmarked users automatically default to <strong>Holiday</strong>.
    </div>
</div>
@endif
@can('create',\App\Models\Attendance::class)<form method="POST" action="{{route('admin.attendance.store')}}">@csrf<input type="hidden" name="attendance_date" value="{{$date}}"><div class="card atl-card"><div class="card-header d-flex flex-wrap justify-content-between gap-2"><h5 class="mb-0">Users for {{\Carbon\Carbon::parse($date)->format('d F Y')}}</h5><div class="d-flex gap-2"><select id="bulk-status" class="form-select form-select-sm"><option value="">Bulk status…</option>@foreach(\App\Models\Attendance::STATUSES as $s)<option value="{{$s}}" @selected(!empty($isHoliday) && $s==='holiday')>{{ucwords(str_replace('_',' ',$s))}}</option>@endforeach</select><button class="btn btn-success btn-sm" type="submit">Save Attendance</button></div></div><div class="table-responsive"><table class="table attendance-table mb-0"><thead><tr><th>Employee / User</th><th>Resource Type</th><th>Status</th><th>Timer / Time</th><th>Check In</th><th>Check Out</th><th style="min-width: 145px;">OT Hours</th><th>Remarks</th></tr></thead><tbody>
@forelse($users as $user)
    @php
        $a = $user->attendances->first();
        $statusVal = $a ? $a->status : (!empty($isHoliday) ? 'holiday' : 'present');
        $remarksVal = $a ? $a->remarks : (!empty($isHoliday) ? ('Holiday: ' . $isHoliday->title) : '');
        $otInfo = $employeeOtRates[$user->id] ?? ['employee_no' => $user->linkedEmployee()?->employee_no ?? '—', 'rate' => (float) ($user->linkedEmployee()?->overtime_hourly_rate ?? 0)];
        $otRate = (float) ($otInfo['rate'] ?? 0);
        $otVal = old("records.{$loop->index}.ot_hours", ($a && (float) ($a->ot_hours ?? 0) > 0) ? $a->formatted_ot_hours : '');
        $otNumeric = is_numeric($otVal) ? (float) $otVal : 0.0;
        $otCalcAmt = round($otNumeric * $otRate, 2);
    @endphp
    <tr class="{{$a?'':'table-danger'}}">
        <td>
            <strong>{{$user->name}}</strong> <span class="badge bg-secondary-subtle text-secondary fs-11">{{ $otInfo['employee_no'] ?? '—' }}</span><br>
            <small class="text-muted">{{$user->email}}</small>
            <input type="hidden" name="records[{{$loop->index}}][user_id]" value="{{$user->id}}">
        </td>
        <td>{{$user->resource_type?:'—'}}</td>
        <td>
            <select class="form-select status-select" name="records[{{$loop->index}}][status]" required>
                @foreach(\App\Models\Attendance::STATUSES as $s)
                    <option value="{{$s}}" @selected($statusVal===$s)>{{ucwords(str_replace('_',' ',$s))}}</option>
                @endforeach
            </select>
        </td>
        <td>
            @if($a)
                <span class="badge bg-light text-dark border">{{ ucwords(str_replace('_',' ',$a->timer_status ?? 'not_started')) }}</span>
                @if($a->working_minutes > 0)
                    <br><small class="text-muted">{{ sprintf('%02dh %02dm', intdiv($a->working_minutes, 60), $a->working_minutes % 60) }}</small>
                @endif
            @else
                <span class="text-muted">—</span>
            @endif
        </td>
        <td><input type="time" class="form-control" name="records[{{$loop->index}}][check_in]" value="{{substr((string)$a?->check_in,0,5)}}"></td>
        <td><input type="time" class="form-control" name="records[{{$loop->index}}][check_out]" value="{{substr((string)$a?->check_out,0,5)}}"></td>
        <td>
            <input type="number" step="0.25" min="0" max="24" class="form-control form-control-sm ot-hours-input" name="records[{{$loop->index}}][ot_hours]" value="{{ $otVal }}" placeholder="0" data-ot-rate="{{ $otRate }}">
            <small class="d-block mt-1 ot-amount-preview {{ $otCalcAmt > 0 ? 'text-success fw-semibold' : 'text-muted' }}">
                @if($otNumeric > 0 && $otRate > 0)
                    ₹{{ number_format($otCalcAmt, 2) }} <span class="text-muted fw-normal">(@ ₹{{ number_format($otRate, 0) }}/hr)</span>
                @elseif($otRate > 0)
                    Rate: ₹{{ number_format($otRate, 0) }}/hr
                @elseif($otNumeric > 0)
                    <span class="text-warning">OT rate not set</span>
                @else
                    —
                @endif
            </small>
        </td>
        <td><input class="form-control" name="records[{{$loop->index}}][remarks]" value="{{$remarksVal}}" maxlength="1000"></td>
    </tr>
@empty
    <tr><td colspan="8" class="text-center p-4">No eligible users found.</td></tr>
@endforelse
</tbody></table></div><div class="card-footer">{{$users->links('pagination::bootstrap-5')}}</div></div></form>@endcan
<div class="card atl-card mt-4"><div class="card-header"><h5 class="mb-0">Latest Records</h5></div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Date</th><th>Employee / User</th><th>Status</th><th>Timer</th><th>Times</th><th>OT Hours</th><th>Remarks</th></tr></thead><tbody>@foreach($recent as $a)<tr><td>{{$a->attendance_date->format('d M Y')}}</td><td><strong>{{$a->display_name}}</strong> <small class="text-muted">({{$a->employee_no}})</small></td><td><span class="status-badge s-{{$a->status}}">{{ucwords(str_replace('_',' ',$a->status))}}</span></td><td><span class="badge bg-light text-dark border">{{ ucwords(str_replace('_',' ',$a->timer_status ?? 'not_started')) }}</span></td><td>{{$a->check_in?:'—'}} – {{$a->check_out?:'—'}}</td><td>{{ (float) ($a->ot_hours ?? 0) > 0 ? ($a->formatted_ot_hours . ' hrs') : '—' }}</td><td>{{$a->remarks?:'—'}}</td></tr>@endforeach</tbody></table></div><div class="card-footer">{{$recent->links('pagination::bootstrap-5')}}</div></div>
@if(auth()->user()?->can('create',\App\Models\Attendance::class) || auth()->user()?->can('edit',\App\Models\Attendance::class))
@include('backend.attendance._monthly_ot_modal', ['otEmployees' => $otEmployees ?? collect(), 'defaultOtMonth' => (int) \Carbon\Carbon::parse($date)->month, 'defaultOtYear' => (int) \Carbon\Carbon::parse($date)->year])
@endif
</div></div></div>
@endsection
@section('script')<script>
document.getElementById('bulk-status')?.addEventListener('change',e=>document.querySelectorAll('.status-select').forEach(s=>s.value=e.target.value));
document.querySelectorAll('.ot-hours-input').forEach(function (input) {
    input.addEventListener('input', function () {
        const rate = parseFloat(this.getAttribute('data-ot-rate') || '0') || 0;
        const hrs = parseFloat(this.value || '0') || 0;
        const preview = this.closest('td')?.querySelector('.ot-amount-preview');
        if (!preview) return;
        if (hrs > 0 && rate > 0) {
            preview.className = 'd-block mt-1 ot-amount-preview text-success fw-semibold';
            preview.innerHTML = '₹' + (hrs * rate).toFixed(2) + ' <span class="text-muted fw-normal">(@ ₹' + rate.toFixed(0) + '/hr)</span>';
        } else if (rate > 0) {
            preview.className = 'd-block mt-1 ot-amount-preview text-muted';
            preview.textContent = 'Rate: ₹' + rate.toFixed(0) + '/hr';
        } else if (hrs > 0) {
            preview.className = 'd-block mt-1 ot-amount-preview text-warning';
            preview.textContent = 'OT rate not set';
        } else {
            preview.className = 'd-block mt-1 ot-amount-preview text-muted';
            preview.textContent = '—';
        }
    });
});
</script>@endsection
