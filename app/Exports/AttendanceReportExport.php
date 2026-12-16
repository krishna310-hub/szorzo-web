<?php
namespace App\Exports;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
class AttendanceReportExport implements FromCollection, WithHeadings, WithMapping {
    public function __construct(private Collection $records, private array $employeeTotals = []) {}
    public function collection(): Collection { return $this->records; }
    public function headings(): array
    {
        return [
            'Date',
            'Employee ID',
            'Employee / User',
            'Email',
            'Attendance Status',
            'Timer Status',
            'Check In',
            'Check Out',
            'Working Hours',
            'OT Hours',
            'Employee Filtered Total Hours (Worked / Required)',
            'Break Time (Tea)',
            'Lunch Time',
            'Total Break Time',
            'Leave Type',
            'Remarks',
        ];
    }

    public function map($row): array
    {
        $empKey = $row->user_id ? 'u_' . $row->user_id : ('e_' . $row->employee_id);
        $empTot = $this->employeeTotals[$empKey] ?? null;
        $filteredTotal = $empTot ? ($empTot['worked_vs_required_time'] ?? ($empTot['formatted_work_time'] . ' / ' . ($empTot['formatted_required_time'] ?? '—'))) : '—';

        return [
            $row->attendance_date ? $row->attendance_date->format('Y-m-d') : '',
            $row->employee_no ?? '—',
            $row->display_name,
            $row->user?->email ?? $row->employee?->official_mail ?? '—',
            str_replace('_', ' ', ucwords((string) $row->status, '_')),
            str_replace('_', ' ', ucwords((string) ($row->timer_status ?? 'not_started'), '_')),
            $row->check_in ? substr((string) $row->check_in, 0, 5) : '—',
            $row->check_out ? substr((string) $row->check_out, 0, 5) : '—',
            $row->formatted_work_time,
            (float) ($row->ot_hours ?? 0) > 0 ? $row->formatted_ot_hours : '0',
            $filteredTotal,
            $row->formatted_break_time,
            $row->formatted_lunch_time,
            $row->formatted_total_break_time,
            $row->leaveRequest?->leave_type ?? '—',
            $row->remarks ?? '',
        ];
    }
}
