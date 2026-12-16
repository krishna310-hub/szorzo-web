<!-- Monthly Employee OT Entry Modal (Works for both Internal & External/Contract Employees) -->
<div class="modal fade" id="monthlyOtEntryModal" tabindex="-1" aria-labelledby="monthlyOtEntryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('admin.attendance.monthly-overtime') }}" class="modal-content border-0 shadow">
            @csrf
            <div class="modal-header bg-primary text-white py-3">
                <h5 class="modal-title text-white mb-0" id="monthlyOtEntryModalLabel">
                    <i class="ri-time-line me-1"></i> Enter Employee Overtime (OT)
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label for="modalOtEmployeeId" class="form-label fw-semibold">Select Employee <span class="text-danger">*</span></label>
                    <select class="form-select" name="employee_id" id="modalOtEmployeeId" required>
                        <option value="" data-ot-rate="0">-- Choose Employee --</option>
                        @foreach(($otEmployees ?? collect()) as $otEmp)
                            @php
                                $otEmpMode = $otEmp->employment_mode ?: ($otEmp->mode?->mode ?: 'FTE');
                                $otEmpCode = $otEmp->employee_no ?: ('SZ' . str_pad($otEmp->id, 3, '0', STR_PAD_LEFT));
                                $otEmpRate = (float) ($otEmp->overtime_hourly_rate ?? 0);
                            @endphp
                            <option value="{{ $otEmp->id }}" data-ot-rate="{{ $otEmpRate }}">
                                [{{ $otEmpMode }}] {{ $otEmp->employee_name }} ({{ $otEmpCode }}) — ₹{{ number_format($otEmpRate, 2) }}/hr
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label for="modalOtMonth" class="form-label fw-semibold">Month</label>
                        <select class="form-select" name="month" id="modalOtMonth" required>
                            @for($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" @selected(($defaultOtMonth ?? now()->month) == $m)>
                                    {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                                </option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-6">
                        <label for="modalOtYear" class="form-label fw-semibold">Year</label>
                        <input type="number" class="form-control" name="year" id="modalOtYear" min="2000" max="2100" value="{{ $defaultOtYear ?? now()->year }}" required>
                    </div>
                </div>

                <div class="row g-3 mb-2">
                    <div class="col-md-6">
                        <label for="modalOtHours" class="form-label fw-semibold">OT Hours <span class="text-danger">*</span></label>
                        <input type="number" step="0.25" min="0" max="500" class="form-control" name="ot_hours" id="modalOtHours" value="0" placeholder="e.g. 5.5" required>
                    </div>
                    <div class="col-md-6">
                        <label for="modalOtRateDisplay" class="form-label fw-semibold">Employee OT Rate / Hr</label>
                        <div class="input-group">
                            <span class="input-group-text">₹</span>
                            <input type="text" class="form-control bg-light" id="modalOtRateDisplay" value="0.00" readonly>
                        </div>
                    </div>
                </div>

                <div class="mb-2">
                    <label for="modalOtAmount" class="form-label fw-semibold">Auto-Calculated OT Amount (INR)</label>
                    <div class="input-group">
                        <span class="input-group-text">₹</span>
                        <input type="number" step="0.01" min="0" class="form-control fw-bold text-success bg-light" name="ot_amount" id="modalOtAmount" value="0.00" placeholder="0.00">
                    </div>
                    <small class="text-muted d-block mt-1" id="modalOtFormulaText">
                        Enter OT Hours to auto-calculate using the Employee's OT Fixed Amount.
                    </small>
                </div>
            </div>
            <div class="modal-footer bg-light py-2">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">
                    <i class="ri-save-line me-1"></i> Save Overtime
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalEl = document.getElementById('monthlyOtEntryModal');
    const empSelect = document.getElementById('modalOtEmployeeId');
    const hoursInput = document.getElementById('modalOtHours');
    const rateDisplay = document.getElementById('modalOtRateDisplay');
    const amountInput = document.getElementById('modalOtAmount');
    const formulaText = document.getElementById('modalOtFormulaText');
    const monthSelect = document.getElementById('modalOtMonth');
    const yearInput = document.getElementById('modalOtYear');

    function recalcModalOt() {
        if (!empSelect || !hoursInput || !amountInput) return;
        const opt = empSelect.options[empSelect.selectedIndex];
        const rate = parseFloat(opt?.getAttribute('data-ot-rate') || '0') || 0;
        const hours = parseFloat(hoursInput.value || '0') || 0;

        if (rateDisplay) {
            rateDisplay.value = rate.toFixed(2);
        }

        if (rate > 0) {
            const total = Math.max(0, hours * rate);
            amountInput.value = total.toFixed(2);
            if (formulaText) {
                formulaText.innerHTML = hours > 0
                    ? `<span class="text-success fw-semibold">${hours} hrs × ₹${rate.toFixed(2)}/hr = ₹${total.toFixed(2)}</span> (will reflect on Payslip)`
                    : `Employee OT Rate is ₹${rate.toFixed(2)}/hr.`;
            }
        } else {
            if (hours <= 0) {
                amountInput.value = '0.00';
            }
            if (formulaText) {
                formulaText.innerHTML = empSelect.value
                    ? '<span class="text-warning">OT Fixed Amount not set in Employee profile (you can still enter amount manually or set rate in Employee Edit).</span>'
                    : 'Select an employee and enter OT Hours to auto-calculate.';
            }
        }
    }

    empSelect?.addEventListener('change', recalcModalOt);
    hoursInput?.addEventListener('input', recalcModalOt);

    window.openMonthlyOtModal = function (employeeId = '', month = null, year = null, otHours = null) {
        if (empSelect && employeeId) empSelect.value = String(employeeId);
        if (monthSelect && month !== null) monthSelect.value = String(month);
        if (yearInput && year !== null) yearInput.value = String(year);
        if (hoursInput && otHours !== null) hoursInput.value = String(otHours);
        recalcModalOt();
        if (modalEl && window.bootstrap) {
            if (modalEl.parentElement !== document.body) {
                document.body.appendChild(modalEl);
            }
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        }
    };
});
</script>
