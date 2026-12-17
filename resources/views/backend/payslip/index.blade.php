@extends('backend.layouts.master')
@section('title', 'Payslip')

@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <!-- Page Title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">{{ !empty($can_manage_all) ? 'Employee Payslip' : 'My Payslip' }}</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                                <li class="breadcrumb-item active">{{ !empty($can_manage_all) ? 'Payslip' : 'My Payslip' }}</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4">
                    <i class="ri-checkbox-circle-line me-2"></i>{{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
                    <i class="ri-error-warning-line me-2"></i>{{ session('error') }}
                </div>
            @endif

            @if(empty($can_generate))
                <div class="alert alert-warning border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center">
                    <i class="ri-lock-line fs-3 me-3 text-warning"></i>
                    <div>
                        <h6 class="mb-1 fw-bold text-dark">Payslip Generation Ineligible</h6>
                        <div>{{ $tenure_notice ?? 'This employee has not completed a working month yet. Official monthly payslips will be available once the month completes.' }}</div>
                    </div>
                </div>
            @elseif(!empty($tenure_notice))
                <div class="alert alert-warning border-0 shadow-sm rounded-3 mb-4">
                    <i class="ri-information-line me-2"></i>{{ $tenure_notice }}
                </div>
            @endif

            <!-- Filter & Action Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom py-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <h5 class="card-title mb-0">
                                <i class="ri-file-text-line text-primary me-1"></i>
                                {{ !empty($can_manage_all) ? 'Generate Payslip' : 'Download My Payslip' }}
                            </h5>
                            <small class="text-muted">
                                {{ !empty($can_manage_all) ? 'Select an employee from Employee Module or a system user, with monthly or date-to-date cycle.' : 'Choose working month and year to view and download your official salary payslip.' }}
                            </small>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-light text-dark border border-secondary-subtle px-2 py-1 fs-12 fw-medium">
                                <i class="ri-calendar-check-line text-success me-1"></i> Joining: <strong>{{ $tenure['doj_display'] ?? '-' }}</strong>
                            </span>
                            <span class="badge {{ !empty($tenure['is_relieved']) ? 'bg-danger-subtle text-danger border border-danger' : 'bg-success-subtle text-success border border-success' }} px-2 py-1 fs-12 fw-medium">
                                <i class="{{ !empty($tenure['is_relieved']) ? 'ri-user-unfollow-line' : 'ri-user-follow-line' }} me-1"></i> Relieving: <strong>{{ $tenure['dor_display'] ?? 'Active / Present' }}</strong>
                            </span>
                            @if($target instanceof \App\Models\Employee && $target->isExternal())
                                <span class="badge bg-warning-subtle text-warning border border-warning px-2 py-1 fs-12 fw-semibold">
                                    <i class="ri-user-shared-line me-1"></i> External Users - Contract Employees
                                </span>
                            @else
                                <span class="badge bg-primary-subtle text-primary border border-primary px-2 py-1 fs-12 fw-semibold">
                                    <i class="ri-user-star-line me-1"></i> Internal Users - Szorzo employees
                                </span>
                            @endif
                            <span class="badge {{ $mode === 'Contract' ? 'bg-warning-subtle text-warning border border-warning' : ($mode === 'C2H' ? 'bg-info-subtle text-info border border-info' : 'bg-primary-subtle text-primary border border-primary') }} px-2 py-1 fs-12 fw-semibold">
                                <i class="ri-shield-user-line me-1"></i> Mode: {{ $mode_label }}
                            </span>
                            @if(!empty($client_name))
                                <span class="badge bg-secondary-subtle text-secondary border border-secondary px-2 py-1 fs-12">
                                    <i class="ri-building-line me-1"></i> Client: {{ $client_name }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.payslip.index') }}" id="payslipFilterForm" class="row g-3 align-items-end">
                        @if(!empty($can_manage_all))
                            <input type="hidden" name="employee_id" id="hiddenEmployeeId" value="{{ $selected_employee_id }}">

                            <!-- Employee Selection (Employee Module Only) -->
                            <!-- Employee Selection (Split: Internal Users vs External Users) -->
                            <div class="col-lg-4 col-md-6">
                                <label class="form-label fw-semibold">Select Employee</label>
                                <select id="targetSelector" name="employee_id" class="form-select">
                                    @if(isset($internal_employees) && $internal_employees->isNotEmpty())
                                        <optgroup label="Internal Users - Szorzo employees">
                                            @foreach($internal_employees as $emp)
                                                @php
                                                    $empMode = $emp->employment_mode ?: ($emp->mode?->mode ?: 'FTE');
                                                    $empCode = $emp->employee_no ?: ('SZ' . str_pad($emp->id, 3, '0', STR_PAD_LEFT));
                                                @endphp
                                                <option value="{{ $emp->id }}"
                                                    data-type="employee"
                                                    data-id="{{ $emp->id }}"
                                                    data-category="internal"
                                                    data-mode="{{ $empMode }}"
                                                    data-mode-label="{{ $emp->mode?->mode ?: $empMode }}"
                                                    data-is-hourly="0"
                                                    data-hourly-salary="0"
                                                    data-contract-from="{{ $emp->contract_from_date ? $emp->contract_from_date->format('Y-m-d') : '' }}"
                                                    data-contract-to="{{ $emp->contract_to_date ? $emp->contract_to_date->format('Y-m-d') : '' }}"
                                                    @selected($selected_employee_id == $emp->id)>
                                                    [{{ $empMode }}] {{ $emp->employee_name }} ({{ $empCode }})
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endif

                                    @if(isset($external_employees) && $external_employees->isNotEmpty())
                                        <optgroup label="External Users - Contract Employees">
                                            @foreach($external_employees as $emp)
                                                @php
                                                    $empMode = $emp->employment_mode ?: ($emp->mode?->mode ?: 'Contract');
                                                    $empCode = $emp->employee_no ?: ('SZ' . str_pad($emp->id, 3, '0', STR_PAD_LEFT));
                                                    $clientStr = $emp->client?->client ? ' (' . $emp->client->client . ')' : '';
                                                @endphp
                                                <option value="{{ $emp->id }}"
                                                    data-type="employee"
                                                    data-id="{{ $emp->id }}"
                                                    data-category="external"
                                                    data-mode="{{ $empMode }}"
                                                    data-mode-label="{{ $emp->mode?->mode ?: $empMode }}"
                                                    data-is-hourly="0"
                                                    data-hourly-salary="0"
                                                    data-contract-from="{{ $emp->contract_from_date ? $emp->contract_from_date->format('Y-m-d') : '' }}"
                                                    data-contract-to="{{ $emp->contract_to_date ? $emp->contract_to_date->format('Y-m-d') : '' }}"
                                                    @selected($selected_employee_id == $emp->id)>
                                                    [{{ $empMode }}] {{ $emp->employee_name }} ({{ $empCode }}){{ $clientStr }}
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endif

                                    @if((!isset($internal_employees) || $internal_employees->isEmpty()) && (!isset($external_employees) || $external_employees->isEmpty()) && (!isset($all_employees) || $all_employees->isEmpty()))
                                        <option value="">No employees found in Employee Module</option>
                                    @endif
                                </select>
                            </div>

                            <!-- Period Type Radio / Switch -->
                            <div class="col-lg-3 col-md-6">
                                <label class="form-label fw-semibold d-block">Period Type</label>
                                <div class="btn-group w-100" role="group">
                                    <input type="radio" class="btn-check" name="period_type" id="periodTypeMonth" value="monthly" @checked($is_full_calendar_month && empty(request('from_date')))>
                                    <label class="btn btn-outline-primary" for="periodTypeMonth"><i class="ri-calendar-line me-1"></i> Monthly (FTE)</label>

                                    <input type="radio" class="btn-check" name="period_type" id="periodTypeRange" value="range" @checked(!$is_full_calendar_month || !empty(request('from_date')))>
                                    <label class="btn btn-outline-primary" for="periodTypeRange"><i class="ri-calendar-2-line me-1"></i> Date to Date</label>
                                </div>
                            </div>

                            <!-- Date to Date Inputs -->
                            <div class="col-lg-2 col-md-3 period-range-container" style="{{ ($is_full_calendar_month && empty(request('from_date'))) ? 'display: none;' : '' }}">
                                <label class="form-label fw-semibold">From Date</label>
                                <input type="date" name="from_date" id="fromDateInput" class="form-control" value="{{ $from_date }}">
                            </div>

                            <div class="col-lg-2 col-md-3 period-range-container" style="{{ ($is_full_calendar_month && empty(request('from_date'))) ? 'display: none;' : '' }}">
                                <label class="form-label fw-semibold">To Date</label>
                                <input type="date" name="to_date" id="toDateInput" class="form-control" value="{{ $to_date }}">
                            </div>
                        @else
                            <!-- Employee Self-Service Profile Summary Banner -->
                            <div class="col-lg-5 col-md-12">
                                <label class="form-label fw-semibold text-muted small text-uppercase">Employee Information &amp; Tenure</label>
                                <div class="p-2 px-3 border rounded bg-light d-flex align-items-center gap-3">
                                    <div class="avatar-xs flex-shrink-0">
                                        <span class="avatar-title rounded-circle bg-primary-subtle text-primary fw-bold">
                                            {{ strtoupper(substr($name ?? 'E', 0, 2)) }}
                                        </span>
                                    </div>
                                    <div class="overflow-hidden">
                                        <div class="fw-bold text-dark text-truncate">{{ $name }}</div>
                                        <div class="small text-muted text-truncate">
                                            <span class="badge bg-secondary-subtle text-secondary px-1 py-0">{{ $employee_no ?: 'SZ Internal' }}</span>
                                            &bull; {{ $designation ?: 'Staff' }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Monthly Inputs (Month and Year Selection) - Restricted to Employee Working Tenure -->
                        <div class="col-lg-2 col-md-3 period-month-container" style="{{ (!empty($can_manage_all) && !$is_full_calendar_month && !empty(request('from_date'))) ? 'display: none;' : '' }}">
                            <label class="form-label fw-semibold">
                                <i class="ri-calendar-event-line text-primary me-1"></i> Choose Month
                            </label>
                            <select name="month" id="monthInput" class="form-select">
                                @php
                                    $validMonths = $tenure['available_months_by_year'][$year] ?? ($tenure['available_months_by_year'][$tenure['default_year']] ?? []);
                                @endphp
                                @forelse($validMonths as $m)
                                    <option value="{{ $m }}" @selected($month == $m)>
                                        {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                                    </option>
                                @empty
                                    <option value="{{ $month }}">{{ date('F', mktime(0, 0, 0, $month, 1)) }}</option>
                                @endforelse
                            </select>
                        </div>

                        <div class="col-lg-2 col-md-3 period-month-container" style="{{ (!empty($can_manage_all) && !$is_full_calendar_month && !empty(request('from_date'))) ? 'display: none;' : '' }}">
                            <label class="form-label fw-semibold">
                                <i class="ri-calendar-line text-primary me-1"></i> Choose Year
                            </label>
                            <select name="year" id="yearInput" class="form-select">
                                @forelse($tenure['available_years'] ?? [$year] as $y)
                                    <option value="{{ $y }}" @selected($year == $y)>{{ $y }}</option>
                                @empty
                                    <option value="{{ $year }}">{{ $year }}</option>
                                @endforelse
                            </select>
                        </div>

                        @if(!empty($can_manage_all) && !empty($is_hourly))
                            <div class="col-lg-2 col-md-3">
                                <label class="form-label fw-semibold">Worked Hours</label>
                                <input type="number" step="0.25" min="0" name="worked_hours" class="form-control" value="{{ $worked_hours }}" placeholder="e.g. 20.00">
                            </div>
                        @elseif(!empty($can_manage_all))
                            <div class="col-lg-2 col-md-3">
                                <label class="form-label fw-semibold">Leave Days (LOP)</label>
                                <input type="number" step="0.5" min="0" max="{{ $days_in_month }}" name="absent_days" id="absentDaysInput" class="form-control" value="{{ $absent_days }}" placeholder="e.g. 15.5">
                                <small class="text-muted d-block mt-1">Days Payable: <strong id="daysPayablePreview" class="text-primary">{{ \App\Services\PayslipService::formatDays($effective_work_days) }}</strong> / {{ $days_in_month }}</small>
                            </div>

                            <div class="col-lg-2 col-md-3">
                                <label class="form-label fw-semibold">OT Hours</label>
                                <input type="number" step="0.25" min="0" max="500" name="ot_hours" id="otHoursInput" class="form-control"
                                    value="{{ request()->filled('ot_hours') ? request('ot_hours') : (float) ($ot_hours ?? 0) }}"
                                    placeholder="e.g. 4.5" data-ot-rate="{{ (float) ($ot_hourly_rate ?? 0) }}">
                                <small class="text-muted d-block mt-1">
                                    OT Rate: <strong id="otRatePreview" class="text-dark">₹{{ number_format((float) ($ot_hourly_rate ?? 0), 2) }}/hr</strong>
                                    @if($target instanceof \App\Models\Employee && (float) ($ot_hourly_rate ?? 0) <= 0)
                                        <a href="{{ route('admin.employees.edit', $target->id) }}" class="text-primary ms-1" title="Set OT Fixed Amount in Employee">(Set)</a>
                                    @endif
                                </small>
                            </div>

                            <div class="col-lg-2 col-md-3">
                                <label class="form-label fw-semibold">Overtime Amount (INR)</label>
                                <input type="number" step="0.01" min="0" name="overtime_amount" id="overtimeAmountInput" class="form-control bg-light fw-semibold"
                                    value="{{ request()->filled('overtime_amount') ? request('overtime_amount') : number_format((float) ($overtime_amount ?? ($earnings['overtime']['actual'] ?? 0)), 2, '.', '') }}"
                                    placeholder="0.00">
                                <small class="text-muted d-block mt-1" id="otFormulaPreview">
                                    @if((float) ($ot_hours ?? 0) > 0 && (float) ($ot_hourly_rate ?? 0) > 0)
                                        <span class="text-success fw-semibold">{{ rtrim(rtrim(number_format((float) $ot_hours, 2, '.', ''), '0'), '.') }} hrs × ₹{{ number_format((float) $ot_hourly_rate, 2) }} = ₹{{ number_format((float) ($overtime_amount ?? ($earnings['overtime']['actual'] ?? 0)), 2) }}</span>
                                    @else
                                        Auto-calculates from OT Hours
                                    @endif
                                </small>
                            </div>
                        @endif

                        @if(!empty($can_manage_all))
                            <div class="col-lg-2 col-md-3">
                                <label class="form-label fw-semibold">Others ( PF ER + EE )</label>
                                <input type="number" step="0.01" min="0" name="others_pf_er_ee" id="othersPfErEeInput" class="form-control"
                                    value="{{ request()->filled('others_pf_er_ee') ? request('others_pf_er_ee') : number_format((float) ($others_pf_er_ee ?? ($deductions['others_pf_er_ee']['actual'] ?? 0)), 2, '.', '') }}"
                                    placeholder="0.00">
                                <small class="text-muted d-block mt-1">Deduction shown in right column</small>
                            </div>
                        @endif

                        <!-- Action Buttons -->
                        <div class="col-lg-auto col-md-auto d-flex flex-wrap gap-2 ms-auto">
                            <button type="submit" class="btn btn-primary" id="btnViewPayslip">
                                <i class="ri-eye-line align-bottom me-1"></i> View Payslip
                            </button>
                            @if(!empty($can_manage_all) && !empty($can_generate) && $target instanceof \App\Models\Employee)
                                <button type="button" class="btn btn-outline-primary" id="btnSaveOt" title="Save OT and Others (PF ER + EE) for this month">
                                    <i class="ri-save-line align-bottom me-1"></i> Save OT / Others
                                </button>
                            @endif

                            @php
                                $payslipQueryParams = request()->query();
                                if (!empty($can_manage_all)) {
                                    if ($target instanceof \App\Models\Employee) {
                                        $payslipQueryParams['employee_id'] = $target->id;
                                        unset($payslipQueryParams['candidate_id'], $payslipQueryParams['user_id']);
                                    } elseif ($target instanceof \App\Models\Candidate) {
                                        $payslipQueryParams['candidate_id'] = $target->id;
                                        unset($payslipQueryParams['employee_id'], $payslipQueryParams['user_id']);
                                    } elseif ($target instanceof \App\Models\User) {
                                        $payslipQueryParams['user_id'] = $target->id;
                                        unset($payslipQueryParams['employee_id'], $payslipQueryParams['candidate_id']);
                                    }
                                } else {
                                    unset($payslipQueryParams['employee_id'], $payslipQueryParams['candidate_id'], $payslipQueryParams['user_id']);
                                }
                                $payslipQueryParams['month'] = $month;
                                $payslipQueryParams['year'] = $year;
                            @endphp
                            @if(!empty($can_generate))
                                <a href="{{ route('admin.payslip.download', $payslipQueryParams) }}" id="btnDownloadPdf" class="btn btn-success">
                                    <i class="ri-download-2-line align-bottom me-1"></i> Download PDF
                                </a>

                                <a href="{{ route('admin.payslip.preview', $payslipQueryParams) }}" id="btnPrintPreview" target="_blank" class="btn btn-outline-secondary">
                                    <i class="ri-printer-line align-bottom me-1"></i> Print / Preview
                                </a>
                            @else
                                <button type="button" class="btn btn-secondary" disabled title="Payslip generation is locked until a completed month is available">
                                    <i class="ri-lock-line align-bottom me-1"></i> Payslip Locked
                                </button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            @if(!empty($can_generate))
            <!-- Attendance & Leave Breakdown Badges -->
            <div class="card border-0 shadow-sm bg-light-subtle mb-4">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                        <h6 class="fs-14 mb-0 fw-bold text-muted text-uppercase">
                            <i class="ri-calendar-check-line align-middle me-1"></i> Calculation &amp; Attendance Summary ({{ $period_subtitle }})
                        </h6>
                        <div class="d-flex align-items-center gap-2">
                            @if(!empty($contract_report_synced))
                                <span class="badge bg-success-subtle text-success border border-success px-2 py-1 fs-12">
                                    <i class="ri-check-double-line me-1"></i> Synced with Contract Report
                                </span>
                            @endif
                            @if(empty($is_hourly) && (float) ($ot_hours ?? 0) > 0)
                                <span class="badge bg-primary-subtle text-primary border border-primary px-2 py-1 fs-12">
                                    <i class="ri-time-line me-1"></i> OT: {{ $ot_hours }} hrs (₹{{ number_format((float) ($earnings['overtime']['actual'] ?? 0), 2) }})
                                </span>
                            @endif
                            <span class="fs-13 text-muted">
                                Mode: <strong class="text-dark">{{ $mode_label }}</strong> | Period: <strong class="text-dark">{{ $from_date_display }} to {{ $to_date_display }}</strong>
                            </span>
                        </div>
                    </div>
                    <div class="row g-3 text-center">
                        <div class="col-6 col-md-2">
                            <div class="p-2 border rounded bg-white">
                                <span class="fs-11 text-muted text-uppercase d-block">Period Days</span>
                                <span class="fs-16 fw-bold text-dark">{{ $period_days }}</span>
                            </div>
                        </div>
                        <div class="col-6 col-md-2">
                            <div class="p-2 border rounded bg-white">
                                <span class="fs-11 text-success text-uppercase d-block">Present Days</span>
                                <span class="fs-16 fw-bold text-success">{{ \App\Services\PayslipService::formatDays($present_days) }}</span>
                            </div>
                        </div>
                        <div class="col-6 col-md-2">
                            <div class="p-2 border rounded bg-white">
                                <span class="fs-11 text-danger text-uppercase d-block">{{ !empty($is_hourly) ? 'Worked Hours' : 'Leave Days (LOP)' }}</span>
                                <span class="fs-16 fw-bold text-danger">{{ !empty($is_hourly) ? number_format($worked_hours, 2) . ' hrs' : \App\Services\PayslipService::formatDays($lop) }}</span>
                            </div>
                        </div>
                        <div class="col-6 col-md-2">
                            <div class="p-2 border rounded bg-white">
                                <span class="fs-11 text-info text-uppercase d-block">{{ !empty($is_hourly) ? 'Hourly Billing Intake' : 'Monthly Base Intake' }}</span>
                                <span class="fs-16 fw-bold text-info">₹{{ number_format((float) $contract_intake, 2) }}</span>
                            </div>
                        </div>
                        <div class="col-6 col-md-2">
                            <div class="p-2 border rounded bg-white">
                                <span class="fs-11 text-warning text-uppercase d-block">{{ !empty($is_hourly) ? 'Billing Margin (' . number_format($revenue_percentage, 1) . '%)' : 'Leave Deduction' }}</span>
                                <span class="fs-16 fw-bold text-warning">₹{{ number_format((float) (!empty($is_hourly) ? $contract_revenue : $leave_deduction), 2) }}</span>
                            </div>
                        </div>
                        <div class="col-6 col-md-2">
                            <div class="p-2 border rounded bg-white border-primary">
                                <span class="fs-11 text-primary text-uppercase d-block fw-semibold">Net Payable Salary</span>
                                <span class="fs-16 fw-bold text-primary" id="summaryNetPayValue">₹{{ number_format((float) $net_pay, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payslip Paper Preview Card -->
            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-9">
                    <div class="card shadow">
                        <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">{{ $period_title }}</h5>
                            <span class="badge bg-success-subtle text-success fs-12" id="payslipHeaderNetPayBadge">Net Pay: INR {{ number_format($net_pay, 0) }}</span>
                        </div>
                        <div class="card-body p-4 bg-white">

                            <!-- Visual Paper Design Container -->
                            <div class="payslip-preview-container" style="border: 1.5px solid #000; width: 100%; margin: 0 auto; font-family: Arial, sans-serif; color: #000; font-size: 13px;">

                                <!-- Header -->
                                <table style="width: 100%; border-bottom: 1.5px solid #000; border-collapse: collapse;">
                                    <tr>
                                        <td style="width: 20%; padding: 12px 15px; vertical-align: middle;">
                                            @if(!empty($logo_base64))
                                                <img src="{{ $logo_base64 }}" style="width: 65px; height: auto;" alt="Szorzo">
                                            @else
                                                <img src="{{ asset('frontend/images/rhino-logo.png') }}" style="width: 65px; height: auto;" alt="Szorzo">
                                            @endif
                                            <div><img src="{{ asset('frontend/images/logo-bg.webp') }}" style="width: 65px; height: auto;" alt="Szorzo"></div>
                                        </td>
                                        <td style="width: 80%; text-align: center; padding: 12px 15% 12px 0;">
                                            <div style="font-size: 17px; font-weight: bold; margin-bottom: 4px;">M/s. SZORZO Technologies Private Limited</div>
                                            <div style="font-size: 13px; line-height: 1.4;">
                                                No 81/1, 82/2, 1st Floor, Clayworks Shankara Campus,<br>
                                                Doddakallasandra, Kanakapura Road, Bangalore - 560062
                                            </div>
                                            <div style="font-size: 15px; font-weight: bold; margin-top: 6px;">{{ $period_title }}</div>
                                        </td>
                                    </tr>
                                </table>

                                <!-- Employee Details Table -->
                                <table style="width: 100%; border-collapse: collapse;">
                                    <tr>
                                        <td style="width: 22%; border: 1px solid #000; padding: 6px 10px;">Employee No:</td>
                                        <td style="width: 30%; border: 1px solid #000; padding: 6px 10px;">{{ $employee_no }}</td>
                                        <td style="width: 20%; border: 1px solid #000; padding: 6px 10px;">{{ !empty($is_hourly) ? 'Worked Hours:' : 'OT Hours:' }}</td>
                                        <td style="width: 28%; border: 1px solid #000; padding: 6px 10px;" id="payslipPreviewOtHours">{{ $ot_hours }}</td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid #000; padding: 6px 10px;">Name:</td>
                                        <td style="border: 1px solid #000; padding: 6px 10px;">{{ $name }}</td>
                                        <td style="border: 1px solid #000; padding: 6px 10px;">{{ !empty($is_hourly) ? 'Leave Days:' : 'LOP:' }}</td>
                                        <td style="border: 1px solid #000; padding: 6px 10px;">{{ \App\Services\PayslipService::formatDays($lop) }}</td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid #000; padding: 6px 10px;">Father Name</td>
                                        <td style="border: 1px solid #000; padding: 6px 10px;">{{ $father_name }}</td>
                                        <td style="border: 1px solid #000; padding: 6px 10px;">Gender:</td>
                                        <td style="border: 1px solid #000; padding: 6px 10px;">{{ $gender }}</td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid #000; padding: 6px 10px;">Designation:</td>
                                        <td style="border: 1px solid #000; padding: 6px 10px; font-weight: bold;">{{ $designation }}</td>
                                        <td style="border: 1px solid #000; padding: 6px 10px;">PF No:</td>
                                        <td style="border: 1px solid #000; padding: 6px 10px;">{{ $pf_no }}</td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid #000; padding: 6px 10px;">Location:</td>
                                        <td style="border: 1px solid #000; padding: 6px 10px;">{{ $location }}</td>
                                        <td style="border: 1px solid #000; padding: 6px 10px;">PF UAN:</td>
                                        <td style="border: 1px solid #000; padding: 6px 10px;">{{ $pf_uan }}</td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid #000; padding: 6px 10px;">{{ !empty($is_hourly) ? 'Present Days:' : 'Effective Work Days:' }}</td>
                                        <td style="border: 1px solid #000; padding: 6px 10px;">{{ \App\Services\PayslipService::formatDays($effective_work_days) }}</td>
                                        <td style="border: 1px solid #000; padding: 6px 10px;">ESI No:</td>
                                        <td style="border: 1px solid #000; padding: 6px 10px;">{{ $esi_no }}</td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid #000; padding: 6px 10px;">Employment Mode:</td>
                                        <td style="border: 1px solid #000; padding: 6px 10px; font-weight: bold;">{{ $mode_label }}</td>
                                        <td style="border: 1px solid #000; padding: 6px 10px;">Client / Project:</td>
                                        <td style="border: 1px solid #000; padding: 6px 10px;">{{ $client_name ?: 'SZORZO In-House' }}</td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid #000; padding: 6px 10px;">Pay Period:</td>
                                        <td style="border: 1px solid #000; padding: 6px 10px;">{{ $from_date_display }} to {{ $to_date_display }}</td>
                                        <td style="border: 1px solid #000; padding: 6px 10px;">Period Days:</td>
                                        <td style="border: 1px solid #000; padding: 6px 10px;">{{ $period_days }} Days</td>
                                    </tr>
                                </table>

                                <!-- Earnings and Deductions Table -->
                                <table style="width: 100%; border-collapse: collapse;">
                                    <thead>
                                        <tr style="background: transparent;">
                                            <th style="width: 22%; border: 1px solid #000; padding: 6px 10px; font-weight: bold; text-align: left;">Earnings</th>
                                            <th style="width: 13%; border: 1px solid #000; padding: 6px 10px; font-weight: bold; text-align: left;">Full</th>
                                            <th style="width: 17%; border: 1px solid #000; padding: 6px 10px; font-weight: bold; text-align: left;">Actual</th>
                                            <th style="width: 20%; border: 1px solid #000; padding: 6px 10px; font-weight: bold; text-align: left;">Deductions</th>
                                            <th style="width: 28%; border: 1px solid #000; padding: 6px 10px; font-weight: bold; text-align: left;">Actual</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td style="border: 1px solid #000; padding: 5px 10px;">{{ $earnings['basic']['label'] }}</td>
                                            <td style="border: 1px solid #000; padding: 5px 10px;">{{ \App\Services\PayslipService::formatAmount($earnings['basic']['full']) }}</td>
                                            <td style="border: 1px solid #000; padding: 5px 10px;">{{ \App\Services\PayslipService::formatAmount($earnings['basic']['actual']) }}</td>
                                            <td style="border: 1px solid #000; padding: 5px 10px;">{{ $deductions['pf']['label'] }}</td>
                                            <td style="border: 1px solid #000; padding: 5px 10px;">{{ \App\Services\PayslipService::formatAmount($deductions['pf']['actual']) }}</td>
                                        </tr>
                                        <tr>
                                            <td style="border: 1px solid #000; padding: 5px 10px;">{{ $earnings['hra']['label'] }}</td>
                                            <td style="border: 1px solid #000; padding: 5px 10px;">{{ \App\Services\PayslipService::formatAmount($earnings['hra']['full']) }}</td>
                                            <td style="border: 1px solid #000; padding: 5px 10px;">{{ \App\Services\PayslipService::formatAmount($earnings['hra']['actual']) }}</td>
                                            <td style="border: 1px solid #000; padding: 5px 10px;">{{ $deductions['esi']['label'] }}</td>
                                            <td style="border: 1px solid #000; padding: 5px 10px;">{{ \App\Services\PayslipService::formatAmount($deductions['esi']['actual']) }}</td>
                                        </tr>
                                        <tr>
                                            <td style="border: 1px solid #000; padding: 5px 10px;">{{ $earnings['conveyance']['label'] }}</td>
                                            <td style="border: 1px solid #000; padding: 5px 10px;">{{ \App\Services\PayslipService::formatAmount($earnings['conveyance']['full']) }}</td>
                                            <td style="border: 1px solid #000; padding: 5px 10px;">{{ \App\Services\PayslipService::formatAmount($earnings['conveyance']['actual']) }}</td>
                                            <td style="border: 1px solid #000; padding: 5px 10px;">{{ $deductions['pt']['label'] }}</td>
                                            <td style="border: 1px solid #000; padding: 5px 10px;">{{ \App\Services\PayslipService::formatAmount($deductions['pt']['actual']) }}</td>
                                        </tr>
                                        <tr>
                                            <td style="border: 1px solid #000; padding: 5px 10px;">{{ $earnings['medical']['label'] }}</td>
                                            <td style="border: 1px solid #000; padding: 5px 10px;">{{ \App\Services\PayslipService::formatAmount($earnings['medical']['full']) }}</td>
                                            <td style="border: 1px solid #000; padding: 5px 10px;">{{ \App\Services\PayslipService::formatAmount($earnings['medical']['actual']) }}</td>
                                            <td style="border: 1px solid #000; padding: 5px 10px;">{{ $deductions['income_tax']['label'] }}</td>
                                            <td style="border: 1px solid #000; padding: 5px 10px;" id="payslipPreviewIncomeTaxActual">{{ \App\Services\PayslipService::formatAmount($deductions['income_tax']['actual']) }}</td>
                                        </tr>
                                        <tr>
                                            <td style="border: 1px solid #000; padding: 5px 10px;">{{ $earnings['special']['label'] }}</td>
                                            <td style="border: 1px solid #000; padding: 5px 10px;">{{ \App\Services\PayslipService::formatAmount($earnings['special']['full']) }}</td>
                                            <td style="border: 1px solid #000; padding: 5px 10px;">{{ \App\Services\PayslipService::formatAmount($earnings['special']['actual']) }}</td>
                                            <td style="border: 1px solid #000; padding: 5px 10px;">{{ $deductions['salary_advance']['label'] }}</td>
                                            <td style="border: 1px solid #000; padding: 5px 10px;">{{ \App\Services\PayslipService::formatAmount($deductions['salary_advance']['actual']) }}</td>
                                        </tr>
                                        <tr>
                                            <td style="border: 1px solid #000; padding: 5px 10px;">{{ $earnings['overtime']['label'] }}</td>
                                            <td style="border: 1px solid #000; padding: 5px 10px;" id="payslipPreviewOvertimeFull">{{ \App\Services\PayslipService::formatAmount($earnings['overtime']['full']) }}</td>
                                            <td style="border: 1px solid #000; padding: 5px 10px;" id="payslipPreviewOvertimeActual">{{ \App\Services\PayslipService::formatAmount($earnings['overtime']['actual']) }}</td>
                                            <td style="border: 1px solid #000; padding: 5px 10px;">{{ $deductions['fines']['label'] }}</td>
                                            <td style="border: 1px solid #000; padding: 5px 10px;">{{ \App\Services\PayslipService::formatAmount($deductions['fines']['actual']) }}</td>
                                        </tr>
                                        <tr>
                                            <td style="border: 1px solid #000; padding: 5px 10px;">{{ $earnings['lta']['label'] }}</td>
                                            <td style="border: 1px solid #000; padding: 5px 10px;">{{ \App\Services\PayslipService::formatAmount($earnings['lta']['full']) }}</td>
                                            <td style="border: 1px solid #000; padding: 5px 10px;">{{ \App\Services\PayslipService::formatAmount($earnings['lta']['actual']) }}</td>
                                            <td style="border: 1px solid #000; padding: 5px 10px;">{{ $deductions['lwf']['label'] }}</td>
                                            <td style="border: 1px solid #000; padding: 5px 10px;">{{ \App\Services\PayslipService::formatAmount($deductions['lwf']['actual']) }}</td>
                                        </tr>
                                        <tr>
                                            <td style="border: 1px solid #000; padding: 5px 10px;">{{ $earnings['arrears']['label'] }}</td>
                                            <td style="border: 1px solid #000; padding: 5px 10px;">{{ \App\Services\PayslipService::formatAmount($earnings['arrears']['full']) }}</td>
                                            <td style="border: 1px solid #000; padding: 5px 10px;">{{ \App\Services\PayslipService::formatAmount($earnings['arrears']['actual']) }}</td>
                                            <td style="border: 1px solid #000; padding: 5px 10px;">{{ $deductions['other']['label'] }}</td>
                                            <td style="border: 1px solid #000; padding: 5px 10px;">{{ \App\Services\PayslipService::formatAmount($deductions['other']['actual']) }}</td>
                                        </tr>
                                        <tr>
                                            <td style="border: 1px solid #000; padding: 5px 10px;">&nbsp;</td>
                                            <td style="border: 1px solid #000; padding: 5px 10px;">&nbsp;</td>
                                            <td style="border: 1px solid #000; padding: 5px 10px;">&nbsp;</td>
                                            <td style="border: 1px solid #000; padding: 5px 10px;">{{ $deductions['others_pf_er_ee']['label'] ?? 'Others ( PF ER + EE )' }}</td>
                                            <td style="border: 1px solid #000; padding: 5px 10px;" id="payslipPreviewOthersPfErEeActual">{{ \App\Services\PayslipService::formatAmount($deductions['others_pf_er_ee']['actual'] ?? 0) }}</td>
                                        </tr>
                                        <tr style="font-weight: bold;">
                                            <td style="border: 1px solid #000; padding: 6px 10px;">Total Earnings: INR.</td>
                                            <td style="border: 1px solid #000; padding: 6px 10px;" id="payslipPreviewTotalEarningsFull">{{ \App\Services\PayslipService::formatAmount($total_earnings_full) }}</td>
                                            <td style="border: 1px solid #000; padding: 6px 10px;" id="payslipPreviewTotalEarningsActual">{{ \App\Services\PayslipService::formatAmount($total_earnings_actual) }}</td>
                                            <td style="border: 1px solid #000; padding: 6px 10px;">Total Deductions: INR.</td>
                                            <td style="border: 1px solid #000; padding: 6px 10px;" id="payslipPreviewTotalDeductionsActual">{{ \App\Services\PayslipService::formatAmount($total_deductions_actual) }}</td>
                                        </tr>
                                    </tbody>
                                </table>

                                <!-- Net Pay Box -->
                                <div style="border: 1px solid #000; border-top: none; padding: 16px 10px; font-size: 14px; font-weight: normal;">
                                    Net Pay for the period: <strong class="fs-15 text-dark ms-1" id="payslipPreviewNetPay">{{ \App\Services\PayslipService::formatAmount($net_pay) }}</strong>
                                </div>

                                <!-- Remarks Box -->
                                <div style="border-top: 1px solid #000; padding: 8px 10px; font-size: 13px;">
                                    <strong>Remarks:</strong> {{ $remarks }}
                                </div>
                            </div>

                            <div style="text-align: center; font-size: 12px; margin-top: 12px; color: #555;">
                                This is a system generated pay slip and does not require signature.
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            @else
            <!-- Month Not Completed / Locked Empty State -->
            <div class="card border-0 shadow-sm text-center py-5 mb-4">
                <div class="card-body py-5">
                    <div class="avatar-lg mx-auto mb-3">
                        <div class="avatar-title bg-warning-subtle text-warning fs-1 rounded-circle" style="width: 72px; height: 72px; line-height: 72px; margin: 0 auto;">
                            <i class="ri-lock-2-line"></i>
                        </div>
                    </div>
                    <h4 class="text-dark fw-bold mb-2">Payslip Not Available Yet</h4>
                    <p class="text-muted mx-auto mb-3" style="max-width: 580px;">
                        {{ $tenure_notice ?? 'This employee has not completed a working month yet. Official monthly payslips will be available once the month completes.' }}
                    </p>
                    <div class="d-inline-flex gap-2 flex-wrap justify-content-center">
                        <span class="badge bg-light text-dark border px-3 py-2 fs-12">
                            <i class="ri-calendar-check-line text-success me-1"></i> Date of Joining: <strong>{{ $tenure['doj_display'] ?? '-' }}</strong>
                        </span>
                        <span class="badge bg-warning-subtle text-dark border border-warning px-3 py-2 fs-12">
                            <i class="ri-time-line text-warning me-1"></i> Status: <strong>Month Incomplete / In Progress</strong>
                        </span>
                    </div>
                </div>
            </div>
            @endif

        </div>
    </div>
</div>

@if(!empty($can_manage_all) && !empty($can_generate) && $target instanceof \App\Models\Employee)
    <form method="POST" action="{{ route('admin.payslip.save-overtime') }}" id="saveOvertimeForm" class="d-none">
        @csrf
        <input type="hidden" name="employee_id" value="{{ $target->id }}">
        <input type="hidden" name="month" id="saveOtMonth" value="{{ $month }}">
        <input type="hidden" name="year" id="saveOtYear" value="{{ $year }}">
        <input type="hidden" name="period_type" id="saveOtPeriodType" value="{{ ($is_full_calendar_month && empty(request('from_date'))) ? 'monthly' : 'range' }}">
        <input type="hidden" name="from_date" id="saveOtFromDate" value="{{ $from_date }}">
        <input type="hidden" name="to_date" id="saveOtToDate" value="{{ $to_date }}">
        <input type="hidden" name="absent_days" id="saveOtAbsentDays" value="{{ $absent_days }}">
        <input type="hidden" name="ot_hours" id="saveOtHours" value="{{ $ot_hours }}">
        <input type="hidden" name="overtime_amount" id="saveOtAmount" value="{{ $overtime_amount ?? ($earnings['overtime']['actual'] ?? 0) }}">
        <input type="hidden" name="others_pf_er_ee" id="saveOtOthersPfErEe" value="{{ $others_pf_er_ee ?? ($deductions['others_pf_er_ee']['actual'] ?? 0) }}">
    </form>
@endif
@endsection

@push('script')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const targetSelector = document.getElementById('targetSelector');
        const hiddenEmployeeId = document.getElementById('hiddenEmployeeId');
        const periodTypeMonth = document.getElementById('periodTypeMonth');
        const periodTypeRange = document.getElementById('periodTypeRange');
        const fromDateInput = document.getElementById('fromDateInput');
        const toDateInput = document.getElementById('toDateInput');
        const rangeContainers = document.querySelectorAll('.period-range-container');
        const monthContainers = document.querySelectorAll('.period-month-container');

        const monthInput = document.getElementById('monthInput');
        const yearInput = document.getElementById('yearInput');
        const absentDaysInput = document.getElementById('absentDaysInput');
        const daysPayablePreview = document.getElementById('daysPayablePreview');
        const otHoursInput = document.getElementById('otHoursInput');
        const overtimeAmountInput = document.getElementById('overtimeAmountInput');
        const othersPfErEeInput = document.getElementById('othersPfErEeInput');
        const otFormulaPreview = document.getElementById('otFormulaPreview');
        const btnSaveOt = document.getElementById('btnSaveOt');
        const btnDownloadPdf = document.getElementById('btnDownloadPdf');
        const btnPrintPreview = document.getElementById('btnPrintPreview');
        const tenureMonthsByYear = @json($tenure['available_months_by_year'] ?? []);
        const monthNames = [
            '', 'January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December'
        ];

        const baseRegularEarningsFull = {{ (float) (($total_earnings_full ?? 0) - ($earnings['overtime']['full'] ?? 0)) }};
        const baseRegularEarnings = {{ (float) (($total_earnings_actual ?? 0) - ($earnings['overtime']['actual'] ?? 0)) }};
        const isTdsSlip = {{ strtoupper(trim((string) ($employee?->salary_slip ?? ($candidate?->salary_slip ?? '')))) === 'TDS' ? 'true' : 'false' }};
        const baseNonTdsDeductions = {{ (float) (($total_deductions_actual ?? 0) - ($deductions['others_pf_er_ee']['actual'] ?? 0) - (strtoupper(trim((string) ($employee?->salary_slip ?? ($candidate?->salary_slip ?? '')))) === 'TDS' ? ($deductions['income_tax']['actual'] ?? 0) : 0)) }};
        const isHourlyEmployee = {{ !empty($is_hourly) ? 'true' : 'false' }};

        function formatPayslipAmount(val) {
            const num = parseFloat(val) || 0;
            if (Math.abs(num) < 0.005) return '00';
            if (Math.abs(num - Math.round(num)) < 0.005) return String(Math.round(num));
            return num.toFixed(2);
        }

        function formatHoursDisplay(val) {
            const num = parseFloat(val) || 0;
            if (num <= 0) return '0';
            if (Math.abs(num - Math.round(num)) < 0.005) return String(Math.round(num));
            return num.toFixed(2).replace(/0+$/, '').replace(/\.$/, '');
        }

        function updateLiveOtPreview(recalcFromHours = false) {
            let hrs = 0;
            let otAmt = 0;
            if (otHoursInput && overtimeAmountInput) {
                const otRate = parseFloat(otHoursInput.getAttribute('data-ot-rate') || '0') || 0;
                hrs = Math.max(0, parseFloat(otHoursInput.value || '0') || 0);

                if (recalcFromHours) {
                    if (otRate > 0) {
                        overtimeAmountInput.value = (hrs * otRate).toFixed(2);
                    } else if (hrs <= 0) {
                        overtimeAmountInput.value = '0.00';
                    }
                }

                otAmt = Math.max(0, parseFloat(overtimeAmountInput.value || '0') || 0);

                if (otFormulaPreview) {
                    if (hrs > 0 && otRate > 0) {
                        otFormulaPreview.innerHTML = '<span class="text-success fw-semibold">' + formatHoursDisplay(hrs) + ' hrs × ₹' + otRate.toFixed(2) + ' = ₹' + otAmt.toFixed(2) + '</span>';
                    } else if (otRate > 0) {
                        otFormulaPreview.textContent = 'Auto-calculates at ₹' + otRate.toFixed(2) + '/hr';
                    } else if (otAmt > 0) {
                        otFormulaPreview.innerHTML = '<span class="text-primary fw-semibold">Manual OT: ₹' + otAmt.toFixed(2) + '</span>';
                    } else {
                        otFormulaPreview.textContent = 'Set OT Fixed Amount in Employee or enter manually';
                    }
                }
            }

            const othersPfAmt = othersPfErEeInput ? Math.max(0, parseFloat(othersPfErEeInput.value || '0') || 0) : 0;

            const newTotalEarningsFull = isHourlyEmployee ? baseRegularEarningsFull : (baseRegularEarningsFull + otAmt);
            const newTotalEarnings = isHourlyEmployee ? baseRegularEarnings : (baseRegularEarnings + otAmt);
            const newTds = isTdsSlip ? Math.round(newTotalEarnings * 0.10 * 100) / 100 : 0;
            const newTotalDed = baseNonTdsDeductions + othersPfAmt + (isTdsSlip ? newTds : 0);
            const newNetPay = Math.max(0, Math.round((newTotalEarnings - newTotalDed) * 100) / 100);

            const elOtHours = document.getElementById('payslipPreviewOtHours');
            const elOtFull = document.getElementById('payslipPreviewOvertimeFull');
            const elOtAct = document.getElementById('payslipPreviewOvertimeActual');
            const elEarnFullTot = document.getElementById('payslipPreviewTotalEarningsFull');
            const elEarnTot = document.getElementById('payslipPreviewTotalEarningsActual');
            const elTaxAct = document.getElementById('payslipPreviewIncomeTaxActual');
            const elOthersPfAct = document.getElementById('payslipPreviewOthersPfErEeActual');
            const elDedTot = document.getElementById('payslipPreviewTotalDeductionsActual');
            const elNetPay = document.getElementById('payslipPreviewNetPay');
            const elHeaderBadge = document.getElementById('payslipHeaderNetPayBadge');
            const elSummaryNet = document.getElementById('summaryNetPayValue');

            if (!isHourlyEmployee) {
                if (elOtHours) elOtHours.textContent = formatHoursDisplay(hrs);
                if (elOtFull) elOtFull.textContent = formatPayslipAmount(otAmt);
                if (elOtAct) elOtAct.textContent = formatPayslipAmount(otAmt);
                if (elEarnFullTot) elEarnFullTot.textContent = formatPayslipAmount(newTotalEarningsFull);
                if (elEarnTot) elEarnTot.textContent = formatPayslipAmount(newTotalEarnings);
            }
            if (isTdsSlip && elTaxAct) elTaxAct.textContent = formatPayslipAmount(newTds);
            if (elOthersPfAct) elOthersPfAct.textContent = formatPayslipAmount(othersPfAmt);
            if (elDedTot) elDedTot.textContent = formatPayslipAmount(newTotalDed);
            if (elNetPay) elNetPay.textContent = formatPayslipAmount(newNetPay);
            if (elHeaderBadge) elHeaderBadge.textContent = 'Net Pay: INR ' + Math.round(newNetPay).toLocaleString('en-IN');
            if (elSummaryNet) elSummaryNet.textContent = '₹' + newNetPay.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});

            updateDownloadLinks();
        }

        function populateMonthsForYear(selectedYear, keepMonth = null) {
            if (!monthInput) return;
            const months = tenureMonthsByYear[selectedYear] || [];
            const currentVal = parseInt(keepMonth !== null ? keepMonth : monthInput.value, 10);

            monthInput.innerHTML = '';
            let selectedAssigned = false;
            months.forEach(function (m) {
                const opt = document.createElement('option');
                opt.value = m;
                opt.textContent = monthNames[m] || ('Month ' + m);
                if (m === currentVal) {
                    opt.selected = true;
                    selectedAssigned = true;
                }
                monthInput.appendChild(opt);
            });

            if (!selectedAssigned && months.length > 0) {
                monthInput.value = months[months.length - 1];
            }

            updateDownloadLinks();
        }

        function updateDownloadLinks() {
            const m = monthInput ? monthInput.value : '';
            const y = yearInput ? yearInput.value : '';

            [btnDownloadPdf, btnPrintPreview].forEach(btn => {
                if (!btn) return;
                try {
                    const url = new URL(btn.href, window.location.origin);
                    if (m) url.searchParams.set('month', m);
                    if (y) url.searchParams.set('year', y);
                    if (periodTypeRange && periodTypeRange.checked) {
                        url.searchParams.set('period_type', 'range');
                        if (fromDateInput?.value) url.searchParams.set('from_date', fromDateInput.value);
                        if (toDateInput?.value) url.searchParams.set('to_date', toDateInput.value);
                    } else if (periodTypeMonth && periodTypeMonth.checked) {
                        url.searchParams.set('period_type', 'monthly');
                        url.searchParams.delete('from_date');
                        url.searchParams.delete('to_date');
                    }
                    if (absentDaysInput && absentDaysInput.value !== '') {
                        url.searchParams.set('absent_days', absentDaysInput.value);
                    }
                    if (otHoursInput && otHoursInput.value !== '') {
                        url.searchParams.set('ot_hours', otHoursInput.value);
                    }
                    if (overtimeAmountInput && overtimeAmountInput.value !== '') {
                        url.searchParams.set('overtime_amount', overtimeAmountInput.value);
                    }
                    if (othersPfErEeInput && othersPfErEeInput.value !== '') {
                        url.searchParams.set('others_pf_er_ee', othersPfErEeInput.value);
                    }
                    btn.href = url.pathname + url.search;
                } catch (e) {}
            });
        }

        if (monthInput) {
            monthInput.addEventListener('change', updateDownloadLinks);
        }
        if (yearInput) {
            yearInput.addEventListener('change', function () {
                populateMonthsForYear(this.value);
            });
        }
        if (fromDateInput) fromDateInput.addEventListener('change', updateDownloadLinks);
        if (toDateInput) toDateInput.addEventListener('change', updateDownloadLinks);
        updateDownloadLinks();

        function togglePeriodDisplay(type) {
            if (type === 'range') {
                rangeContainers.forEach(el => el.style.display = '');
                monthContainers.forEach(el => el.style.display = 'none');
            } else {
                rangeContainers.forEach(el => el.style.display = 'none');
                monthContainers.forEach(el => el.style.display = '');
            }
            updateDownloadLinks();
        }

        if (periodTypeMonth) {
            periodTypeMonth.addEventListener('change', function () {
                if (this.checked) togglePeriodDisplay('monthly');
            });
        }

        if (periodTypeRange) {
            periodTypeRange.addEventListener('change', function () {
                if (this.checked) togglePeriodDisplay('range');
            });
        }

        if (targetSelector) {
            targetSelector.addEventListener('change', function () {
                const opt = this.options[this.selectedIndex];
                if (!opt) return;

                const id = opt.getAttribute('data-id') || this.value;
                const mode = opt.getAttribute('data-mode');
                const contractFrom = opt.getAttribute('data-contract-from');
                const contractTo = opt.getAttribute('data-contract-to');

                if (hiddenEmployeeId) hiddenEmployeeId.value = id;

                // Clear per-employee override inputs so previous employee values don't carry over
                if (absentDaysInput) absentDaysInput.disabled = true;
                if (otHoursInput) otHoursInput.disabled = true;
                if (overtimeAmountInput) overtimeAmountInput.disabled = true;
                if (othersPfErEeInput) othersPfErEeInput.disabled = true;

                // For Contract or C2H: switch to date-to-date range mode if contract dates are available
                if (mode === 'Contract' || mode === 'C2H') {
                    if (periodTypeRange) {
                        periodTypeRange.checked = true;
                        togglePeriodDisplay('range');
                    }
                    if (contractFrom && contractTo) {
                        if (fromDateInput) fromDateInput.value = contractFrom;
                        if (toDateInput) toDateInput.value = contractTo;
                    }
                }

                // Submit form to refresh payslip for selected employee
                if (this.form) {
                    this.form.submit();
                }
            });
        }

        if (absentDaysInput && daysPayablePreview) {
            absentDaysInput.addEventListener('input', function() {
                const periodDays = {{ (float) ($period_days ?? 30) }};
                const lop = parseFloat(this.value);
                if (!isNaN(lop) && lop >= 0) {
                    const payable = Math.max(0, periodDays - lop);
                    daysPayablePreview.textContent = (payable % 1 === 0) ? payable.toFixed(0) : payable.toFixed(1);
                } else {
                    daysPayablePreview.textContent = '{{ \App\Services\PayslipService::formatDays($effective_work_days) }}';
                }
                updateDownloadLinks();
            });
        }

        if (otHoursInput) {
            otHoursInput.addEventListener('input', function () {
                updateLiveOtPreview(true);
            });
        }

        if (overtimeAmountInput) {
            overtimeAmountInput.addEventListener('input', function () {
                updateLiveOtPreview(false);
            });
        }

        if (othersPfErEeInput) {
            othersPfErEeInput.addEventListener('input', function () {
                updateLiveOtPreview(false);
            });
        }

        if (btnSaveOt) {
            btnSaveOt.addEventListener('click', function () {
                const saveForm = document.getElementById('saveOvertimeForm');
                if (!saveForm) return;
                const sMonth = document.getElementById('saveOtMonth');
                const sYear = document.getElementById('saveOtYear');
                const sPeriodType = document.getElementById('saveOtPeriodType');
                const sFrom = document.getElementById('saveOtFromDate');
                const sTo = document.getElementById('saveOtToDate');
                const sAbsent = document.getElementById('saveOtAbsentDays');
                const sHours = document.getElementById('saveOtHours');
                const sAmt = document.getElementById('saveOtAmount');
                const sOthersPf = document.getElementById('saveOtOthersPfErEe');

                if (sMonth && monthInput) sMonth.value = monthInput.value;
                if (sYear && yearInput) sYear.value = yearInput.value;
                if (periodTypeRange && periodTypeRange.checked && fromDateInput?.value) {
                    const parts = fromDateInput.value.split('-');
                    if (parts.length === 3) {
                        if (sYear) sYear.value = String(parseInt(parts[0], 10));
                        if (sMonth) sMonth.value = String(parseInt(parts[1], 10));
                    }
                }
                if (sPeriodType) sPeriodType.value = (periodTypeRange && periodTypeRange.checked) ? 'range' : 'monthly';
                if (sFrom && fromDateInput) sFrom.value = fromDateInput.value;
                if (sTo && toDateInput) sTo.value = toDateInput.value;
                if (sAbsent && absentDaysInput) sAbsent.value = absentDaysInput.value;
                if (sHours && otHoursInput) sHours.value = otHoursInput.value || '0';
                if (sAmt && overtimeAmountInput) sAmt.value = overtimeAmountInput.value || '0';
                if (sOthersPf && othersPfErEeInput) sOthersPf.value = othersPfErEeInput.value || '0';

                saveForm.submit();
            });
        }
    });
</script>
@endpush
