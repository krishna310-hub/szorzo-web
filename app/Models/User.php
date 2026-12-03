<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Builder;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'profile_picture',
        'cover_picture',
        'phone_number',
        'role_id',
        'is_active'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isSuperAdmin(): bool
    {
        if ($this->resource_type === 'super_admin') {
            return true;
        }

        try {
            if ($this->relationLoaded('role')) {
                $role = $this->getRelation('role');
                if ($role) {
                    $level = str_replace('_', '-', strtolower((string) $role->access_level));
                    if (in_array($level, ['super-admin', 'admin'], true)) {
                        return true;
                    }
                }
            } elseif ($this->getConnectionResolver() && $this->role) {
                $level = str_replace('_', '-', strtolower((string) $this->role->access_level));
                if (in_array($level, ['super-admin', 'admin'], true)) {
                    return true;
                }
            }
        } catch (\Throwable) {
            return false;
        }

        return false;
    }

    public function isAdmin(): bool
    {
        return $this->isSuperAdmin();
    }

    /**
     * Determine whether the user belongs to the Recruiter role group.
     */
    public function isRecruiter(): bool
    {
        if ($this->id === 1) {
            return false;
        }

        $accessLevel = str_replace(['_', ' '], '-', strtolower(trim((string) ($this->role?->access_level ?? ''))));
        $roleName = str_replace(['_', ' '], '-', strtolower(trim((string) ($this->role?->name ?? ''))));

        return str_contains($accessLevel, 'recruiter')
            || str_contains($accessLevel, 'delivery-lead')
            || str_contains($accessLevel, 'sourcing')
            || str_contains($roleName, 'recruiter')
            || str_contains($roleName, 'delivery lead')
            || str_contains($roleName, 'sourcing')
            || str_contains($roleName, 'rinos');
    }

    /**
     * Determine whether the user belongs to the Sales role group.
     */
    public function isSales(): bool
    {
        if ($this->id === 1) {
            return false;
        }

        $accessLevel = str_replace(['_', ' '], '-', strtolower(trim((string) ($this->role?->access_level ?? ''))));
        $roleName = str_replace(['_', ' '], '-', strtolower(trim((string) ($this->role?->name ?? ''))));

        return str_contains($accessLevel, 'sales')
            || str_contains($accessLevel, 'business-dev')
            || str_contains($accessLevel, 'bd')
            || str_contains($roleName, 'sales')
            || str_contains($roleName, 'business development')
            || str_contains($roleName, 'bd');
    }

    /**
     * Determine whether the user belongs to the Invester role group (Default Role ID 6).
     */
    public function isInvestor(): bool
    {
        if ($this->id === 1) {
            return false;
        }

        if ((int) $this->role_id === 6) {
            return true;
        }

        try {
            $role = $this->relationLoaded('role') ? $this->getRelation('role') : ($this->getConnectionResolver() ? $this->role : null);
            $accessLevel = str_replace(['_', ' '], '-', strtolower(trim((string) ($role?->access_level ?? ''))));
            $roleName = str_replace(['_', ' '], '-', strtolower(trim((string) ($role?->name ?? ''))));

            return str_contains($accessLevel, 'invest')
                || str_contains($roleName, 'invest');
        } catch (\Throwable) {
            return (int) $this->role_id === 6;
        }
    }

    /**
     * Determine whether the user belongs to the Management / Super Admin / Subadmin role group.
     */
    public function isManagement(): bool
    {
        if ($this->id === 1 || $this->isSuperAdmin()) {
            return true;
        }

        if ($this->isRecruiter() || $this->isSales() || $this->isInvestor()) {
            return false;
        }

        return true;
    }

    /**
     * Resolve the designated login portal for this user: 'mgmt', 'rinos', 'sales', or 'investor'.
     */
    public function getDesignatedPortal(): string
    {
        if ($this->isInvestor()) {
            return 'investor';
        }

        if ($this->isRecruiter()) {
            return 'rinos';
        }

        if ($this->isSales()) {
            return 'sales';
        }

        return 'mgmt';
    }

    /**
     * Check if user is allowed to log in via the given portal ('mgmt', 'rinos', 'sales', 'investor').
     */
    public function isAllowedForPortal(string $portal): bool
    {
        return $this->getDesignatedPortal() === strtolower(trim($portal));
    }

    public function role()
    {
        return $this->belongsTo(Role::class,'role_id');
    }

    public function employee()
    {
        return $this->hasOne(Employee::class, 'official_mail', 'email');
    }

    public function invester()
    {
        return $this->hasOne(Invester::class, 'user_id');
    }

    public function linkedInvester(): ?Invester
    {
        if ($this->invester) {
            return $this->invester;
        }

        if (!empty($this->ref)) {
            $inv = Invester::where('invester_id', $this->ref)->first();
            if ($inv) {
                return $inv;
            }
        }

        $email = mb_strtolower(trim((string) $this->email));
        if ($email !== '') {
            $inv = Invester::whereRaw('LOWER(primary_email) = ?', [$email])
                ->orWhereRaw('LOWER(alternate_email) = ?', [$email])
                ->first();
            if ($inv) {
                return $inv;
            }
        }

        return Invester::whereRaw('LOWER(name) = ?', [mb_strtolower(trim((string) $this->name))])->first();
    }

    public function attendances() { return $this->hasMany(Attendance::class); }
    public function leaveRequests() { return $this->hasMany(LeaveRequest::class); }

    public function scopeEligibleForAttendance(Builder $query): Builder
    {
        return $query->where('is_active', 1)
            ->where(function (Builder $q) {
                $q->whereNull('role_id')
                    ->orWhere('role_id', '!=', 6);
            })
            ->whereHas('role', fn (Builder $role) => $role
                ->whereNotIn('access_level', ['super_admin', 'invester', 'investor'])
                ->whereNotIn('name', ['invester', 'investor']));
    }

    public function scopeInternalEmployees(Builder $query): Builder
    {
        return $query->eligibleForAttendance()
            ->whereDoesntHave('employee', function ($emp) {
                $emp->where('employment_type', Employee::EMPLOYMENT_TYPE_EXTERNAL);
            });
    }

    public function isInternalEmployee(): bool
    {
        if ($this->isInvestor() || (int) $this->role_id === 6) {
            return false;
        }

        if (!$this->is_active) {
            return false;
        }

        $emp = $this->linkedEmployee();
        if ($emp) {
            return $emp->isInternal();
        }

        $accessLevel = strtolower((string) ($this->role?->access_level ?? ''));
        if (in_array($accessLevel, ['invester', 'investor', 'external', 'client'], true)) {
            return false;
        }

        $roleName = strtolower((string) ($this->role?->name ?? ''));
        if (in_array($roleName, ['invester', 'investor', 'external', 'client'], true)) {
            return false;
        }

        return true;
    }

    /**
     * Employees employed on the supplied attendance date, including inactive
     * accounts so historical attendance can still be entered or corrected.
     */
    public function scopeEmployedOn(Builder $query, string $date): Builder
    {
        return $query->where(function (Builder $q) {
                $q->whereNull('role_id')
                    ->orWhere('role_id', '!=', 6);
            })
            ->whereHas('role', fn (Builder $role) => $role
                ->whereNotIn('access_level', ['super_admin', 'invester', 'investor'])
                ->whereNotIn('name', ['invester', 'investor']))
            ->whereExists(function ($employee) use ($date) {
                $employee->selectRaw('1')->from('employees')
                    ->whereNull('employees.deleted_at')
                    ->where(function ($email) {
                        $email->whereRaw('LOWER(employees.official_mail) = LOWER(users.email)')
                            ->orWhereRaw('LOWER(employees.personal_mail) = LOWER(users.email)');
                    })
                    ->where(function ($q) use ($date) {
                        $q->whereNull('employees.date_of_joining')->orWhereDate('employees.date_of_joining', '<=', $date);
                    })
                    ->where(function ($q) use ($date) {
                        $q->whereNull('employees.relieving_date')->orWhereDate('employees.relieving_date', '>=', $date);
                    });
            });
    }

    /**
     * Employees employed at any point during the supplied date range, including
     * inactive accounts so historical monthly attendance remains visible.
     */
    public function scopeEmployedBetween(Builder $query, string $startDate, string $endDate): Builder
    {
        return $query->where(function (Builder $q) {
                $q->whereNull('role_id')
                    ->orWhere('role_id', '!=', 6);
            })
            ->whereHas('role', fn (Builder $role) => $role
                ->whereNotIn('access_level', ['super_admin', 'invester', 'investor'])
                ->whereNotIn('name', ['invester', 'investor']))
            ->where(function (Builder $q) use ($startDate, $endDate) {
                $q->where(function (Builder $active) use ($startDate, $endDate) {
                    $active->where('is_active', 1)
                        ->where(function (Builder $empCheck) use ($startDate, $endDate) {
                            $empCheck->whereNotExists(function ($employee) {
                                    $employee->selectRaw('1')->from('employees')
                                        ->whereNull('employees.deleted_at')
                                        ->where(function ($email) {
                                            $email->whereRaw('LOWER(employees.official_mail) = LOWER(users.email)')
                                                ->orWhereRaw('LOWER(employees.personal_mail) = LOWER(users.email)');
                                        });
                                })
                                ->orWhereExists(function ($employee) use ($startDate, $endDate) {
                                    $employee->selectRaw('1')->from('employees')
                                        ->whereNull('employees.deleted_at')
                                        ->where(function ($email) {
                                            $email->whereRaw('LOWER(employees.official_mail) = LOWER(users.email)')
                                                ->orWhereRaw('LOWER(employees.personal_mail) = LOWER(users.email)');
                                        })
                                        ->where(function ($d) use ($endDate) {
                                            $d->whereNull('employees.date_of_joining')
                                                ->orWhereDate('employees.date_of_joining', '<=', $endDate);
                                        })
                                        ->where(function ($d) use ($startDate) {
                                            $d->whereNull('employees.relieving_date')
                                                ->orWhereDate('employees.relieving_date', '>=', $startDate);
                                        });
                                });
                        });
                })
                ->orWhere(function (Builder $inactive) use ($startDate, $endDate) {
                    $inactive->where('is_active', 0)
                        ->whereNotExists(function ($relievedBefore) use ($startDate) {
                            $relievedBefore->selectRaw('1')->from('employees')
                                ->whereNull('employees.deleted_at')
                                ->where(function ($email) {
                                    $email->whereRaw('LOWER(employees.official_mail) = LOWER(users.email)')
                                        ->orWhereRaw('LOWER(employees.personal_mail) = LOWER(users.email)');
                                })
                                ->whereNotNull('employees.relieving_date')
                                ->whereDate('employees.relieving_date', '<', $startDate);
                        })
                        ->where(function (Builder $inMonth) use ($startDate, $endDate) {
                            $inMonth->whereExists(function ($employee) use ($startDate, $endDate) {
                                    $employee->selectRaw('1')->from('employees')
                                        ->whereNull('employees.deleted_at')
                                        ->where(function ($email) {
                                            $email->whereRaw('LOWER(employees.official_mail) = LOWER(users.email)')
                                                ->orWhereRaw('LOWER(employees.personal_mail) = LOWER(users.email)');
                                        })
                                        ->whereNotNull('employees.relieving_date')
                                        ->whereDate('employees.relieving_date', '>=', $startDate)
                                        ->where(function ($d) use ($endDate) {
                                            $d->whereNull('employees.date_of_joining')
                                                ->orWhereDate('employees.date_of_joining', '<=', $endDate);
                                        });
                                })
                                ->orWhereHas('attendances', function (Builder $att) use ($startDate, $endDate) {
                                    $att->whereBetween('attendance_date', [$startDate, $endDate])
                                        ->where(function (Builder $meaningful) {
                                            $meaningful->whereIn('status', ['present', 'absent', 'half_day', 'on_leave'])
                                                ->orWhereNotNull('check_in')
                                                ->orWhere('total_work_seconds', '>', 0);
                                        });
                                });
                        });
                });
            });
    }

    public function linkedEmployee(): ?Employee
    {
        if ($this->relationLoaded('employee') && $this->employee) {
            return $this->employee;
        }

        if ($this->isInvestor() || (int) $this->role_id === 6) {
            return null;
        }

        try {
            if (!static::getConnectionResolver()) {
                return null;
            }

            $employee = Employee::where(function ($query) {
                $query->whereRaw('LOWER(official_mail) = ?', [mb_strtolower($this->email)])
                    ->orWhereRaw('LOWER(personal_mail) = ?', [mb_strtolower($this->email)]);
            })->first();

            if ($employee) {
                return $employee;
            }

            if (!empty($this->ref)) {
                $employee = Employee::where('employee_no', $this->ref)->first();
                if ($employee) {
                    return $employee;
                }
            }
        } catch (\Throwable) {
            return null;
        }

        return Employee::whereRaw('LOWER(employee_name) = ?', [mb_strtolower($this->name)])->first();
    }

    public function getOrCreateEmployee(): ?Employee
    {
        if ($this->isInvestor() || (int) $this->role_id === 6) {
            return null;
        }

        $employee = $this->linkedEmployee();
        if ($employee) {
            if (empty($employee->official_mail)) {
                $employee->update(['official_mail' => $this->email]);
            }
            return $employee;
        }

        $maxNo = 0;
        foreach (Employee::pluck('employee_no') as $no) {
            if (preg_match('/SZ\s*0*(\d+)/i', (string) $no, $m)) {
                $maxNo = max($maxNo, (int) $m[1]);
            }
        }
        $nextNo = 'SZ ' . str_pad($maxNo + 1, 3, '0', STR_PAD_LEFT);

        return Employee::create([
            'employee_name' => $this->name,
            'employee_no' => $nextNo,
            'official_mail' => $this->email,
            'designation' => $this->role?->name ?? 'Staff',
            'employment_type' => 'Internal',
            'status' => 1,
        ]);
    }

    public function todayAttendance(?string $date = null): ?Attendance
    {
        if ($this->isInvestor() || (int) $this->role_id === 6) {
            return null;
        }

        $date = $date ?? now()->toDateString();
        $employee = $this->linkedEmployee();
        
        $attendance = null;
        if ($employee) {
            $attendance = Attendance::where('employee_id', $employee->id)->whereDate('attendance_date', $date)->first();
        }
        if (!$attendance) {
            $attendance = Attendance::where('user_id', $this->id)->whereDate('attendance_date', $date)->first();
        }
        return $attendance;
    }
}

