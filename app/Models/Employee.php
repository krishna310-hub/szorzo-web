<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use SoftDeletes;

    public const EMPLOYMENT_TYPE_INTERNAL = 'Internal';
    public const EMPLOYMENT_TYPE_EXTERNAL = 'External';
    public const EMPLOYMENT_TYPES = [
        self::EMPLOYMENT_TYPE_INTERNAL,
        self::EMPLOYMENT_TYPE_EXTERNAL,
    ];

    public const SALARY_SLIP_TDS = 'TDS';
    public const SALARY_SLIP_PF = 'PF';
    public const SALARY_SLIPS = [
        self::SALARY_SLIP_TDS,
        self::SALARY_SLIP_PF,
    ];

    protected static function booted(): void
    {
        static::addGlobalScope('excludeInvestors', function ($query) {
            $query->withoutInvestors();
        });
    }

    /**
     * Exclude any investors or investor roles from employee queries.
     */
    public function scopeWithoutInvestors($query)
    {
        return $query
            ->where(function ($q) {
                $q->whereNull('employees.designation')
                    ->orWhere(function ($sub) {
                        $sub->whereRaw('LOWER(employees.designation) NOT LIKE ?', ['%invest%']);
                    });
            })
            ->whereNotExists(function ($sub) {
                $sub->selectRaw('1')
                    ->from('investers')
                    ->where(function ($join) {
                        $join->whereRaw('LOWER(investers.primary_email) = LOWER(employees.official_mail)')
                            ->orWhereRaw('LOWER(investers.primary_email) = LOWER(employees.personal_mail)')
                            ->orWhereRaw('LOWER(investers.alternate_email) = LOWER(employees.official_mail)')
                            ->orWhereRaw('LOWER(investers.alternate_email) = LOWER(employees.personal_mail)')
                            ->orWhereColumn('investers.invester_id', 'employees.employee_no');
                    });
            })
            ->whereNotExists(function ($sub) {
                $sub->selectRaw('1')
                    ->from('users')
                    ->where(function ($join) {
                        $join->whereRaw('LOWER(users.email) = LOWER(employees.official_mail)')
                            ->orWhereRaw('LOWER(users.email) = LOWER(employees.personal_mail)');
                    })
                    ->where(function ($roleQ) {
                        $roleQ->where('users.role_id', 6)
                            ->orWhereExists(function ($rq) {
                                $rq->selectRaw('1')
                                    ->from('roles')
                                    ->whereColumn('roles.id', 'users.role_id')
                                    ->where(function ($r) {
                                        $r->whereRaw('LOWER(roles.access_level) LIKE ?', ['%invest%'])
                                            ->orWhereRaw('LOWER(roles.name) LIKE ?', ['%invest%']);
                                    });
                            });
                    });
            });
    }

    protected $fillable = [
        'employee_name',
        'employee_image',
        'dob',
        'gender',
        'marital_status',
        'nationality',
        'blood_group',
        'employee_no',
        'designation',
        'date_of_joining',
        'relieving_date',
        'employment_type',
        'salary_slip',
        'client_id',
        'mode_id',
        'contract_from_date',
        'contract_to_date',
        'offer_letter',
        'intent_letter',
        'previous_company_offer_letters',
        'relieving_letters',
        'pay_slips',
        'bank_statements',
        'passbook_cheques',
        'pan_card_file',
        'aadhaar_file',
        'twelfth_marksheet',
        'tenth_marksheet',
        'degree_certificate',
        'employee_uan_pf_number',
        'employee_esi_number',
        'mobile_number',
        'alternate_mobile_number',
        'official_mail',
        'personal_mail',
        'permanent_address',
        'current_residential_address',
        'emergency_contact_name',
        'relationship',
        'emergency_contact_number',
        'emergency_contact_mail',
        'emergency_contact_address',
        'pan_card_number',
        'aadhaar_card_number',
        'passport_number',
        'passport_validity_date',
        'fathers_name',
        'fathers_mobile_number',
        'mothers_name',
        'siblings_name',
        'husband_wife_name',
        'husband_wife_dob',
        'spouse_mobile_number',
        'childrens_name_dob',
        'bank_name',
        'account_holders_name',
        'account_number',
        'branch_ifsc_code',
        'mode_of_salary',
        'bank_uan_pf_number',
        'bank_esi_number',
        'any_health_issue',
        'passion',
        'awards_appreciation',
        'status',
        'monthly_gross',
        'basic_salary',
        'hra',
        'conveyance',
        'medical_allowance',
        'special_allowance',
        'overtime_amount',
        'overtime_hourly_rate',
        'lta',
        'arrears',
        'pf_deduction',
        'esi_deduction',
        'pt_deduction',
        'income_tax',
        'salary_advance',
        'fines',
        'labour_welfare_fund',
        'other_deductions',
        'others_pf_er_ee',
        'salary_remarks',
        'document_checklist',
        'educational_certificates',
    ];

    protected $casts = [
        'status' => 'boolean',
        'monthly_gross' => 'decimal:2',
        'basic_salary' => 'decimal:2',
        'hra' => 'decimal:2',
        'conveyance' => 'decimal:2',
        'medical_allowance' => 'decimal:2',
        'special_allowance' => 'decimal:2',
        'overtime_amount' => 'decimal:2',
        'overtime_hourly_rate' => 'decimal:2',
        'lta' => 'decimal:2',
        'arrears' => 'decimal:2',
        'pf_deduction' => 'decimal:2',
        'esi_deduction' => 'decimal:2',
        'pt_deduction' => 'decimal:2',
        'income_tax' => 'decimal:2',
        'salary_advance' => 'decimal:2',
        'fines' => 'decimal:2',
        'labour_welfare_fund' => 'decimal:2',
        'other_deductions' => 'decimal:2',
        'others_pf_er_ee' => 'decimal:2',
        'date_of_joining' => 'date',
        'relieving_date' => 'date',
        'contract_from_date' => 'date',
        'contract_to_date' => 'date',
        'previous_company_offer_letters' => 'array',
        'relieving_letters' => 'array',
        'pay_slips' => 'array',
        'bank_statements' => 'array',
        'passbook_cheques' => 'array',
        'educational_certificates' => 'array',
        'document_checklist' => 'array',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function mode()
    {
        return $this->belongsTo(Mode::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function monthlyOvertimes()
    {
        return $this->hasMany(EmployeeMonthlyOvertime::class);
    }

    public function linkedUser(): ?User
    {
        $emails = array_filter([
            mb_strtolower((string) $this->official_mail),
            mb_strtolower((string) $this->personal_mail),
        ]);

        if (empty($emails)) {
            return null;
        }

        return User::where(function ($query) use ($emails) {
            foreach ($emails as $email) {
                $query->orWhereRaw('LOWER(email) = ?', [$email]);
            }
        })->first();
    }

    public function getEmploymentModeAttribute(): string
    {
        $modeObj = $this->relationLoaded('mode') ? $this->getRelation('mode') : null;
        if (!$modeObj && !empty($this->mode_id) && static::getConnectionResolver()) {
            try {
                $modeObj = $this->mode;
            } catch (\Throwable $e) {
                $modeObj = null;
            }
        }
        $raw = strtolower(trim((string) ($modeObj?->mode ?? 'Full Time')));
        if (str_contains($raw, 'c2h') || str_contains($raw, 'hire')) {
            return 'C2H';
        }
        if (str_contains($raw, 'contract')) {
            return 'Contract';
        }
        return 'FTE';
    }

    public function isContract(): bool
    {
        return $this->employment_mode === 'Contract';
    }

    public function isC2H(): bool
    {
        return $this->employment_mode === 'C2H';
    }

    public function isFTE(): bool
    {
        return $this->employment_mode === 'FTE';
    }

    /**
     * Check if employee is an External User (Contract, C2H, or external client employee).
     */
    public function isExternal(): bool
    {
        if ($this->employment_type === self::EMPLOYMENT_TYPE_EXTERNAL) {
            return true;
        }
        if ($this->employment_type === self::EMPLOYMENT_TYPE_INTERNAL) {
            return false;
        }

        if ($this->isContract() || $this->isC2H()) {
            return true;
        }

        $clientObj = $this->relationLoaded('client') ? $this->getRelation('client') : null;
        if (!$clientObj && !empty($this->client_id) && static::getConnectionResolver()) {
            try {
                $clientObj = $this->client;
            } catch (\Throwable $e) {
                $clientObj = null;
            }
        }

        if ($clientObj) {
            $clientName = strtolower(trim((string) ($clientObj->client ?? '')));
            if (!empty($clientName) && !str_contains($clientName, 'szorzo')) {
                return true;
            }
            return false;
        }

        if (!empty($this->client_id)) {
            // In standalone contexts or unit tests without client relation loaded, fallback to external
            return true;
        }

        return false;
    }

    /**
     * Check if employee is an Internal User (Szorzo full-time employee).
     */
    public function isInternal(): bool
    {
        return !$this->isExternal();
    }

    /**
     * Human-readable user category for internal vs external employee grouping.
     */
    public function getUserCategoryAttribute(): string
    {
        return $this->isExternal() ? 'External Users - Contract Employees' : 'Internal Users - Szorzo employees';
    }

    /**
     * Standardized name accessor compatible with User/Employee polymorphic expectations.
     */
    public function getNameAttribute(): string
    {
        return (string) ($this->employee_name ?? '');
    }

    /**
     * Standardized email accessor compatible with User/Employee polymorphic expectations.
     */
    public function getEmailAttribute(): string
    {
        return (string) ($this->official_mail ?: ($this->personal_mail ?: ''));
    }

    /**
     * Scope query to Internal Users (Szorzo full-time employees).
     */
    public function scopeInternal($query)
    {
        return $query->where(function ($q) {
            $q->where('employment_type', self::EMPLOYMENT_TYPE_INTERNAL)
              ->orWhere(function ($fallback) {
                  $fallback->where(function ($sq) {
                      $sq->whereNull('mode_id')
                         ->orWhereDoesntHave('mode', function ($mq) {
                             $mq->whereRaw('LOWER(mode) LIKE ?', ['%contract%'])
                                ->orWhereRaw('LOWER(mode) LIKE ?', ['%c2h%'])
                                ->orWhereRaw('LOWER(mode) LIKE ?', ['%hire%']);
                         });
                  })->where(function ($sq) {
                      $sq->whereNull('client_id')
                         ->orWhereHas('client', function ($cq) {
                             $cq->whereRaw('LOWER(client) LIKE ?', ['%szorzo%']);
                         });
                  });
              });
        })->where(function ($q) {
            $q->whereNull('employment_type')
              ->orWhere('employment_type', '!=', self::EMPLOYMENT_TYPE_EXTERNAL);
        });
    }

    /**
     * Scope query to External Users (Contract and C2H employees, or deputed to external client).
     */
    public function scopeExternal($query)
    {
        return $query->where(function ($q) {
            $q->whereHas('mode', function ($mq) {
                $mq->whereRaw('LOWER(mode) LIKE ?', ['%contract%'])
                   ->orWhereRaw('LOWER(mode) LIKE ?', ['%c2h%'])
                   ->orWhereRaw('LOWER(mode) LIKE ?', ['%hire%']);
            })->orWhereHas('client', function ($cq) {
                $cq->whereRaw('LOWER(client) NOT LIKE ?', ['%szorzo%']);
            });
        });
    }

    public const CHECKLIST_ITEMS = [
        'previous_company_offer_letters' => [
            'key' => 'previous_company_offer_letters',
            'number' => 1,
            'label' => "Previous company's offer letter",
            'type' => 'document_array',
            'field' => 'previous_company_offer_letters',
        ],
        'relieving_letters' => [
            'key' => 'relieving_letters',
            'number' => 2,
            'label' => 'Relieving Letter',
            'type' => 'document_array',
            'field' => 'relieving_letters',
        ],
        'pay_slips' => [
            'key' => 'pay_slips',
            'number' => 3,
            'label' => '3 months’ pay slips',
            'type' => 'document_array',
            'field' => 'pay_slips',
        ],
        'bank_statements' => [
            'key' => 'bank_statements',
            'number' => 4,
            'label' => 'Bank Statements for the past 3 months',
            'type' => 'document_array',
            'field' => 'bank_statements',
        ],
        'educational_certificates' => [
            'key' => 'educational_certificates',
            'number' => 5,
            'label' => 'All Educational certificates',
            'type' => 'education',
            'fields' => ['tenth_marksheet', 'twelfth_marksheet', 'degree_certificate', 'educational_certificates'],
        ],
        'pan_card' => [
            'key' => 'pan_card',
            'number' => 6,
            'label' => 'Pan Card copy',
            'type' => 'document_single',
            'field' => 'pan_card_file',
            'number_field' => 'pan_card_number',
        ],
        'aadhaar_card' => [
            'key' => 'aadhaar_card',
            'number' => 7,
            'label' => 'Adhaar Card copy',
            'type' => 'document_single',
            'field' => 'aadhaar_file',
            'number_field' => 'aadhaar_card_number',
        ],
        'photograph' => [
            'key' => 'photograph',
            'number' => 8,
            'label' => 'Passport size photograph',
            'type' => 'image',
            'field' => 'employee_image',
        ],
        'passbook_cheques' => [
            'key' => 'passbook_cheques',
            'number' => 9,
            'label' => 'Passbook FrontPage / Cancelled cheque (Photocopy)',
            'type' => 'document_array',
            'field' => 'passbook_cheques',
        ],
        'personal_details' => [
            'key' => 'personal_details',
            'number' => 10,
            'label' => 'Personal & Profile Details',
            'type' => 'profile_info',
            'fields' => ['employee_name', 'dob', 'gender', 'mobile_number', 'personal_mail', 'permanent_address'],
        ],
    ];

    public function safeAssetUrl(string $path): string
    {
        try {
            if (function_exists('app') && app()->bound('url')) {
                return asset($path);
            }
        } catch (\Throwable $e) {
            // fallback when application container is not booted
        }
        return '/' . ltrim($path, '/');
    }

    public function getAvatarUrlAttribute(): string
    {
        if (!empty($this->employee_image)) {
            $imagePath = 'uploads/employees/' . $this->employee_image;
            try {
                if (function_exists('public_path') && file_exists(public_path($imagePath))) {
                    return $this->safeAssetUrl($imagePath);
                }
            } catch (\Throwable $e) {
                return '/' . $imagePath;
            }
        }
        return $this->safeAssetUrl('admin/images/users/user-dummy-img.jpg');
    }

    public function getProfileCompletionAttribute(): array
    {
        $checklistRaw = is_array($this->document_checklist)
            ? $this->document_checklist
            : (json_decode((string) ($this->document_checklist ?? '[]'), true) ?: []);

        $hasManualChecklist = !empty($checklistRaw);
        $items = [];
        $verifiedCount = 0;
        $uploadedCount = 0;
        $totalCount = count(self::CHECKLIST_ITEMS);

        foreach (self::CHECKLIST_ITEMS as $key => $config) {
            $files = [];
            $isUploaded = false;

            switch ($config['type']) {
                case 'document_array':
                    $docArray = is_array($this->{$config['field']})
                        ? $this->{$config['field']}
                        : (json_decode((string) ($this->{$config['field']} ?? '[]'), true) ?: []);
                    if (!empty($docArray)) {
                        $isUploaded = true;
                        foreach ($docArray as $f) {
                            $files[] = [
                                'name' => $f,
                                'url' => $this->safeAssetUrl('uploads/employees/documents/' . $f),
                            ];
                        }
                    }
                    break;

                case 'document_single':
                    $val = $this->{$config['field']};
                    if (!empty($val)) {
                        $isUploaded = true;
                        $files[] = [
                            'name' => $val,
                            'url' => $this->safeAssetUrl('uploads/employees/documents/' . $val),
                        ];
                    }
                    break;

                case 'image':
                    $val = $this->{$config['field']};
                    if (!empty($val)) {
                        $isUploaded = true;
                        $files[] = [
                            'name' => $val,
                            'url' => $this->avatar_url,
                        ];
                    }
                    break;

                case 'education':
                    foreach (['tenth_marksheet', 'twelfth_marksheet', 'degree_certificate'] as $f) {
                        if (!empty($this->{$f})) {
                            $isUploaded = true;
                            $files[] = [
                                'name' => $this->{$f},
                                'label' => ucwords(str_replace('_', ' ', $f)),
                                'url' => $this->safeAssetUrl('uploads/employees/documents/' . $this->{$f}),
                            ];
                        }
                    }
                    $extraEdu = is_array($this->educational_certificates)
                        ? $this->educational_certificates
                        : (json_decode((string) ($this->educational_certificates ?? '[]'), true) ?: []);
                    if (!empty($extraEdu)) {
                        $isUploaded = true;
                        foreach ($extraEdu as $f) {
                            $files[] = [
                                'name' => $f,
                                'label' => 'Additional Certificate',
                                'url' => $this->safeAssetUrl('uploads/employees/documents/' . $f),
                            ];
                        }
                    }
                    break;

                case 'profile_info':
                    $isUploaded = !empty($this->employee_name) && (!empty($this->mobile_number) || !empty($this->personal_mail));
                    break;
            }

            if ($isUploaded) {
                $uploadedCount++;
            }

            $itemChecklist = $checklistRaw[$key] ?? null;
            $isVerified = false;
            $verifiedAt = null;
            $verifiedBy = null;
            $notes = null;

            if (is_array($itemChecklist)) {
                $isVerified = !empty($itemChecklist['verified']);
                $verifiedAt = $itemChecklist['verified_at'] ?? null;
                $verifiedBy = $itemChecklist['verified_by'] ?? null;
                $notes = $itemChecklist['notes'] ?? null;
            } elseif ($itemChecklist === true || $itemChecklist === 1 || $itemChecklist === '1') {
                $isVerified = true;
            }

            if ($isVerified) {
                $verifiedCount++;
            }

            // Completed when verified; fallback to uploaded if no manual review record exists yet
            $isCompleted = $hasManualChecklist ? $isVerified : $isUploaded;

            $items[$key] = [
                'key' => $key,
                'number' => $config['number'],
                'label' => $config['label'],
                'type' => $config['type'],
                'is_uploaded' => $isUploaded,
                'files' => $files,
                'is_verified' => $isVerified,
                'verified_at' => $verifiedAt,
                'verified_by' => $verifiedBy,
                'notes' => $notes,
                'is_completed' => $isCompleted,
            ];
        }

        $completedCount = $hasManualChecklist ? $verifiedCount : $uploadedCount;
        $percentage = (int) round(($completedCount / $totalCount) * 100);

        return [
            'completed_count' => $completedCount,
            'total_count' => $totalCount,
            'percentage' => $percentage,
            'verified_count' => $verifiedCount,
            'uploaded_count' => $uploadedCount,
            'ratio_text' => "{$completedCount}/{$totalCount}",
            'is_fully_completed' => $completedCount === $totalCount,
            'items' => $items,
        ];
    }

    public function getProgressColorAttribute(): string
    {
        $percent = $this->profile_completion['percentage'] ?? 0;
        if ($percent >= 80) {
            return '#0ab39c'; // success teal
        }
        if ($percent >= 40) {
            return '#f7b84b'; // warning amber
        }
        return '#f06548'; // danger red
    }

    /**
     * Cache matching candidate on this employee instance during request lifecycle.
     */
    protected ?Candidate $cachedMatchingCandidate = null;
    protected bool $matchingCandidateLoaded = false;

    /**
     * Locate matching Candidate by email, name, or contact number.
     */
    public function getMatchingCandidate(): ?Candidate
    {
        if ($this->matchingCandidateLoaded) {
            return $this->cachedMatchingCandidate;
        }

        try {
            $emails = array_values(array_filter([
                $this->official_mail ? mb_strtolower(trim($this->official_mail)) : null,
                $this->personal_mail ? mb_strtolower(trim($this->personal_mail)) : null,
            ]));

            $candidate = null;
            if (!empty($emails)) {
                $candidate = Candidate::with(['clientRequirement.billing', 'client.billing'])
                    ->where(function ($q) use ($emails) {
                        foreach ($emails as $em) {
                            $q->orWhereRaw('LOWER(email) = ?', [$em]);
                        }
                    })->first();
            }

            if (!$candidate && !empty($this->employee_name)) {
                $candName = mb_strtolower(trim($this->employee_name));
                $candidate = Candidate::with(['clientRequirement.billing', 'client.billing'])
                    ->whereRaw('LOWER(candidate_name) = ?', [$candName])->first();
            }

            if (!$candidate && !empty($this->contact_no)) {
                $cleanPhone = preg_replace('/[^0-9]/', '', (string) $this->contact_no);
                if (strlen($cleanPhone) >= 10) {
                    $last10 = substr($cleanPhone, -10);
                    $candidate = Candidate::with(['clientRequirement.billing', 'client.billing'])
                        ->whereRaw("REPLACE(REPLACE(REPLACE(contact_no, ' ', ''), '-', ''), '+', '') LIKE ?", ['%' . $last10])->first();
                }
            }

            $this->matchingCandidateLoaded = true;
            $this->cachedMatchingCandidate = $candidate;
            return $candidate;
        } catch (\Throwable $e) {
            $this->matchingCandidateLoaded = true;
            $this->cachedMatchingCandidate = null;
            return null;
        }
    }

    /**
     * Get the client requirement billing percentage for this employee.
     * Maps through Candidate -> ClientRequirement -> Billing.
     */
    public function getClientRequirementBillingPercentage(): ?float
    {
        $candidate = $this->getMatchingCandidate();
        if ($candidate && $candidate->clientRequirement && $candidate->clientRequirement->billing) {
            $val = $candidate->clientRequirement->billing->value;
            if ($val !== null && is_numeric($val) && (float) $val > 0) {
                return (float) $val;
            }
        }

        // Fallback: candidate client billing or employee client billing
        if ($candidate && $candidate->client && $candidate->client->billing) {
            $val = $candidate->client->billing->value;
            if ($val !== null && is_numeric($val) && (float) $val > 0) {
                return (float) $val;
            }
        }

        $client = $this->relationLoaded('client') ? $this->getRelation('client') : null;
        if (!$client && !empty($this->client_id) && static::getConnectionResolver()) {
            try {
                $client = $this->client;
            } catch (\Throwable $e) {
                $client = null;
            }
        }

        if ($client && $client->billing) {
            $val = $client->billing->value;
            if ($val !== null && is_numeric($val) && (float) $val > 0) {
                return (float) $val;
            }
        }

        return null;
    }

    /**
     * Accessor for client requirement billing percentage.
     */
    public function getRequirementBillingPercentageAttribute(): ?float
    {
        return $this->getClientRequirementBillingPercentage();
    }

    /**
     * Retrieve contract duration details based on Employee and linked Candidate contract dates.
     *
     * @return array{duration: string, from_date: ?string, to_date: ?string, detail: string, days: int}
     */
    public function getContractDurationInfo(): array
    {
        $from = $this->contract_from_date;
        $to = $this->contract_to_date;

        if (!$from || !$to) {
            $candidate = $this->getMatchingCandidate();
            if ($candidate) {
                $from = $from ?: $candidate->contract_from_date;
                $to = $to ?: $candidate->contract_to_date;
            }
        }

        if (!$from || !$to) {
            return [
                'duration' => '',
                'duration_text' => '',
                'from_date' => null,
                'to_date' => null,
                'detail' => '',
                'days' => 0,
            ];
        }

        $fromDate = \Carbon\Carbon::parse($from)->startOfDay();
        $toDate = \Carbon\Carbon::parse($to)->startOfDay();

        if ($toDate->lt($fromDate)) {
            return [
                'duration' => '',
                'duration_text' => '',
                'from_date' => $fromDate->format('Y-m-d'),
                'to_date' => $toDate->format('Y-m-d'),
                'detail' => '',
                'days' => 0,
            ];
        }

        $totalDays = (int) $fromDate->diffInDays($toDate) + 1;
        $fromStr = $fromDate->format('d-M-Y');
        $toStr = $toDate->format('d-M-Y');

        if ($totalDays >= 360 && $totalDays <= 370) {
            $duration = '1 Year';
        } elseif ($totalDays >= 720 && $totalDays <= 740) {
            $duration = '2 Years';
        } else {
            $months = max(1, (int) round($totalDays / 30.4375));
            if ($months >= 12 && $months % 12 === 0) {
                $years = (int) ($months / 12);
                $duration = $years . ' Year' . ($years > 1 ? 's' : '');
            } else {
                $duration = $months . ' Month' . ($months > 1 ? 's' : '');
            }
        }

        return [
            'duration' => $duration,
            'duration_text' => $duration,
            'from_date' => $fromDate->format('Y-m-d'),
            'to_date' => $toDate->format('Y-m-d'),
            'detail' => $duration . ' (' . $fromStr . ' to ' . $toStr . ')',
            'days' => $totalDays,
        ];
    }

    /**
     * Contract duration attribute accessor.
     */
    public function getContractDurationAttribute(): string
    {
        return $this->getContractDurationInfo()['duration'] ?? '';
    }

    /**
     * Contract duration detail attribute accessor.
     */
    public function getContractDurationDetailAttribute(): string
    {
        return $this->getContractDurationInfo()['detail'] ?? '';
    }

    /**
     * Get monthly salary from Contract Report (calculated based on working/present days).
     *
     * @param \Carbon\CarbonInterface|null $month
     * @return array
     */
    public function getContractReportSalary(?\Carbon\CarbonInterface $month = null): array
    {
        $month = $month ?: \Carbon\CarbonImmutable::now();
        $salaryMonth = $month->startOfMonth();

        // 1. Locate matching Candidate by email or name
        $candidate = $this->getMatchingCandidate();

        $salary = 0.0;
        $presentDays = (int) $month->daysInMonth;
        $absentDays = 0;
        $source = 'None';
        $reportMonthStr = null;

        if ($candidate) {
            $report = null;
            try {
                // Check contract report for current month first
                $report = ContractReport::where('candidate_id', $candidate->id)
                    ->whereDate('salary_month', $salaryMonth->toDateString())
                    ->first();

                // If not found for current month, retrieve latest contract report
                if (!$report) {
                    $report = ContractReport::where('candidate_id', $candidate->id)
                        ->latest('salary_month')
                        ->first();
                }
            } catch (\Throwable $e) {
                $report = null;
            }

            if ($report) {
                $daysInMonth = $report->salary_month ? $report->salary_month->daysInMonth : $month->daysInMonth;
                $presentDays = (int) ($report->present_days ?? $daysInMonth);
                $absentDays = (int) ($report->absent_days ?? 0);
                $payable = (float) $report->payable_salary;
                $takeHome = (float) $report->monthly_take_home;

                if ($report->is_hourly) {
                    $salary = $payable > 0 ? $payable : round((float) $report->hourly_salary * (float) ($report->worked_hours ?? 0), 2);
                } else {
                    if ($payable > 0) {
                        $salary = $payable;
                    } elseif ($takeHome > 0) {
                        $salary = round(max(0, $takeHome - ($takeHome / $daysInMonth) * $absentDays), 2);
                    }
                }

                $reportMonthStr = $report->salary_month ? $report->salary_month->format('M Y') : null;
                $source = 'Contract Report (' . ($reportMonthStr ?: 'Monthly') . ')';
            } elseif ($candidate->onboarding_ctc > 0) {
                $salary = round((float) $candidate->onboarding_ctc / 12, 2);
                $source = 'Candidate Onboarding CTC';
            } elseif ($candidate->take_home > 0) {
                $salary = (float) $candidate->take_home;
                $source = 'Candidate Take Home';
            }
        }

        // Fallback to employee monthly_gross if available
        if ($salary <= 0 && (float) $this->monthly_gross > 0) {
            $salary = (float) $this->monthly_gross;
            $source = 'Employee Monthly Gross';
        }

        $billingPct = (float) ($this->getClientRequirementBillingPercentage() ?? 0.0);
        $revenue = round($salary * ($billingPct / 100), 2);

        return [
            'salary' => round($salary, 2),
            'revenue' => $revenue,
            'billing_percentage' => $billingPct,
            'present_days' => $presentDays,
            'absent_days' => $absentDays,
            'days_in_month' => (int) $month->daysInMonth,
            'source' => $source,
            'report_month' => $reportMonthStr,
        ];
    }

    /**
     * Get monthly revenue from Contract Report (salary * billing percentage).
     */
    public function getContractReportRevenue(?\Carbon\CarbonInterface $month = null): float
    {
        return (float) ($this->getContractReportSalary($month)['revenue'] ?? 0.0);
    }

    /**
     * Get comprehensive investor-facing profile details for this employee:
     * - Profile Pic (Avatar URL)
     * - Name & Employee No
     * - Client
     * - Job Role (Designation)
     * - Salary Breakup (Gross, Basic, HRA, Conveyance, Allowances, PF, ESI, PT, TDS, Other Deductions, Net)
     * - Job Location
     * - Date of Joining (DOJ)
     * - Relieving Date
     * - Offer Letter (URL & File Name)
     *
     * @param float|null $overrideSalary
     * @param float|null $overrideRevenue
     * @return array
     */
    public function getInvestorProfileDetails(?float $overrideSalary = null, ?float $overrideRevenue = null): array
    {
        $salData = $this->getContractReportSalary();
        $grossSalary = (float) ($overrideSalary !== null ? $overrideSalary : ($salData['salary'] > 0 ? $salData['salary'] : ($this->monthly_gross > 0 ? $this->monthly_gross : $this->monthly_salary)));

        // Salary Earnings
        $basic = (float) $this->basic_salary;
        $hra = (float) $this->hra;
        $conveyance = (float) $this->conveyance;
        $medical = (float) $this->medical_allowance;
        $special = (float) $this->special_allowance;
        $overtime = (float) $this->overtime_amount;
        $lta = (float) $this->lta;
        $arrears = (float) $this->arrears;

        if ($basic <= 0 && $grossSalary > 0) {
            $basic = round($grossSalary * 0.50, 2);
            $hra = round($grossSalary * 0.30, 2);
            $special = round($grossSalary * 0.20, 2);
        }
        $totalEarnings = $basic + $hra + $conveyance + $medical + $special + $overtime + $lta + $arrears;
        if ($totalEarnings <= 0 && $grossSalary > 0) {
            $totalEarnings = $grossSalary;
        }

        // Salary Deductions
        $pf = (float) $this->pf_deduction;
        $esi = (float) $this->esi_deduction;
        $pt = (float) $this->pt_deduction;
        $incomeTax = (float) $this->income_tax;
        $salaryAdvance = (float) $this->salary_advance;
        $fines = (float) $this->fines;
        $labourWelfare = (float) $this->labour_welfare_fund;
        $otherDeductions = (float) $this->other_deductions;

        // Fallback standard TDS (10%) if not explicitly specified on employee record
        if ($incomeTax <= 0 && $grossSalary > 0) {
            $incomeTax = round($grossSalary * 0.10, 2);
        }

        $totalDeductions = $pf + $esi + $pt + $incomeTax + $salaryAdvance + $fines + $labourWelfare + $otherDeductions;
        $netSalary = max(0.0, round($grossSalary - $totalDeductions, 2));

        // Client & Job Location
        $clientObj = $this->relationLoaded('client') ? $this->getRelation('client') : $this->client;
        $clientName = $clientObj?->client ?: '-';

        $location = null;
        if ($clientObj && $clientObj->location) {
            $location = $clientObj->location->location;
        } elseif ($this->current_residential_address) {
            $location = trim(explode("\n", (string) $this->current_residential_address)[0]);
        } elseif ($this->permanent_address) {
            $location = trim(explode("\n", (string) $this->permanent_address)[0]);
        }
        if (empty($location)) {
            $cand = $this->getMatchingCandidate();
            $location = $cand?->current_location ?: ($cand?->preferred_location ?: 'Bengaluru, India');
        }

        // Offer Letter URL
        $offerLetterUrl = null;
        if (!empty($this->offer_letter)) {
            $offerLetterUrl = $this->safeAssetUrl('uploads/employees/documents/' . $this->offer_letter);
        }

        // DOJ & Relieving Date
        $doj = $this->date_of_joining
            ? $this->date_of_joining->format('d M Y')
            : ($this->contract_from_date ? $this->contract_from_date->format('d M Y') : '—');

        $relieving = $this->relieving_date
            ? $this->relieving_date->format('d M Y')
            : '-';

        return [
            'id' => $this->id,
            'name' => $this->employee_name,
            'employee_no' => $this->employee_no ?: ('SZ' . str_pad($this->id, 3, '0', STR_PAD_LEFT)),
            'avatar_url' => $this->avatar_url,
            'designation' => $this->designation ?: 'Staff',
            'client' => $clientName,
            'job_location' => $location,
            'date_of_joining' => $doj,
            'relieving_date' => $relieving,
            'offer_letter_name' => $this->offer_letter,
            'offer_letter_url' => $offerLetterUrl,
            'salary' => $grossSalary,
            'revenue' => $overrideRevenue !== null ? $overrideRevenue : (float) ($salData['revenue'] ?? 0.0),
            'salary_breakup' => [
                'gross' => $grossSalary,
                'basic' => $basic,
                'hra' => $hra,
                'conveyance' => $conveyance,
                'medical' => $medical,
                'special' => $special,
                'overtime' => $overtime,
                'lta' => $lta,
                'arrears' => $arrears,
                'total_earnings' => $totalEarnings,
                'pf' => $pf,
                'esi' => $esi,
                'pt' => $pt,
                'tds' => $incomeTax,
                'salary_advance' => $salaryAdvance,
                'fines' => $fines,
                'labour_welfare' => $labourWelfare,
                'other_deductions' => $otherDeductions,
                'total_deductions' => $totalDeductions,
                'net_salary' => $netSalary,
            ],
        ];
    }
}
