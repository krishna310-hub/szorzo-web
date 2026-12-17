<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeMonthlyOvertime extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'year',
        'month',
        'ot_hours',
        'ot_hourly_rate',
        'ot_amount',
        'others_pf_er_ee',
        'source',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'month' => 'integer',
            'ot_hours' => 'decimal:2',
            'ot_hourly_rate' => 'decimal:2',
            'ot_amount' => 'decimal:2',
            'others_pf_er_ee' => 'decimal:2',
        ];
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Sum daily attendance OT hours for an employee/user within a date range.
     */
    public static function sumAttendanceOtHours(?Employee $employee, ?User $user, string $fromDate, string $toDate): float
    {
        try {
            if (! static::getConnectionResolver() || ! \Illuminate\Support\Facades\Schema::hasColumn('attendances', 'ot_hours')) {
                return 0.0;
            }

            $empId = $employee?->id;
            $usrId = $user?->id;

            if (! $empId && ! $usrId) {
                return 0.0;
            }

            $query = Attendance::query()
                ->whereBetween('attendance_date', [$fromDate, $toDate]);

            if ($empId && $usrId) {
                $query->where(function ($q) use ($empId, $usrId) {
                    $q->where('employee_id', $empId)
                      ->orWhere('user_id', $usrId);
                });
            } elseif ($empId) {
                $query->where('employee_id', $empId);
            } else {
                $query->where('user_id', $usrId);
            }

            return round((float) $query->sum('ot_hours'), 2);
        } catch (\Throwable) {
            return 0.0;
        }
    }

    /**
     * Synchronize the monthly overtime record from daily attendance OT entries.
     */
    public static function syncFromAttendance(?Employee $employee, string $date, ?int $updatedBy = null): void
    {
        if (! $employee || ! $employee->id) {
            return;
        }

        try {
            if (! static::getConnectionResolver() || ! \Illuminate\Support\Facades\Schema::hasTable('employee_monthly_overtimes')) {
                return;
            }

            $carbon = \Carbon\CarbonImmutable::parse($date);
            $year = (int) $carbon->year;
            $month = (int) $carbon->month;
            $fromDate = $carbon->startOfMonth()->toDateString();
            $toDate = $carbon->endOfMonth()->toDateString();

            $totalOtHours = self::sumAttendanceOtHours($employee, $employee->linkedUser(), $fromDate, $toDate);
            $existing = self::where('employee_id', $employee->id)
                ->where('year', $year)
                ->where('month', $month)
                ->first();

            if (! $existing && $totalOtHours <= 0) {
                return;
            }

            $rate = (float) ($employee->overtime_hourly_rate ?? 0);
            $amount = round($totalOtHours * $rate, 2);

            self::updateOrCreate(
                [
                    'employee_id' => $employee->id,
                    'year' => $year,
                    'month' => $month,
                ],
                [
                    'ot_hours' => $totalOtHours,
                    'ot_hourly_rate' => $rate > 0 ? $rate : null,
                    'ot_amount' => $amount,
                    'source' => 'attendance',
                    'updated_by' => $updatedBy,
                ]
            );
        } catch (\Throwable) {
            // Silently ignore if tables/columns are unavailable
        }
    }

    /**
     * Save or update a monthly overtime record directly from Attendance or Payslip UI.
     */
    public static function saveMonthlyOvertime(
        Employee $employee,
        int $year,
        int $month,
        float $otHours,
        ?float $otHourlyRate = null,
        ?float $otAmount = null,
        string $source = 'payslip',
        ?int $updatedBy = null,
        ?float $othersPfErEe = null
    ): self {
        $otHours = round(max(0.0, $otHours), 2);
        $rate = $otHourlyRate !== null
            ? round(max(0.0, $otHourlyRate), 2)
            : round(max(0.0, (float) ($employee->overtime_hourly_rate ?? 0)), 2);

        $amount = $otAmount !== null
            ? round(max(0.0, $otAmount), 2)
            : round($otHours * $rate, 2);

        $attributes = [
            'ot_hours' => $otHours,
            'ot_hourly_rate' => $rate > 0 ? $rate : null,
            'ot_amount' => $amount,
            'source' => $source,
            'updated_by' => $updatedBy,
        ];

        try {
            if ($othersPfErEe !== null && \Illuminate\Support\Facades\Schema::hasColumn('employee_monthly_overtimes', 'others_pf_er_ee')) {
                $attributes['others_pf_er_ee'] = round(max(0.0, $othersPfErEe), 2);
            }
        } catch (\Throwable) {
            // Ignore if column doesn't exist yet
        }

        return self::updateOrCreate(
            [
                'employee_id' => $employee->id,
                'year' => $year,
                'month' => $month,
            ],
            $attributes
        );
    }
}
