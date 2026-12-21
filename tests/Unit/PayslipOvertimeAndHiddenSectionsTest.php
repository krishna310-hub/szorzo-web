<?php

namespace Tests\Unit;

use App\Exports\AttendanceMonthlyExport;
use App\Exports\AttendanceReportExport;
use App\Http\Controllers\backend\PayslipController;
use App\Http\Requests\StoreAttendanceRequest;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Mode;
use App\Models\Role;
use App\Models\User;
use App\Services\PayslipService;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class PayslipOvertimeAndHiddenSectionsTest extends TestCase
{
    public function test_contract_employee_with_explicit_structure_calculates_overtime_from_hours_and_fixed_rate(): void
    {
        $service = new PayslipService();
        $contractMode = new Mode(['mode' => 'Contract']);

        $emp = new Employee([
            'id' => 14,
            'employee_name' => 'ANKIT KUMAR BHADOLA',
            'employee_no' => 'SZ 014',
            'employment_type' => 'External',
            'salary_slip' => 'PF',
            'monthly_gross' => 149865.00,
            'basic_salary' => 75833.00,
            'hra' => 30333.00,
            'conveyance' => 7583.00,
            'medical_allowance' => 7583.00,
            'special_allowance' => 28533.00,
            'overtime_hourly_rate' => 500.00,
        ]);
        $emp->setRelation('mode', $contractMode);
        $emp->setRelation('client', null);

        // 4 OT hours @ ₹500/hr = ₹2,000 in both Full and Actual columns
        $data = $service->getPayslipData($emp, 11, 2026, ['ot_hours' => 4]);

        $this->assertSame(4.0, (float) $data['ot_hours']);
        $this->assertSame(500.0, (float) $data['ot_hourly_rate']);
        $this->assertSame(2000.0, (float) $data['earnings']['overtime']['full']);
        $this->assertSame('2000', PayslipService::formatAmount($data['earnings']['overtime']['full']));
        $this->assertSame(2000.0, (float) $data['earnings']['overtime']['actual']);
        $this->assertSame('2000', PayslipService::formatAmount($data['earnings']['overtime']['actual']));

        $this->assertSame(151865.0, (float) $data['total_earnings_full']);
        $this->assertSame(151865.0, (float) $data['total_earnings_actual']);
        $this->assertSame(1800.0, (float) $data['deductions']['pf']['actual']);
        $this->assertSame(200.0, (float) $data['deductions']['pt']['actual']);
        $this->assertSame(2000.0, (float) $data['total_deductions_actual']);
        $this->assertSame(149865.0, (float) $data['net_pay']);
    }

    public function test_contract_employee_without_explicit_structure_adds_overtime_without_inflating_pf(): void
    {
        $service = new PayslipService();
        $contractMode = new Mode(['mode' => 'Contract']);

        $emp = new Employee([
            'id' => 25,
            'employee_name' => 'Contract Staff',
            'employee_no' => 'SZ 025',
            'employment_type' => 'External',
            'salary_slip' => 'PF',
            'monthly_gross' => 10000.00,
            'overtime_hourly_rate' => 250.00,
        ]);
        $emp->setRelation('mode', $contractMode);
        $emp->setRelation('client', null);

        // 4.5 OT hours @ ₹250/hr = ₹1,125
        $data = $service->getPayslipData($emp, 11, 2026, ['ot_hours' => 4.5]);

        $this->assertSame(4.5, (float) $data['ot_hours']);
        $this->assertSame(1125.0, (float) $data['earnings']['overtime']['full']);
        $this->assertSame(1125.0, (float) $data['earnings']['overtime']['actual']);
        $this->assertSame(11125.0, (float) $data['total_earnings_full']);
        $this->assertSame(11125.0, (float) $data['total_earnings_actual']);
        // PF calculated on regular earnings (10000 * 12% = 1200), not on overtime
        $this->assertSame(1200.0, (float) $data['deductions']['pf']['actual']);
        $this->assertSame(0.0, (float) $data['deductions']['pt']['actual']);
        $this->assertSame(9925.0, (float) $data['net_pay']);
    }

    public function test_fte_and_tds_employees_calculate_overtime_accurately(): void
    {
        $service = new PayslipService();
        $fteMode = new Mode(['mode' => 'Full Time']);

        // 1. FTE PF employee
        $fteEmp = new Employee([
            'id' => 31,
            'employee_name' => 'FTE Staff',
            'employee_no' => 'SZ 031',
            'employment_type' => 'Internal',
            'salary_slip' => 'PF',
            'monthly_gross' => 40000.00,
            'basic_salary' => 20000.00,
            'hra' => 8000.00,
            'special_allowance' => 12000.00,
            'overtime_hourly_rate' => 300.00,
        ]);
        $fteEmp->setRelation('mode', $fteMode);
        $fteEmp->setRelation('client', null);

        $fteData = $service->getPayslipData($fteEmp, 10, 2026, ['ot_hours' => 3]);
        $this->assertSame(900.0, (float) $fteData['earnings']['overtime']['full']);
        $this->assertSame(900.0, (float) $fteData['earnings']['overtime']['actual']);
        $this->assertSame(40900.0, (float) $fteData['total_earnings_full']);
        $this->assertSame(40900.0, (float) $fteData['total_earnings_actual']);
        $this->assertSame(1800.0, (float) $fteData['deductions']['pf']['actual']);
        $this->assertSame(200.0, (float) $fteData['deductions']['pt']['actual']);
        $this->assertSame(38900.0, (float) $fteData['net_pay']);

        // 2. TDS employee (10% TDS applies to total payout including OT)
        $tdsEmp = new Employee([
            'id' => 32,
            'employee_name' => 'TDS Staff',
            'employee_no' => 'SZ 032',
            'employment_type' => 'External',
            'salary_slip' => 'TDS',
            'monthly_gross' => 45000.00,
            'overtime_hourly_rate' => 500.00,
        ]);
        $tdsEmp->setRelation('mode', new Mode(['mode' => 'Contract']));
        $tdsEmp->setRelation('client', null);

        $tdsData = $service->getPayslipData($tdsEmp, 10, 2026, ['ot_hours' => 2]);
        $this->assertSame(1000.0, (float) $tdsData['earnings']['overtime']['full']);
        $this->assertSame(1000.0, (float) $tdsData['earnings']['overtime']['actual']);
        $this->assertSame(46000.0, (float) $tdsData['total_earnings_full']);
        $this->assertSame(46000.0, (float) $tdsData['total_earnings_actual']);
        $this->assertSame(4600.0, (float) $tdsData['deductions']['income_tax']['actual']);
        $this->assertSame(41400.0, (float) $tdsData['net_pay']);
    }

    public function test_employee_without_overtime_rate_or_hours_shows_zero_cleanly(): void
    {
        $service = new PayslipService();
        $emp = new Employee([
            'id' => 40,
            'employee_name' => 'No OT Rate Staff',
            'employee_no' => 'SZ 040',
            'monthly_gross' => 30000.00,
            'overtime_hourly_rate' => null,
        ]);
        $emp->setRelation('mode', new Mode(['mode' => 'Full Time']));
        $emp->setRelation('client', null);

        $data = $service->getPayslipData($emp, 10, 2026, ['ot_hours' => 5]);
        $this->assertSame(5.0, (float) $data['ot_hours']);
        $this->assertSame(0.0, (float) $data['ot_hourly_rate']);
        $this->assertSame(0.0, (float) $data['earnings']['overtime']['full']);
        $this->assertSame(0.0, (float) $data['earnings']['overtime']['actual']);
        $this->assertSame('00', PayslipService::formatAmount($data['earnings']['overtime']['actual']));
    }

    public function test_restored_rows_and_others_pf_er_ee_column_render_across_all_payslip_views(): void
    {
        $baseDir = dirname(__DIR__, 2);
        $indexView = file_get_contents($baseDir . '/resources/views/backend/payslip/index.blade.php');
        $pdfView = file_get_contents($baseDir . '/resources/views/backend/payslip/pdf.blade.php');
        $invoiceView = file_get_contents($baseDir . '/resources/views/backend/contract-reports/invoice.blade.php');

        foreach ([$indexView, $pdfView, $invoiceView] as $viewContent) {
            $this->assertStringContainsString("\$earnings['lta']", $viewContent);
            $this->assertStringContainsString("\$earnings['arrears']", $viewContent);
            $this->assertStringContainsString("\$deductions['lwf']", $viewContent);
            $this->assertStringContainsString("\$deductions['other']", $viewContent);
            $this->assertStringContainsString("\$deductions['others_pf_er_ee']", $viewContent);
            $this->assertStringContainsString("\$earnings['overtime']['full']", $viewContent);
            $this->assertStringContainsString("\$earnings['overtime']['actual']", $viewContent);
        }

        // Render payslip PDF and Contract Invoice Blade views with real service data
        $service = new PayslipService();
        $emp = new Employee([
            'id' => 14,
            'employee_name' => 'ANKIT KUMAR BHADOLA',
            'employee_no' => 'SZ 014',
            'salary_slip' => 'PF',
            'monthly_gross' => 149865.00,
            'basic_salary' => 75833.00,
            'hra' => 30333.00,
            'conveyance' => 7583.00,
            'medical_allowance' => 7583.00,
            'special_allowance' => 28533.00,
            'overtime_hourly_rate' => 500.00,
        ]);
        $emp->setRelation('mode', new Mode(['mode' => 'Contract']));
        $emp->setRelation('client', null);

        $data = $service->getPayslipData($emp, 11, 2026, [
            'ot_hours' => 4,
            'others_pf_er_ee' => 3600,
        ]);

        // Others ( PF ER + EE ) = 3600 adds to Total Deductions (2000 + 3600 = 5600) and subtracts from Net Pay (151865 - 5600 = 146265)
        $this->assertSame(3600.0, (float) $data['others_pf_er_ee']);
        $this->assertSame(3600.0, (float) $data['deductions']['others_pf_er_ee']['actual']);
        $this->assertSame('Others ( PF ER + EE )', $data['deductions']['others_pf_er_ee']['label']);
        $this->assertSame(5600.0, (float) $data['total_deductions_actual']);
        $this->assertSame(146265.0, (float) $data['net_pay']);

        $renderedPdf = view('backend.payslip.pdf', $data)->render();
        $this->assertStringContainsString('Over Time', $renderedPdf);
        $this->assertMatchesRegularExpression('/Over Time<\/td>\s*<td[^>]*>2000<\/td>\s*<td[^>]*>2000<\/td>/', $renderedPdf);
        $this->assertMatchesRegularExpression('/Total Earnings: INR\.<\/td>\s*<td[^>]*>151865<\/td>\s*<td[^>]*>151865<\/td>/', $renderedPdf);
        $this->assertStringContainsString('LTA', $renderedPdf);
        $this->assertStringContainsString('Arrears', $renderedPdf);
        $this->assertStringContainsString('Labour Welfare Fund', $renderedPdf);
        $this->assertStringContainsString('Other Deduction', $renderedPdf);
        $this->assertStringContainsString('Others ( PF ER + EE )', $renderedPdf);
        $this->assertStringContainsString('3600', $renderedPdf);
        $this->assertStringContainsString('5600', $renderedPdf);
        $this->assertStringContainsString('146265', $renderedPdf);

        $renderedInvoice = view('backend.contract-reports.invoice', $data)->render();
        $this->assertStringContainsString('Over Time', $renderedInvoice);
        $this->assertMatchesRegularExpression('/Over Time<\/td>\s*<td[^>]*>2000<\/td>\s*<td[^>]*>2000<\/td>/', $renderedInvoice);
        $this->assertMatchesRegularExpression('/Total Earnings: INR\.<\/td>\s*<td[^>]*>151865<\/td>\s*<td[^>]*>151865<\/td>/', $renderedInvoice);
        $this->assertStringContainsString('LTA', $renderedInvoice);
        $this->assertStringContainsString('Arrears', $renderedInvoice);
        $this->assertStringContainsString('Labour Welfare Fund', $renderedInvoice);
        $this->assertStringContainsString('Other Deduction', $renderedInvoice);
        $this->assertStringContainsString('Others ( PF ER + EE )', $renderedInvoice);
        $this->assertStringContainsString('3600', $renderedInvoice);
        $this->assertStringContainsString('146265', $renderedInvoice);
    }

    public function test_others_pf_er_ee_defaults_from_employee_profile_and_supports_zero(): void
    {
        $service = new PayslipService();
        $emp = new Employee([
            'id' => 51,
            'employee_name' => 'PF ER EE Staff',
            'employee_no' => 'SZ 051',
            'salary_slip' => 'PF',
            'monthly_gross' => 40000.00,
            'basic_salary' => 20000.00,
            'hra' => 8000.00,
            'special_allowance' => 12000.00,
            'others_pf_er_ee' => 1800.00,
        ]);
        $emp->setRelation('mode', new Mode(['mode' => 'Full Time']));
        $emp->setRelation('client', null);

        $dataDefault = $service->getPayslipData($emp, 11, 2026);
        $this->assertSame(1800.0, (float) $dataDefault['deductions']['others_pf_er_ee']['actual']);
        $this->assertSame(3800.0, (float) $dataDefault['total_deductions_actual']); // 1800 PF + 200 PT + 1800 Others
        $this->assertSame(36200.0, (float) $dataDefault['net_pay']);

        $dataZeroOverride = $service->getPayslipData($emp, 11, 2026, ['others_pf_er_ee' => 0]);
        $this->assertSame(0.0, (float) $dataZeroOverride['deductions']['others_pf_er_ee']['actual']);
        $this->assertSame('00', PayslipService::formatAmount($dataZeroOverride['deductions']['others_pf_er_ee']['actual']));
        $this->assertSame(2000.0, (float) $dataZeroOverride['total_deductions_actual']);
        $this->assertSame(38000.0, (float) $dataZeroOverride['net_pay']);
    }

    public function test_employee_form_attendance_views_and_payslip_ui_contain_overtime_controls(): void
    {
        $baseDir = dirname(__DIR__, 2);

        $empForm = file_get_contents($baseDir . '/resources/views/backend/employees/form.blade.php');
        $this->assertStringContainsString('name="overtime_hourly_rate"', $empForm);
        $this->assertStringContainsString('OT Fixed Amount (Per Hour INR)', $empForm);
        $this->assertStringContainsString('name="others_pf_er_ee"', $empForm);
        $this->assertStringContainsString('Others ( PF ER + EE )', $empForm);

        $attIndex = file_get_contents($baseDir . '/resources/views/backend/attendance/index.blade.php');
        $this->assertStringContainsString('ot_hours', $attIndex);
        $this->assertStringContainsString('Monthly OT Entry', $attIndex);

        $attMonthly = file_get_contents($baseDir . '/resources/views/backend/attendance/monthly.blade.php');
        $this->assertStringContainsString('OT Hours / Amount', $attMonthly);
        $this->assertStringContainsString('openMonthlyOtModal', $attMonthly);

        $navWidget = file_get_contents($baseDir . '/resources/views/backend/layouts/attendance-navbar-widget.blade.php');
        $this->assertStringContainsString('adminEditOtHours', $navWidget);
        $this->assertStringContainsString('adminEditOtAmountPreview', $navWidget);

        $payslipIndex = file_get_contents($baseDir . '/resources/views/backend/payslip/index.blade.php');
        $this->assertStringContainsString('id="otHoursInput"', $payslipIndex);
        $this->assertStringContainsString('id="overtimeAmountInput"', $payslipIndex);
        $this->assertStringContainsString('id="othersPfErEeInput"', $payslipIndex);
        $this->assertStringContainsString('id="payslipPreviewOvertimeFull"', $payslipIndex);
        $this->assertStringContainsString('id="payslipPreviewOvertimeActual"', $payslipIndex);
        $this->assertStringContainsString('id="payslipPreviewTotalEarningsFull"', $payslipIndex);
        $this->assertStringContainsString('id="payslipPreviewOthersPfErEeActual"', $payslipIndex);
        $this->assertStringContainsString('id="btnSaveOt"', $payslipIndex);
        $this->assertStringContainsString("route('admin.payslip.save-overtime')", $payslipIndex);
    }

    public function test_attendance_model_and_exports_include_ot_hours(): void
    {
        $att = new Attendance([
            'attendance_date' => '2026-11-10',
            'status' => 'present',
            'check_in' => '09:00:00',
            'check_out' => '18:00:00',
            'total_work_seconds' => 28800,
            'ot_hours' => 2.50,
        ]);
        $this->assertSame('2.5', $att->formatted_ot_hours);

        $emp = new Employee([
            'employee_no' => 'SZ 014',
            'employee_name' => 'Ankit',
            'overtime_hourly_rate' => 400.00,
        ]);
        $user = new User(['id' => 14, 'name' => 'Ankit', 'email' => 'ankit@example.com']);
        $user->setRelation('employee', $emp);
        $att->attendance_date = CarbonImmutable::parse('2026-11-10');
        $user->setRelation('attendances', collect([$att]));

        $monthlyExport = new AttendanceMonthlyExport(collect([$user]), [10], 11, 2026);
        $headings = $monthlyExport->headings();
        $this->assertContains('Total OT Hours', $headings);
        $this->assertContains('OT Amount (INR)', $headings);
        $mapped = $monthlyExport->map($user);
        $this->assertContains('2.5', $mapped);
        $this->assertContains('1000.00', $mapped);

        $reportExport = new AttendanceReportExport(collect([$att]));
        $this->assertContains('OT Hours', $reportExport->headings());
        $this->assertContains('2.5', $reportExport->map($att));
    }

    public function test_payslip_save_overtime_blocks_non_admin_employee(): void
    {
        $controller = new PayslipController(new PayslipService());
        $empRole = new Role(['access_level' => 'employee']);
        $regularUser = new User([
            'id' => 99,
            'name' => 'Regular Staff',
            'email' => 'staff@example.com',
            'is_active' => 1,
        ]);
        $regularUser->setRelation('role', $empRole);

        Auth::shouldReceive('user')->andReturn($regularUser);

        $this->expectException(HttpException::class);
        $request = Request::create('/admin/payslip/overtime', 'POST', [
            'employee_id' => 1,
            'month' => 11,
            'year' => 2026,
            'ot_hours' => 5,
        ]);
        $controller->saveOvertime($request);
    }

    public function test_all_modified_blade_views_compile_without_syntax_errors(): void
    {
        $views = [
            'resources/views/backend/employees/form.blade.php',
            'resources/views/backend/attendance/_monthly_ot_modal.blade.php',
            'resources/views/backend/attendance/index.blade.php',
            'resources/views/backend/attendance/monthly.blade.php',
            'resources/views/backend/attendance/report.blade.php',
            'resources/views/backend/attendance/pdf.blade.php',
            'resources/views/backend/layouts/attendance-navbar-widget.blade.php',
            'resources/views/backend/payslip/index.blade.php',
            'resources/views/backend/payslip/pdf.blade.php',
            'resources/views/backend/contract-reports/invoice.blade.php',
        ];

        $baseDir = dirname(__DIR__, 2);
        foreach ($views as $relPath) {
            $compiled = Blade::compileString(file_get_contents($baseDir . '/' . $relPath));
            $this->assertNotEmpty($compiled, "Failed compiling {$relPath}");

            $tmp = tempnam(sys_get_temp_dir(), 'blade_lint_');
            file_put_contents($tmp, $compiled);
            $out = [];
            $exitCode = 0;
            exec('php -l ' . escapeshellarg($tmp) . ' 2>&1', $out, $exitCode);
            @unlink($tmp);
            $this->assertSame(0, $exitCode, "PHP syntax error in compiled view {$relPath}: " . implode("\n", $out));
        }
    }
}
