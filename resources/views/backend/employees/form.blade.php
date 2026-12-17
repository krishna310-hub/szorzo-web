<div class="row">
    <div class="col-12">
        <h4 class="mt-4 mb-3 text-primary">Personal Information</h4>
    </div>
    <div class="col-md-4">
        <label for="employee_name" class="form-label">Employee Name</label>
        <input type="text" class="form-control" id="employee_name" name="employee_name"
            value="{{ old('employee_name', $employee->employee_name ?? '') }}" placeholder="Enter employee name">
        @error('employee_name')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>

    @if(!empty($employee->employee_image))
    <div class="modal fade" id="employeeImageModal" tabindex="-1" aria-labelledby="employeeImageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="employeeImageModalLabel">
                        Employee Image
                    </h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body text-center">
                    <img src="{{ asset('uploads/employees/'.$employee->employee_image) }}"
                        class="img-fluid rounded"
                        alt="Employee Image">
                </div>

            </div>
        </div>
    </div>
    @endif
    @unless($publicEmployeeForm ?? false)
    <div class="col-md-4">
        <label for="employee_image" class="form-label">Employee Image
            @if(!empty($employee->employee_image))
                <a href="#" data-bs-toggle="modal" data-bs-target="#employeeImageModal" class="ms-2">
                    <i class="ri-image-line fs-5"></i>
                </a>
            @endif
        </label>
        <input type="file" class="form-control" id="employee_image" name="employee_image" accept="image/*">
        @error('employee_image')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    @endunless
    <div class="col-md-4">
        <label for="dob" class="form-label">Date of Birth</label>
        <input type="date" class="form-control" id="dob" name="dob"
            value="{{ old('dob', $employee->dob ?? '') }}">
        @error('dob')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-md-4 mt-3">
        <label for="gender" class="form-label">Gender</label>
        <select class="form-select" id="gender" name="gender">
            <option value="">Select Gender</option>
            <option value="Male" {{ old('gender', $employee->gender ?? '') == 'Male' ? 'selected' : '' }}>Male
            </option>
            <option value="Female" {{ old('gender', $employee->gender ?? '') == 'Female' ? 'selected' : '' }}>Female
            </option>
            <option value="Other" {{ old('gender', $employee->gender ?? '') == 'Other' ? 'selected' : '' }}>Other
            </option>
        </select>
        @error('gender')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-md-4 mt-3">
        <label for="marital_status" class="form-label">Marital Status</label>
        <select class="form-select" id="marital_status" name="marital_status">
            <option value="">Select Marital Status</option>
            <option value="Single"
                {{ old('marital_status', $employee->marital_status ?? '') == 'Single' ? 'selected' : '' }}>Single
            </option>
            <option value="Married"
                {{ old('marital_status', $employee->marital_status ?? '') == 'Married' ? 'selected' : '' }}>Married
            </option>
        </select>
        @error('marital_status')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-md-4 mt-3">
        <label for="nationality" class="form-label">Nationality</label>
        <input type="text" class="form-control" id="nationality" name="nationality" placeholder="Enter nationality"
            value="{{ old('nationality', $employee->nationality ?? '') }}">
        @error('nationality')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-md-4 mt-3">
        <label for="blood_group" class="form-label">Blood Group</label>
        <input type="text" class="form-control" id="blood_group" name="blood_group" placeholder="Enter blood group"
            value="{{ old('blood_group', $employee->blood_group ?? '') }}">
        @error('blood_group')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-12 mt-5">
        <h4 class="mt-4 mb-3 text-primary">Employee Details</h4>
    </div>
    @unless($publicEmployeeForm ?? false)
    <div class="col-md-4">
        <label for="employee_no" class="form-label">Employee ID</label>
        <input type="text" class="form-control" id="employee_no" name="employee_no" placeholder="Enter employee id"
            value="{{ old('employee_no', $employee->employee_no ?? '') }}">
        @error('employee_no')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    @endunless
    <div class="col-md-4">
        <label for="designation" class="form-label">Designation</label>
        <input type="text" class="form-control" id="designation" name="designation" placeholder="Enter designation"
            value="{{ old('designation', $employee->designation ?? '') }}">
        @error('designation')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    @unless($publicEmployeeForm ?? false)
    <div class="col-md-4">
        <label for="employment_type" class="form-label">Employment Type</label>
        <select class="form-select" id="employment_type" name="employment_type">
            <option value="">Select Employment Type</option>
            <option value="Internal" {{ old('employment_type', $employee->employment_type ?? '') == 'Internal' ? 'selected' : '' }}>Internal</option>
            <option value="External" {{ old('employment_type', $employee->employment_type ?? '') == 'External' ? 'selected' : '' }}>External</option>
        </select>
        @error('employment_type')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-md-4 mt-3">
        <label for="salary_slip" class="form-label">Salary Slip</label>
        <select class="form-select" id="salary_slip" name="salary_slip">
            <option value="">Select Salary Slip</option>
            <option value="TDS" {{ old('salary_slip', $employee->salary_slip ?? '') == 'TDS' ? 'selected' : '' }}>TDS</option>
            <option value="PF" {{ old('salary_slip', $employee->salary_slip ?? '') == 'PF' ? 'selected' : '' }}>PF</option>
        </select>
        @error('salary_slip')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-md-4 mt-3">
        <label for="date_of_joining" class="form-label">Date of Joining (DOJ)</label>
        <input type="date" class="form-control" id="date_of_joining" name="date_of_joining"
            value="{{ old('date_of_joining', isset($employee) && $employee->date_of_joining ? $employee->date_of_joining->format('Y-m-d') : '') }}">
        @error('date_of_joining')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-md-4 mt-3">
        <label for="relieving_date" class="form-label">Relieving Date</label>
        <input type="date" class="form-control" id="relieving_date" name="relieving_date"
            value="{{ old('relieving_date', isset($employee) && $employee->relieving_date ? $employee->relieving_date->format('Y-m-d') : '') }}">
        @error('relieving_date')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-md-4 mt-3">
        <label for="client_id" class="form-label">Client</label>
        <select class="form-select" id="client_id" name="client_id">
            <option value="">Select Client</option>
            @foreach($clients as $client)
                <option value="{{ $client->id }}" {{ (string) old('client_id', $employee->client_id ?? '') === (string) $client->id ? 'selected' : '' }}>
                    {{ $client->client }}{{ $client->status ? '' : ' (Inactive)' }}
                </option>
            @endforeach
        </select>
        @error('client_id')<span class="text-danger small">{{ $message }}</span>@enderror
    </div>
    <div class="col-md-4 mt-3">
        <label for="mode_id" class="form-label">Mode</label>
        <select class="form-select" id="mode_id" name="mode_id">
            <option value="" data-requires-contract-dates="0">Select Mode</option>
            @foreach($modes as $mode)
                @php
                    $requiresContractDates = in_array(strtolower(trim($mode->mode)), ['contract', 'c2h'], true);
                @endphp
                <option value="{{ $mode->id }}" data-requires-contract-dates="{{ $requiresContractDates ? '1' : '0' }}"
                    {{ (string) old('mode_id', $employee->mode_id ?? '') === (string) $mode->id ? 'selected' : '' }}>
                    {{ $mode->mode }}{{ $mode->status ? '' : ' (Inactive)' }}
                </option>
            @endforeach
        </select>
        @error('mode_id')<span class="text-danger small">{{ $message }}</span>@enderror
    </div>
    @endunless
    <div class="col-md-4 mt-3 contract-date-field">
        <label for="contract_from_date" class="form-label">From Date <span class="text-danger">*</span></label>
        <input type="date" class="form-control" id="contract_from_date" name="contract_from_date"
            value="{{ old('contract_from_date', isset($employee) && $employee->contract_from_date ? $employee->contract_from_date->format('Y-m-d') : '') }}">
        @error('contract_from_date')<span class="text-danger small">{{ $message }}</span>@enderror
    </div>
    <div class="col-md-4 mt-3 contract-date-field">
        <label for="contract_to_date" class="form-label">To Date <span class="text-danger">*</span></label>
        <input type="date" class="form-control" id="contract_to_date" name="contract_to_date"
            value="{{ old('contract_to_date', isset($employee) && $employee->contract_to_date ? $employee->contract_to_date->format('Y-m-d') : '') }}">
        @error('contract_to_date')<span class="text-danger small">{{ $message }}</span>@enderror
    </div>
    <div class="col-md-4 mt-3 contract-date-field">
        <label class="form-label">Contract Duration</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bx bx-time-five"></i></span>
            <input type="text" class="form-control bg-light" id="employee_contract_duration_display" 
                value="{{ isset($employee) && $employee->contract_duration ? $employee->contract_duration : '' }}" 
                placeholder="Auto-calculated from dates" readonly>
        </div>
        <small class="text-muted" id="employee_contract_duration_detail">
            {{ isset($employee) && $employee->contract_duration_detail ? $employee->contract_duration_detail : '' }}
        </small>
    </div>
    @unless($publicEmployeeForm ?? false)
    @foreach(['offer_letter' => 'Offer Letter', 'intent_letter' => 'Intent Letter'] as $field => $label)
        <div class="col-md-4 mt-3">
            <label for="{{ $field }}" class="form-label">{{ $label }}
                @if(!empty($employee->{$field}))
                    <a href="{{ asset('uploads/employees/documents/'.$employee->{$field}) }}" target="_blank" class="ms-2">View</a>
                @endif
            </label>
            <input type="file" class="form-control" id="{{ $field }}" name="{{ $field }}" accept=".pdf,.jpg,.jpeg,.png">
            @error($field)<span class="text-danger small">{{ $message }}</span>@enderror
        </div>
    @endforeach
    @endunless
    <div class="col-md-4 mt-3">
        <label for="employee_uan_pf_number" class="form-label">UAN / PF Number</label>
        <input type="text" class="form-control" id="employee_uan_pf_number" name="employee_uan_pf_number" placeholder="Enter UAN/PF number"
            value="{{ old('employee_uan_pf_number', $employee->employee_uan_pf_number ?? '') }}">
        @error('employee_uan_pf_number')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-md-4 mt-3">
        <label for="employee_esi_number" class="form-label">ESI Number</label>
        <input type="text" class="form-control" id="employee_esi_number" name="employee_esi_number" placeholder="Enter ESI number"
            value="{{ old('employee_esi_number', $employee->employee_esi_number ?? '') }}">
        @error('employee_esi_number')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-12 mt-5">
        <h4 class="mt-4 mb-3 text-primary">Contact Information</h4>
    </div>
    <div class="col-md-4">
        <label for="mobile_number" class="form-label">Mobile Number</label>
        <input type="text" class="form-control" id="mobile_number" name="mobile_number" placeholder="Enter mobile number"
            value="{{ old('mobile_number', $employee->mobile_number ?? '') }}">
        @error('mobile_number')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-md-4">
        <label for="alternate_mobile_number" class="form-label">Alternate Mobile Number</label>
        <input type="text" class="form-control" id="alternate_mobile_number" name="alternate_mobile_number" placeholder="Enter alternate mobile number"
            value="{{ old('alternate_mobile_number', $employee->alternate_mobile_number ?? '') }}">
        @error('alternate_mobile_number')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    @unless($publicEmployeeForm ?? false)
    <div class="col-md-4">
        <label for="official_mail" class="form-label">Official Mail</label>
        <input type="email" class="form-control" id="official_mail" name="official_mail" placeholder="Enter official mail"
            value="{{ old('official_mail', $employee->official_mail ?? '') }}">
        @error('official_mail')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    @endunless
    <div class="col-md-4 mt-3">
        <label for="personal_mail" class="form-label">Personal Mail</label>
        <input type="email" class="form-control" id="personal_mail" name="personal_mail" placeholder="Enter personal mail"
            value="{{ old('personal_mail', $employee->personal_mail ?? '') }}">
        @error('personal_mail')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-12">
        <h4 class="mt-4 mb-3 mt-5 text-primary">Address Details</h4>
    </div>
    <div class="col-md-6">
        <label for="permanent_address" class="form-label">Permanent Address</label>
        <textarea class="form-control" id="permanent_address" name="permanent_address" placeholder="Enter permanent address" rows="3">{{ old('permanent_address', $employee->permanent_address ?? '') }}</textarea>
        @error('permanent_address')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-md-6">
        <label for="current_residential_address" class="form-label">Current Residential Address</label>
        <textarea class="form-control" id="current_residential_address" name="current_residential_address" placeholder="Enter current residential address" rows="3">{{ old('current_residential_address', $employee->current_residential_address ?? '') }}</textarea>
        @error('current_residential_address')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-12 mt-5">
        <h4 class="mt-4 mb-3 text-primary">Emergency Contact</h4>
    </div>
    <div class="col-md-4">
        <label for="emergency_contact_name" class="form-label">Emergency Contact Name</label>
        <input type="text" class="form-control" id="emergency_contact_name" name="emergency_contact_name" placeholder="Enter emergency contact name"
            value="{{ old('emergency_contact_name', $employee->emergency_contact_name ?? '') }}">
        @error('emergency_contact_name')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-md-4">
        <label for="relationship" class="form-label">Relationship</label>
        <input type="text" class="form-control" id="relationship" name="relationship" placeholder="Enter relationship"
            value="{{ old('relationship', $employee->relationship ?? '') }}">
        @error('relationship')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-md-4">
        <label for="emergency_contact_number" class="form-label">Emergency Contact Number</label>
        <input type="text" class="form-control" id="emergency_contact_number" name="emergency_contact_number" placeholder="Enter emergency contact number"
            value="{{ old('emergency_contact_number', $employee->emergency_contact_number ?? '') }}">
        @error('emergency_contact_number')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-md-4 mt-3">
        <label for="emergency_contact_mail" class="form-label">Emergency Contact Mail</label>
        <input type="email" class="form-control" id="emergency_contact_mail" name="emergency_contact_mail" placeholder="Enter emergency contact mail"
            value="{{ old('emergency_contact_mail', $employee->emergency_contact_mail ?? '') }}">
        @error('emergency_contact_mail')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-md-6 mt-3">
        <label for="emergency_contact_address" class="form-label">Emergency Contact Address</label>
        <textarea class="form-control" id="emergency_contact_address" name="emergency_contact_address" placeholder="Enter emergency contact address" rows="3">{{ old('emergency_contact_address', $employee->emergency_contact_address ?? '') }}</textarea>
        @error('emergency_contact_address')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-12 mt-5">
        <h4 class="mt-4 mb-3 text-primary">Identity Documents</h4>
    </div>
    <div class="col-md-4">
        <label for="pan_card_number" class="form-label">PAN Card Number</label>
        <input type="text" class="form-control" id="pan_card_number" name="pan_card_number" placeholder="Enter pan card number"
            value="{{ old('pan_card_number', $employee->pan_card_number ?? '') }}">
        @error('pan_card_number')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-md-4">
        <label for="aadhaar_card_number" class="form-label">Aadhaar Card Number</label>
        <input type="text" class="form-control" id="aadhaar_card_number" name="aadhaar_card_number" placeholder="Enter aadhaar card number "
            value="{{ old('aadhaar_card_number', $employee->aadhaar_card_number ?? '') }}">
        @error('aadhaar_card_number')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-md-4">
        <label for="passport_number" class="form-label">Passport Number</label>
        <input type="text" class="form-control" id="passport_number" name="passport_number" placeholder="Enter passport number"
            value="{{ old('passport_number', $employee->passport_number ?? '') }}">
        @error('passport_number')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-md-4 mt-3">
        <label for="passport_validity_date" class="form-label">Passport Validity Date</label>
        <input type="date" class="form-control" id="passport_validity_date" name="passport_validity_date"
            value="{{ old('passport_validity_date', $employee->passport_validity_date ?? '') }}">
        @error('passport_validity_date')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    @unless($publicEmployeeForm ?? false)
    <div class="col-12 mt-5">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h4 class="mb-1 text-primary">Document Checklist &amp; Uploads (Admin Only)</h4>
                <p class="text-muted mb-3">Accepted formats: PDF, JPG, JPEG, PNG (maximum 5 MB each). Checklist covers all 9 required verification documents.</p>
            </div>
            @if(!empty($employee))
                <input type="hidden" name="has_checklist_form" value="1">
            @endif
        </div>
    </div>

    @php
        $checklistRaw = !empty($employee) && is_array($employee->document_checklist)
            ? $employee->document_checklist
            : (!empty($employee) ? (json_decode((string) ($employee->document_checklist ?? '[]'), true) ?: []) : []);
    @endphp

    <!-- 1. Previous Company's Offer Letter -->
    <div class="col-md-6 mt-3 repeatable-document" data-field="previous_company_offer_letters">
        <label class="form-label fw-semibold">1. Previous Company's Offer Letter (All Companies)</label>
        @if(!empty($employee->previous_company_offer_letters))
            <div class="mb-2 existing-documents">
                @foreach($employee->previous_company_offer_letters as $document)
                    <div class="d-flex align-items-center gap-2 mb-1 existing-document">
                        <a href="{{ asset('uploads/employees/documents/'.$document) }}" target="_blank" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 12px;"><i class="bx bx-file me-1"></i>View Document {{ $loop->iteration }}</a>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-existing-document py-0 px-2" data-file="{{ $document }}" style="font-size: 11px;">Remove</button>
                    </div>
                @endforeach
            </div>
        @endif
        <div class="document-inputs">
            <div class="input-group mb-2 document-input-row">
                <input type="file" class="form-control" name="previous_company_offer_letters[]" accept=".pdf,.jpg,.jpeg,.png">
            </div>
        </div>
        <button type="button" class="btn btn-sm btn-outline-primary add-document">+ Add more</button>
        @if(!empty($employee) && !($publicEmployeeForm ?? false))
            @php($isVer = !empty($checklistRaw['previous_company_offer_letters']['verified']) || ($checklistRaw['previous_company_offer_letters'] ?? false) === true)
            <div class="form-check form-switch mt-2">
                <input class="form-check-input" type="checkbox" name="checklist[previous_company_offer_letters]" value="1" id="form_chk_prev_offer" {{ $isVer ? 'checked' : '' }}>
                <label class="form-check-label small fw-semibold {{ $isVer ? 'text-success' : 'text-muted' }}" for="form_chk_prev_offer">{{ $isVer ? 'Verified' : 'Verify this document' }}</label>
            </div>
        @endif
        @error('previous_company_offer_letters.*')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>

    <!-- 2. Relieving Letter -->
    <div class="col-md-6 mt-3 repeatable-document" data-field="relieving_letters">
        <label class="form-label fw-semibold">2. Relieving Letter (All Companies)</label>
        @if(!empty($employee->relieving_letters))
            <div class="mb-2 existing-documents">
                @foreach($employee->relieving_letters as $document)
                    <div class="d-flex align-items-center gap-2 mb-1 existing-document">
                        <a href="{{ asset('uploads/employees/documents/'.$document) }}" target="_blank" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 12px;"><i class="bx bx-file me-1"></i>View Document {{ $loop->iteration }}</a>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-existing-document py-0 px-2" data-file="{{ $document }}" style="font-size: 11px;">Remove</button>
                    </div>
                @endforeach
            </div>
        @endif
        <div class="document-inputs">
            <div class="input-group mb-2 document-input-row">
                <input type="file" class="form-control" name="relieving_letters[]" accept=".pdf,.jpg,.jpeg,.png">
            </div>
        </div>
        <button type="button" class="btn btn-sm btn-outline-primary add-document">+ Add more</button>
        @if(!empty($employee) && !($publicEmployeeForm ?? false))
            @php($isVer = !empty($checklistRaw['relieving_letters']['verified']) || ($checklistRaw['relieving_letters'] ?? false) === true)
            <div class="form-check form-switch mt-2">
                <input class="form-check-input" type="checkbox" name="checklist[relieving_letters]" value="1" id="form_chk_relieving" {{ $isVer ? 'checked' : '' }}>
                <label class="form-check-label small fw-semibold {{ $isVer ? 'text-success' : 'text-muted' }}" for="form_chk_relieving">{{ $isVer ? 'Verified' : 'Verify this document' }}</label>
            </div>
        @endif
        @error('relieving_letters.*')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>

    <!-- 3. 3 Months' Pay Slips -->
    <div class="col-md-6 mt-3 repeatable-document" data-field="pay_slips">
        <label class="form-label fw-semibold">3. 3 Months’ Pay Slips</label>
        @if(!empty($employee->pay_slips))
            <div class="mb-2 existing-documents">
                @foreach($employee->pay_slips as $document)
                    <div class="d-flex align-items-center gap-2 mb-1 existing-document">
                        <a href="{{ asset('uploads/employees/documents/'.$document) }}" target="_blank" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 12px;"><i class="bx bx-file me-1"></i>View Pay Slip {{ $loop->iteration }}</a>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-existing-document py-0 px-2" data-file="{{ $document }}" style="font-size: 11px;">Remove</button>
                    </div>
                @endforeach
            </div>
        @endif
        <div class="document-inputs">
            <div class="input-group mb-2 document-input-row">
                <input type="file" class="form-control" name="pay_slips[]" accept=".pdf,.jpg,.jpeg,.png">
            </div>
        </div>
        <button type="button" class="btn btn-sm btn-outline-primary add-document">+ Add more</button>
        @if(!empty($employee) && !($publicEmployeeForm ?? false))
            @php($isVer = !empty($checklistRaw['pay_slips']['verified']) || ($checklistRaw['pay_slips'] ?? false) === true)
            <div class="form-check form-switch mt-2">
                <input class="form-check-input" type="checkbox" name="checklist[pay_slips]" value="1" id="form_chk_payslips" {{ $isVer ? 'checked' : '' }}>
                <label class="form-check-label small fw-semibold {{ $isVer ? 'text-success' : 'text-muted' }}" for="form_chk_payslips">{{ $isVer ? 'Verified' : 'Verify this document' }}</label>
            </div>
        @endif
        @error('pay_slips.*')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>

    <!-- 4. Bank Statements for past 3 months -->
    <div class="col-md-6 mt-3 repeatable-document" data-field="bank_statements">
        <label class="form-label fw-semibold">4. Bank Statements for the Past 3 Months</label>
        @if(!empty($employee->bank_statements))
            <div class="mb-2 existing-documents">
                @foreach($employee->bank_statements as $document)
                    <div class="d-flex align-items-center gap-2 mb-1 existing-document">
                        <a href="{{ asset('uploads/employees/documents/'.$document) }}" target="_blank" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 12px;"><i class="bx bx-file me-1"></i>View Statement {{ $loop->iteration }}</a>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-existing-document py-0 px-2" data-file="{{ $document }}" style="font-size: 11px;">Remove</button>
                    </div>
                @endforeach
            </div>
        @endif
        <div class="document-inputs">
            <div class="input-group mb-2 document-input-row">
                <input type="file" class="form-control" name="bank_statements[]" accept=".pdf,.jpg,.jpeg,.png">
            </div>
        </div>
        <button type="button" class="btn btn-sm btn-outline-primary add-document">+ Add more</button>
        @if(!empty($employee) && !($publicEmployeeForm ?? false))
            @php($isVer = !empty($checklistRaw['bank_statements']['verified']) || ($checklistRaw['bank_statements'] ?? false) === true)
            <div class="form-check form-switch mt-2">
                <input class="form-check-input" type="checkbox" name="checklist[bank_statements]" value="1" id="form_chk_bank_stmt" {{ $isVer ? 'checked' : '' }}>
                <label class="form-check-label small fw-semibold {{ $isVer ? 'text-success' : 'text-muted' }}" for="form_chk_bank_stmt">{{ $isVer ? 'Verified' : 'Verify this document' }}</label>
            </div>
        @endif
        @error('bank_statements.*')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>

    <!-- 5. Educational Certificates (10th, 12th, Degree & Additional) -->
    <div class="col-12 mt-4">
        <h6 class="text-dark fw-bold mb-2">5. All Educational Certificates</h6>
    </div>
    <div class="col-md-4 mt-2">
        <label for="tenth_marksheet" class="form-label">10th Marksheet
            @if(!empty($employee->tenth_marksheet))
                <a href="{{ asset('uploads/employees/documents/'.$employee->tenth_marksheet) }}" target="_blank" class="ms-2">View</a>
            @endif
        </label>
        <input type="file" class="form-control" id="tenth_marksheet" name="tenth_marksheet" accept=".pdf,.jpg,.jpeg,.png">
        @error('tenth_marksheet')<span class="text-danger small">{{ $message }}</span>@enderror
    </div>
    <div class="col-md-4 mt-2">
        <label for="twelfth_marksheet" class="form-label">12th Marksheet
            @if(!empty($employee->twelfth_marksheet))
                <a href="{{ asset('uploads/employees/documents/'.$employee->twelfth_marksheet) }}" target="_blank" class="ms-2">View</a>
            @endif
        </label>
        <input type="file" class="form-control" id="twelfth_marksheet" name="twelfth_marksheet" accept=".pdf,.jpg,.jpeg,.png">
        @error('twelfth_marksheet')<span class="text-danger small">{{ $message }}</span>@enderror
    </div>
    <div class="col-md-4 mt-2">
        <label for="degree_certificate" class="form-label">Degree Certificate
            @if(!empty($employee->degree_certificate))
                <a href="{{ asset('uploads/employees/documents/'.$employee->degree_certificate) }}" target="_blank" class="ms-2">View</a>
            @endif
        </label>
        <input type="file" class="form-control" id="degree_certificate" name="degree_certificate" accept=".pdf,.jpg,.jpeg,.png">
        @error('degree_certificate')<span class="text-danger small">{{ $message }}</span>@enderror
    </div>
    <div class="col-md-12 mt-2 repeatable-document" data-field="educational_certificates">
        <label class="form-label">Additional Educational Certificates (PG, Diplomas, Marksheets)</label>
        @if(!empty($employee->educational_certificates))
            <div class="mb-2 existing-documents">
                @foreach($employee->educational_certificates as $document)
                    <div class="d-flex align-items-center gap-2 mb-1 existing-document">
                        <a href="{{ asset('uploads/employees/documents/'.$document) }}" target="_blank" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 12px;"><i class="bx bx-file me-1"></i>View Certificate {{ $loop->iteration }}</a>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-existing-document py-0 px-2" data-file="{{ $document }}" style="font-size: 11px;">Remove</button>
                    </div>
                @endforeach
            </div>
        @endif
        <div class="document-inputs">
            <div class="input-group mb-2 document-input-row">
                <input type="file" class="form-control" name="educational_certificates[]" accept=".pdf,.jpg,.jpeg,.png">
            </div>
        </div>
        <button type="button" class="btn btn-sm btn-outline-primary add-document">+ Add more</button>
        @if(!empty($employee) && !($publicEmployeeForm ?? false))
            @php($isVer = !empty($checklistRaw['educational_certificates']['verified']) || ($checklistRaw['educational_certificates'] ?? false) === true)
            <div class="form-check form-switch mt-2">
                <input class="form-check-input" type="checkbox" name="checklist[educational_certificates]" value="1" id="form_chk_edu" {{ $isVer ? 'checked' : '' }}>
                <label class="form-check-label small fw-semibold {{ $isVer ? 'text-success' : 'text-muted' }}" for="form_chk_edu">{{ $isVer ? 'Verified' : 'Verify all educational certificates' }}</label>
            </div>
        @endif
        @error('educational_certificates.*')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>

    <!-- 6. Pan Card Copy -->
    <div class="col-md-6 mt-3">
        <label for="pan_card_file" class="form-label fw-semibold">6. PAN Card Copy
            @if(!empty($employee->pan_card_file))
                <a href="{{ asset('uploads/employees/documents/'.$employee->pan_card_file) }}" target="_blank" class="ms-2">View Document</a>
            @endif
        </label>
        <input type="file" class="form-control" id="pan_card_file" name="pan_card_file" accept=".pdf,.jpg,.jpeg,.png">
        @if(!empty($employee) && !($publicEmployeeForm ?? false))
            @php($isVer = !empty($checklistRaw['pan_card']['verified']) || ($checklistRaw['pan_card'] ?? false) === true)
            <div class="form-check form-switch mt-2">
                <input class="form-check-input" type="checkbox" name="checklist[pan_card]" value="1" id="form_chk_pan" {{ $isVer ? 'checked' : '' }}>
                <label class="form-check-label small fw-semibold {{ $isVer ? 'text-success' : 'text-muted' }}" for="form_chk_pan">{{ $isVer ? 'Verified' : 'Verify PAN Card' }}</label>
            </div>
        @endif
        @error('pan_card_file')<span class="text-danger small">{{ $message }}</span>@enderror
    </div>

    <!-- 7. Aadhaar Card Copy -->
    <div class="col-md-6 mt-3">
        <label for="aadhaar_file" class="form-label fw-semibold">7. Aadhaar Card Copy
            @if(!empty($employee->aadhaar_file))
                <a href="{{ asset('uploads/employees/documents/'.$employee->aadhaar_file) }}" target="_blank" class="ms-2">View Document</a>
            @endif
        </label>
        <input type="file" class="form-control" id="aadhaar_file" name="aadhaar_file" accept=".pdf,.jpg,.jpeg,.png">
        @if(!empty($employee) && !($publicEmployeeForm ?? false))
            @php($isVer = !empty($checklistRaw['aadhaar_card']['verified']) || ($checklistRaw['aadhaar_card'] ?? false) === true)
            <div class="form-check form-switch mt-2">
                <input class="form-check-input" type="checkbox" name="checklist[aadhaar_card]" value="1" id="form_chk_aadhaar" {{ $isVer ? 'checked' : '' }}>
                <label class="form-check-label small fw-semibold {{ $isVer ? 'text-success' : 'text-muted' }}" for="form_chk_aadhaar">{{ $isVer ? 'Verified' : 'Verify Aadhaar Card' }}</label>
            </div>
        @endif
        @error('aadhaar_file')<span class="text-danger small">{{ $message }}</span>@enderror
    </div>

    <!-- 8. Passport Size Photograph Note (Uploaded in Personal Information) -->
    <div class="col-md-6 mt-3">
        <label class="form-label fw-semibold">8. Passport Size Photograph</label>
        <div class="p-2 border rounded bg-light d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                @if(!empty($employee->employee_image))
                    <img src="{{ asset('uploads/employees/'.$employee->employee_image) }}" alt="Photo" class="rounded" style="width: 38px; height: 38px; object-fit: cover;">
                    <span class="small text-success fw-semibold"><i class="bx bx-check-circle me-1"></i>Photograph uploaded above</span>
                @else
                    <span class="small text-muted"><i class="bx bx-info-circle me-1"></i>Upload under Personal Information &gt; Employee Image</span>
                @endif
            </div>
            @if(!empty($employee) && !($publicEmployeeForm ?? false))
                @php($isVer = !empty($checklistRaw['photograph']['verified']) || ($checklistRaw['photograph'] ?? false) === true)
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="checklist[photograph]" value="1" id="form_chk_photo" {{ $isVer ? 'checked' : '' }}>
                    <label class="form-check-label small fw-semibold {{ $isVer ? 'text-success' : 'text-muted' }}" for="form_chk_photo">{{ $isVer ? 'Verified' : 'Verify Photo' }}</label>
                </div>
            @endif
        </div>
    </div>

    <!-- 9. Passbook FrontPage / Cancelled Cheque (Photocopy) -->
    <div class="col-md-6 mt-3 repeatable-document" data-field="passbook_cheques">
        <label class="form-label fw-semibold">9. Passbook FrontPage / Cancelled Cheque (Photocopy)</label>
        @if(!empty($employee->passbook_cheques))
            <div class="mb-2 existing-documents">
                @foreach($employee->passbook_cheques as $document)
                    <div class="d-flex align-items-center gap-2 mb-1 existing-document">
                        <a href="{{ asset('uploads/employees/documents/'.$document) }}" target="_blank" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 12px;"><i class="bx bx-file me-1"></i>View Document {{ $loop->iteration }}</a>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-existing-document py-0 px-2" data-file="{{ $document }}" style="font-size: 11px;">Remove</button>
                    </div>
                @endforeach
            </div>
        @endif
        <div class="document-inputs">
            <div class="input-group mb-2 document-input-row">
                <input type="file" class="form-control" name="passbook_cheques[]" accept=".pdf,.jpg,.jpeg,.png">
            </div>
        </div>
        <button type="button" class="btn btn-sm btn-outline-primary add-document">+ Add more</button>
        @if(!empty($employee) && !($publicEmployeeForm ?? false))
            @php($isVer = !empty($checklistRaw['passbook_cheques']['verified']) || ($checklistRaw['passbook_cheques'] ?? false) === true)
            <div class="form-check form-switch mt-2">
                <input class="form-check-input" type="checkbox" name="checklist[passbook_cheques]" value="1" id="form_chk_passbook" {{ $isVer ? 'checked' : '' }}>
                <label class="form-check-label small fw-semibold {{ $isVer ? 'text-success' : 'text-muted' }}" for="form_chk_passbook">{{ $isVer ? 'Verified' : 'Verify this document' }}</label>
            </div>
        @endif
        @error('passbook_cheques.*')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>

    <!-- 10. Profile Information Verification (For Admin Edit Mode) -->
    @if(!empty($employee) && !($publicEmployeeForm ?? false))
        @php($isVer = !empty($checklistRaw['personal_details']['verified']) || ($checklistRaw['personal_details'] ?? false) === true)
        <div class="col-12 mt-3">
            <div class="p-3 border rounded bg-light-subtle d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="mb-0 fw-bold">10. Personal &amp; Profile Details</h6>
                    <small class="text-muted">Name, contact info, permanent/residential address, and family details</small>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="checklist[personal_details]" value="1" id="form_chk_personal" {{ $isVer ? 'checked' : '' }}>
                    <label class="form-check-label small fw-semibold {{ $isVer ? 'text-success' : 'text-muted' }}" for="form_chk_personal">{{ $isVer ? 'Verified' : 'Verify Personal Details' }}</label>
                </div>
            </div>
        </div>
    @endif
    @endunless
    <div class="col-12 mt-5">
        <h4 class="mt-4 mb-3 text-primary">Family Information</h4>
    </div>
    <div class="col-md-4">
        <label for="fathers_name" class="form-label">Father's Name</label>
        <input type="text" class="form-control" id="fathers_name" name="fathers_name" placeholder="Enter father's name"
            value="{{ old('fathers_name', $employee->fathers_name ?? '') }}">
        @error('fathers_name')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-md-4">
        <label for="fathers_mobile_number" class="form-label">Father's Mobile Number</label>
        <input type="text" class="form-control" id="fathers_mobile_number" name="fathers_mobile_number" placeholder="Enter father's mobile number"
            value="{{ old('fathers_mobile_number', $employee->fathers_mobile_number ?? '') }}">
        @error('fathers_mobile_number')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-md-4">
        <label for="mothers_name" class="form-label">Mother's Name</label>
        <input type="text" class="form-control" id="mothers_name" name="mothers_name" placeholder="Enter mother's name"
            value="{{ old('mothers_name', $employee->mothers_name ?? '') }}">
        @error('mothers_name')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-md-4 mt-3">
        <label for="siblings_name" class="form-label">Siblings Name</label>
        <input type="text" class="form-control" id="siblings_name" name="siblings_name" placeholder="Enter siblings name"
            value="{{ old('siblings_name', $employee->siblings_name ?? '') }}">
        @error('siblings_name')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-md-4 mt-3">
        <label for="husband_wife_name" class="form-label">Husband / Wife Name</label>
        <input type="text" class="form-control" id="husband_wife_name" name="husband_wife_name" placeholder="Enter husband / wife name"
            value="{{ old('husband_wife_name', $employee->husband_wife_name ?? '') }}">
        @error('husband_wife_name')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-md-4 mt-3">
        <label for="husband_wife_dob" class="form-label">Husband / Wife DOB</label>
        <input type="date" class="form-control" id="husband_wife_dob" name="husband_wife_dob"
            value="{{ old('husband_wife_dob', $employee->husband_wife_dob ?? '') }}">
        @error('husband_wife_dob')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-md-4 mt-3">
        <label for="spouse_mobile_number" class="form-label">Spouse Mobile Number</label>
        <input type="text" class="form-control" id="spouse_mobile_number" name="spouse_mobile_number" placeholder="Enter spouse mobile number"
            value="{{ old('spouse_mobile_number', $employee->spouse_mobile_number ?? '') }}">
        @error('spouse_mobile_number')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-md-6 mt-3">
        <label for="childrens_name_dob" class="form-label">Children's Name & DOB</label>
        <textarea class="form-control" id="childrens_name_dob" name="childrens_name_dob" placeholder="Enter children's name & dob" rows="3">{{ old('childrens_name_dob', $employee->childrens_name_dob ?? '') }}</textarea>
        @error('childrens_name_dob')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-12 mt-5">
        <h4 class="mt-4 mb-3 text-primary">Bank Details</h4>
    </div>
    <div class="col-md-4">
        <label for="bank_name" class="form-label">Bank Name</label>
        <input type="text" class="form-control" id="bank_name" name="bank_name" placeholder="Enter bank name"
            value="{{ old('bank_name', $employee->bank_name ?? '') }}">
        @error('bank_name')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-md-4">
        <label for="account_holders_name" class="form-label">Account Holder's Name</label>
        <input type="text" class="form-control" id="account_holders_name" name="account_holders_name" placeholder="Enter account holder's name"
            value="{{ old('account_holders_name', $employee->account_holders_name ?? '') }}">
        @error('account_holders_name')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-md-4">
        <label for="account_number" class="form-label">Account Number</label>
        <input type="text" class="form-control" id="account_number" name="account_number" placeholder="Enter account number"
            value="{{ old('account_number', $employee->account_number ?? '') }}">
        @error('account_number')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-md-4 mt-3">
        <label for="branch_ifsc_code" class="form-label">Branch & IFSC Code</label>
        <input type="text" class="form-control" id="branch_ifsc_code" name="branch_ifsc_code" placeholder="Enter branch & ifsc code"
            value="{{ old('branch_ifsc_code', $employee->branch_ifsc_code ?? '') }}">
        @error('branch_ifsc_code')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-md-4 mt-3">
        <label for="mode_of_salary" class="form-label">Mode of Salary</label>
        <input type="text" class="form-control" id="mode_of_salary" name="mode_of_salary" placeholder="Enter mode of salary"
            value="{{ old('mode_of_salary', $employee->mode_of_salary ?? '') }}">
        @error('mode_of_salary')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-md-4 mt-3">
        <label for="bank_uan_pf_number" class="form-label">Bank UAN / PF Number</label>
        <input type="text" class="form-control" id="bank_uan_pf_number" name="bank_uan_pf_number" placeholder="Enter bank UAN/PF number"
            value="{{ old('bank_uan_pf_number', $employee->bank_uan_pf_number ?? '') }}">
        @error('bank_uan_pf_number')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-md-4 mt-3">
        <label for="bank_esi_number" class="form-label">Bank ESI Number</label>
        <input type="text" class="form-control" id="bank_esi_number" name="bank_esi_number" placeholder="Enter bank ESI number"
            value="{{ old('bank_esi_number', $employee->bank_esi_number ?? '') }}">
        @error('bank_esi_number')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-12 mt-5">
        <h4 class="mt-4 mb-3 text-primary">Health Information</h4>
    </div>
    <div class="col-md-6">
        <label for="any_health_issue" class="form-label">If Any Health Issue is there ?</label>
        <textarea class="form-control" id="any_health_issue" name="any_health_issue" placeholder="Enter health issue" rows="3">{{ old('any_health_issue', $employee->any_health_issue ?? '') }}</textarea>
        @error('any_health_issue')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-12">
        <h4 class="mt-4 mb-3 text-primary">Additional Information</h4>
    </div>
    <div class="col-md-6">
        <label for="passion" class="form-label">Passion</label>
        <textarea class="form-control" id="passion" name="passion" placeholder="Enter passion" rows="3">{{ old('passion', $employee->passion ?? '') }}</textarea>
        @error('passion')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>
    <div class="col-md-6">
        <label for="awards_appreciation" class="form-label">Awards / Appreciation</label>
        <textarea class="form-control" id="awards_appreciation" name="awards_appreciation" placeholder="Enter awards & appreciation" rows="3">{{ old('awards_appreciation', $employee->awards_appreciation ?? '') }}</textarea>
        @error('awards_appreciation')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>

    @unless($publicEmployeeForm ?? false)
    <div class="col-12 mt-4">
        <h4 class="mt-4 mb-2 text-primary">Salary & Compensation (For Payslip)</h4>
        <p class="text-muted fs-12 mb-3">Leave blank to use standard default breakdown (Monthly Gross: 38,050 INR, Basic: 50%, HRA: 20%, Medical: 30%, PF: 1,800, PT: 200).</p>
    </div>
    <div class="col-md-4">
        <label for="monthly_gross" class="form-label">Monthly Gross CTC (INR)</label>
        <input type="number" step="0.01" class="form-control" id="monthly_gross" name="monthly_gross" placeholder="e.g. 38050"
            value="{{ old('monthly_gross', $employee->monthly_gross ?? '') }}">
        @error('monthly_gross')<span class="text-danger small">{{ $message }}</span>@enderror
    </div>
    <div class="col-md-4">
        <label for="basic_salary" class="form-label">Basic Salary (Full)</label>
        <input type="number" step="0.01" class="form-control" id="basic_salary" name="basic_salary" placeholder="Auto: 50% of gross"
            value="{{ old('basic_salary', $employee->basic_salary ?? '') }}">
        @error('basic_salary')<span class="text-danger small">{{ $message }}</span>@enderror
    </div>
    <div class="col-md-4">
        <label for="hra" class="form-label">HRA (Full)</label>
        <input type="number" step="0.01" class="form-control" id="hra" name="hra" placeholder="Auto: 20% of gross"
            value="{{ old('hra', $employee->hra ?? '') }}">
        @error('hra')<span class="text-danger small">{{ $message }}</span>@enderror
    </div>
    <div class="col-md-4 mt-3">
        <label for="medical_allowance" class="form-label">Medical Allowance (Full)</label>
        <input type="number" step="0.01" class="form-control" id="medical_allowance" name="medical_allowance" placeholder="Auto: 30% of gross"
            value="{{ old('medical_allowance', $employee->medical_allowance ?? '') }}">
        @error('medical_allowance')<span class="text-danger small">{{ $message }}</span>@enderror
    </div>
    <div class="col-md-4 mt-3">
        <label for="conveyance" class="form-label">Conveyance (Full)</label>
        <input type="number" step="0.01" class="form-control" id="conveyance" name="conveyance" placeholder="Default: 0"
            value="{{ old('conveyance', $employee->conveyance ?? '') }}">
        @error('conveyance')<span class="text-danger small">{{ $message }}</span>@enderror
    </div>
    <div class="col-md-4 mt-3">
        <label for="special_allowance" class="form-label">Special Allowance (Full)</label>
        <input type="number" step="0.01" class="form-control" id="special_allowance" name="special_allowance" placeholder="Default: 0"
            value="{{ old('special_allowance', $employee->special_allowance ?? '') }}">
        @error('special_allowance')<span class="text-danger small">{{ $message }}</span>@enderror
    </div>
    <div class="col-md-3 mt-3">
        <label for="pf_deduction" class="form-label">PF Deduction (Actual)</label>
        <input type="number" step="0.01" class="form-control" id="pf_deduction" name="pf_deduction" placeholder="Default: 1800"
            value="{{ old('pf_deduction', $employee->pf_deduction ?? '') }}">
        @error('pf_deduction')<span class="text-danger small">{{ $message }}</span>@enderror
    </div>
    <div class="col-md-3 mt-3">
        <label for="pt_deduction" class="form-label">Professional Tax (Actual)</label>
        <input type="number" step="0.01" class="form-control" id="pt_deduction" name="pt_deduction" placeholder="Default: 200"
            value="{{ old('pt_deduction', $employee->pt_deduction ?? '') }}">
        @error('pt_deduction')<span class="text-danger small">{{ $message }}</span>@enderror
    </div>
    <div class="col-md-3 mt-3">
        <label for="esi_deduction" class="form-label">ESI Deduction (Actual)</label>
        <input type="number" step="0.01" class="form-control" id="esi_deduction" name="esi_deduction" placeholder="Default: 0"
            value="{{ old('esi_deduction', $employee->esi_deduction ?? '') }}">
        @error('esi_deduction')<span class="text-danger small">{{ $message }}</span>@enderror
    </div>
    <div class="col-md-3 mt-3">
        <label for="income_tax" class="form-label">Income Tax (TDS)</label>
        <input type="number" step="0.01" class="form-control" id="income_tax" name="income_tax" placeholder="Default: 0"
            value="{{ old('income_tax', $employee->income_tax ?? '') }}">
        @error('income_tax')<span class="text-danger small">{{ $message }}</span>@enderror
    </div>
    <div class="col-md-4 mt-3">
        <label for="overtime_hourly_rate" class="form-label">OT Fixed Amount (Per Hour INR)</label>
        <input type="number" step="0.01" min="0" class="form-control" id="overtime_hourly_rate" name="overtime_hourly_rate" placeholder="e.g. 200 per OT hour"
            value="{{ old('overtime_hourly_rate', $employee->overtime_hourly_rate ?? '') }}">
        <small class="text-muted">Auto-multiplied by OT Hours entered in Attendance / Payslip.</small>
        @error('overtime_hourly_rate')<span class="text-danger small">{{ $message }}</span>@enderror
    </div>
    <div class="col-md-4 mt-3">
        <label for="others_pf_er_ee" class="form-label">Others ( PF ER + EE ) (INR)</label>
        <input type="number" step="0.01" min="0" class="form-control" id="others_pf_er_ee" name="others_pf_er_ee" placeholder="Default: 0"
            value="{{ old('others_pf_er_ee', $employee->others_pf_er_ee ?? '') }}">
        <small class="text-muted">Default deduction shown in Payslip right column.</small>
        @error('others_pf_er_ee')<span class="text-danger small">{{ $message }}</span>@enderror
    </div>
    <div class="col-md-4 mt-3">
        <label for="salary_remarks" class="form-label">Payslip Remarks</label>
        <input type="text" class="form-control" id="salary_remarks" name="salary_remarks" placeholder="Default: NA"
            value="{{ old('salary_remarks', $employee->salary_remarks ?? '') }}">
        @error('salary_remarks')<span class="text-danger small">{{ $message }}</span>@enderror
    </div>
    @endunless

    @if($publicEmployeeForm ?? false)
        <input type="hidden" name="status" value="0">
    @else
    <div class="col-md-4 mt-5">
        <label class="form-label">Status</label>
        <div class="d-flex">
            <div class="form-check form-radio-success me-3">
                <input class="form-check-input" type="radio" name="status" id="status_active" value="1" {{ old('status', isset($employee) ? (int) $employee->status : 1) == 1 ? 'checked' : '' }}>
                <label class="form-check-label" for="status_active">Active</label>
            </div>
            <div class="form-check form-radio-danger ms-3">
                <input class="form-check-input" type="radio" name="status" id="status_inactive" value="0" {{ old('status', isset($employee) ? (int) $employee->status : 1) == 0 ? 'checked' : '' }}>
                <label class="form-check-label" for="status_inactive">Inactive</label>
            </div>
        </div>
        @error('status')<span class="text-danger small">{{ $message }}</span>@enderror
    </div>
    @endif
</div>
@push('script')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const mode = document.getElementById('mode_id');
        const dateFields = document.querySelectorAll('.contract-date-field');
        const dateInputs = [document.getElementById('contract_from_date'), document.getElementById('contract_to_date')];
        const durationDisplay = document.getElementById('employee_contract_duration_display');
        const durationDetail = document.getElementById('employee_contract_duration_detail');

        function updateContractDuration() {
            const fromVal = dateInputs[0]?.value;
            const toVal = dateInputs[1]?.value;
            if (!fromVal || !toVal) {
                if (durationDisplay) durationDisplay.value = '';
                if (durationDetail) durationDetail.textContent = '';
                return;
            }

            const fromDate = new Date(fromVal);
            const toDate = new Date(toVal);
            if (toDate < fromDate) {
                if (durationDisplay) durationDisplay.value = 'Invalid Date Range';
                if (durationDetail) durationDetail.textContent = 'To Date cannot be before From Date';
                return;
            }

            const diffTime = Math.abs(toDate - fromDate);
            const totalDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;

            let duration = '';
            if (totalDays >= 360 && totalDays <= 370) {
                duration = '1 Year';
            } else if (totalDays >= 720 && totalDays <= 740) {
                duration = '2 Years';
            } else {
                const months = Math.max(1, Math.round(totalDays / 30.4375));
                if (months >= 12 && months % 12 === 0) {
                    const years = Math.floor(months / 12);
                    duration = years + ' Year' + (years > 1 ? 's' : '');
                } else {
                    duration = months + ' Month' + (months > 1 ? 's' : '');
                }
            }

            if (durationDisplay) durationDisplay.value = duration;
            if (durationDetail) durationDetail.textContent = duration + ' (' + totalDays + ' days)';
        }

        dateInputs.forEach(input => input?.addEventListener('change', updateContractDuration));
        updateContractDuration();

        function toggleContractDates() {
            const requiresDates = mode && mode.options[mode.selectedIndex]?.dataset.requiresContractDates === '1';
            dateFields.forEach(field => field.classList.toggle('d-none', !requiresDates));
            dateInputs.forEach(input => input.required = requiresDates);
        }

        mode?.addEventListener('change', toggleContractDates);
        toggleContractDates();

        document.querySelectorAll('.repeatable-document').forEach(function (container) {
            const inputs = container.querySelector('.document-inputs');

            container.querySelector('.add-document').addEventListener('click', function () {
                const row = document.createElement('div');
                row.className = 'input-group mb-2 document-input-row';
                row.innerHTML = '<input type="file" class="form-control" name="' + container.dataset.field + '[]" accept=".pdf,.jpg,.jpeg,.png">' +
                    '<button type="button" class="btn btn-outline-danger remove-document-input" aria-label="Remove upload">Remove</button>';
                inputs.appendChild(row);
            });

            container.addEventListener('click', function (event) {
                const removeInput = event.target.closest('.remove-document-input');
                if (removeInput) {
                    removeInput.closest('.document-input-row').remove();
                }

                const removeExisting = event.target.closest('.remove-existing-document');
                if (removeExisting) {
                    const hidden = document.createElement('input');
                    hidden.type = 'hidden';
                    hidden.name = 'removed_documents[]';
                    hidden.value = removeExisting.dataset.file;
                    container.appendChild(hidden);
                    removeExisting.closest('.existing-document').remove();
                }
            });
        });
    });
</script>
@endpush
<div class="d-flex gap-3 mt-5 justify-content-center">
    <button type="reset" class="btn btn-danger">Clear</button>
    <button type="submit" class="btn btn-success">Submit</button>
</div>
