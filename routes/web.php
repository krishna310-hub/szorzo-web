<?php

use App\Http\Controllers\backend\AdminController;
use App\Http\Controllers\backend\BillingController;
use App\Http\Controllers\backend\CandidateController;
use App\Http\Controllers\backend\ClientController;
use App\Http\Controllers\backend\ClientJobRoleController;
use App\Http\Controllers\backend\ClientRequirementController;
use App\Http\Controllers\backend\DivisionController;
use App\Http\Controllers\backend\LoginController;
use App\Http\Controllers\backend\InterviewLevelController;
use App\Http\Controllers\backend\InterviewScheduleController;
use App\Http\Controllers\backend\LocationController;
use App\Http\Controllers\backend\RoleController;
use App\Http\Controllers\backend\SettingsController;
use App\Http\Controllers\backend\UserController;
use App\Http\Controllers\backend\ContactController;
use App\Http\Controllers\backend\ContractReportController;
use App\Http\Controllers\backend\EmployeeController;
use App\Http\Controllers\backend\InterviewModeController;
use App\Http\Controllers\backend\JobRoleController;
use App\Http\Controllers\backend\ModeController;
use App\Http\Controllers\backend\PageController;
use App\Http\Controllers\backend\ProfileSourcedController;
use App\Http\Controllers\backend\RecruiterController;
use App\Http\Controllers\backend\ReportController;
use App\Http\Controllers\backend\RevenueController;
use App\Http\Controllers\backend\SitemapRobotsController;
use App\Http\Controllers\backend\TargetController;
use App\Http\Controllers\backend\AttendanceController;
use App\Http\Controllers\backend\AttendanceTimerController;
use App\Http\Controllers\backend\LeaveController;
use App\Http\Controllers\backend\HolidayController;
use App\Http\Controllers\backend\PettyCashController;
use App\Http\Controllers\backend\NotificationController;
use App\Http\Controllers\backend\PayslipController;
use App\Http\Controllers\frontend\HomeController;
use Illuminate\Support\Facades\Route;

Route::group(['controller' => HomeController::class], function () {
    Route::get('/', 'index')->name('index');
    // pages
    Route::get('/about-us','aboutUs')->name('about.us');
    Route::get('/site-map', 'siteMap')->name('site.map');
    Route::get('/contact','contact')->name('contact');
    Route::post('/contact/store','contactStore')->name('contact.store');
    Route::get('/careers','careers')->name('careers');
    Route::get('/careers/list','careersList')->name('careers.list');
    Route::get('/szorzo-ai','szorzoAi')->name('szorzo.ai');
    Route::get('/products','products')->name('products');
    Route::get('/tech-services','techServices')->name('tech.services');

    //Enterprise Transformation
    //Enterprice
    Route::get('/enterprice/formation','enterpriceFormation')->name('enterprice.formation');
    Route::get('/enterprise-digitalization','enterpriseDigitalization')->name('enterprise.digitalization');
    Route::get('/marketing/service','marketingService')->name('marketing.service');
    Route::get('/organization-and-capacity-assessment','organizationCapacityAssessment')->name('org.capacity.ass');
    Route::get('/operations/infrastructure-offerings','operationsInfrastructureOfferings')->name('opt.infra.off');
    Route::get('/enterprise-learning-solution','enterpriseLearningSolution')->name('enterprise.learning.solution');
    //Merger & Acquisition Advisory
    Route::get('/strategic/advisory','strategicAdvisory')->name('strategic.advisory');
    Route::get('/target-identification-evaluation','targetIdentificationEvaluation')->name('target.identification.evaluation');
    Route::get('/due-diligence','dueDiligence')->name('due.diligence');
    Route::get('/valuation-and-deal-structuring','valuationDealStructuring')->name('valuation.deal.structuring');
    Route::get('/negotiation-and-deal-execution','negotiationDealExecution')->name('negotiation.deal.execution');
    Route::get('/post-merger-integration','postMergerIntegration')->name('post.merger.integration');
    // IT Infrastructure Services
    Route::get('/it/data-center-design','dataCenterDesign')->name('data.center.design');
    Route::get('/it/data-center-managed-service','dataCenterManagedService')->name('data.center.managed.service');
    Route::get('/it/it-infrastructure','itInfrastructure')->name('it.infrastructure');
    Route::get('/it/cyber-security','cyberSecurity')->name('cyber.security');
    Route::get('/it/certificate-compliance','certificateCompliance')->name('certificate.compliance');
    Route::get('/it/hardware-software','hardwareSoftware')->name('hardware.software');
    // Contact Forms
    Route::get('/contact/szorzo-ai-form','szorzoAiForm')->name('contact.szorzo.ai.form');
    Route::get('/contact/enterprise-transformation-form','enterpriseTransformationForm')->name('contact.enterprise.transformation.form');
    Route::get('/contact/enterprise-digitalization-form','enterpriseDigitalizationForm')->name('contact.enterprise.digitalization.form');
    Route::get('/contact/enterprise-learning-solution-form','enterpriseLearningSolutionForm')->name('contact.enterprise.learning.solution.form');
    Route::get('/contact/organization-capacity-form','organizationCapacityForm')->name('contact.organization.capacity.form');
    Route::get('/contact/operation-hr-offering-form','operationHrOfferingForm')->name('contact.operation.hr.offering.form');
    Route::get('/contact/it-services-form','itServicesForm')->name('contact.it.services.form');
    Route::get('/contact/merger-services-form','mergerServicesForm')->name('contact.merger.services.form');
    // Telecom Services
    Route::get('/telecom-services','telecomServices')->name('telecom.services');
    // Feedback Form
    Route::get('/feedback-form','feedbackForm')->name('feedback.form');

    // Clean 301 Redirects for szor-new-ui HTML filenames & alternate slugs (preserve SEO canonicals)
    Route::redirect('/index.html', '/', 301);
    Route::redirect('/about-us.html', '/about-us', 301);
    Route::redirect('/contact-us', '/contact', 301);
    Route::redirect('/contact-us.html', '/contact', 301);
    Route::redirect('/szorzo-ai.html', '/szorzo-ai', 301);
    Route::redirect('/products.html', '/products', 301);
    Route::redirect('/telecom-services.html', '/telecom-services', 301);
    Route::redirect('/gcc-services', '/enterprice/formation', 301);
    Route::redirect('/gcc-services.html', '/enterprice/formation', 301);
    Route::redirect('/enterprise-digitalization.html', '/enterprise-digitalization', 301);
    Route::redirect('/maas', '/marketing/service', 301);
    Route::redirect('/maas.html', '/marketing/service', 301);
    Route::redirect('/organization-capacity-assessment', '/organization-and-capacity-assessment', 301);
    Route::redirect('/organization-capacity-assessment.html', '/organization-and-capacity-assessment', 301);
    Route::redirect('/enterprise-learning-solutions', '/enterprise-learning-solution', 301);
    Route::redirect('/enterprise-learning-solutions.html', '/enterprise-learning-solution', 301);
    Route::redirect('/operation-infrastructure-offerings', '/operations/infrastructure-offerings', 301);
    Route::redirect('/operation-infrastructure-offerings.html', '/operations/infrastructure-offerings', 301);
    Route::redirect('/merger-and-acquisition-services', '/strategic/advisory', 301);
    Route::redirect('/merger-and-acquisition-services.html', '/strategic/advisory', 301);
    Route::redirect('/data-center-design-built-maintain', '/it/data-center-design', 301);
    Route::redirect('/data-center-design-built-maintain.html', '/it/data-center-design', 301);
    Route::redirect('/it-infrastructure-services', '/it/it-infrastructure', 301);
    Route::redirect('/it-infrastructure-services.html', '/it/it-infrastructure', 301);
    Route::redirect('/data-center-managed-services', '/it/data-center-managed-service', 301);
    Route::redirect('/data-center-managed-services.html', '/it/data-center-managed-service', 301);
    Route::redirect('/cyber-security-services', '/it/cyber-security', 301);
    Route::redirect('/cyber-security-services.html', '/it/cyber-security', 301);
    Route::redirect('/certification-and-compliance', '/it/certificate-compliance', 301);
    Route::redirect('/certification-and-compliance.html', '/it/certificate-compliance', 301);
    Route::redirect('/hardware-software-integration', '/it/hardware-software', 301);
    Route::redirect('/hardware-software-integration.html', '/it/hardware-software', 301);
});

Route::group(['controller' => LoginController::class], function () {
    Route::get('/mgmt/login', 'index')->name('login');
    Route::get('/rinos/login', 'index')->name('login');
    // Management Portal (Management / Super Admin / Subadmin)
    Route::get('/mgmt/login', 'indexMgmt')->name('login.mgmt');
    Route::post('/mgmt/login', 'login')->name('login.mgmt.check');

    // Recruiters Portal (Rinos)
    Route::get('/rinos/login', 'indexRinos')->name('login.rinos');
    Route::post('/rinos/login', 'login')->name('login.rinos.check');

    // Sales Portal
    Route::get('/sales/login', 'indexSales')->name('login.sales');
    Route::post('/sales/login', 'login')->name('login.sales.check');

    // Investor Portal
    Route::get('/investor/login', 'indexInvestor')->name('login.investor');
    Route::post('/investor/login', 'login')->name('login.investor.check');
    Route::get('/invester/login', fn () => redirect()->route('login.investor'));
    Route::post('/invester/login', 'login');

    // Compatibility and Fallback Routes
    Route::get('/login', fn () => redirect()->route('login.mgmt'))->name('login');
    Route::post('/check-login', 'login')->name('login.check');
    Route::post('/logout', 'logout')->name('logout');
});

Route::controller(EmployeeController::class)->prefix('employee-onboarding')->name('employee-onboarding.')->group(function () {
    Route::get('/{token}', 'publicForm')->name('form');
    Route::post('/{token}', 'publicStore')->middleware('throttle:10,1')->name('store');
});

Route::middleware(['admin','maintenance'])->name('admin.')->prefix('admin')->group(function () {
    // Daily Attendance Timer (for all authenticated roles) & Admin Employee Attendance
    Route::prefix('attendance-timer')->name('attendance.timer.')->controller(AttendanceTimerController::class)->group(function () {
        Route::get('/status', 'status')->name('status');
        Route::post('/start', 'start')->name('start');
        Route::post('/pause', 'pause')->name('pause');
        Route::post('/resume', 'resume')->name('resume');
        Route::post('/stop', 'stop')->name('stop');

        // Admin employee-based attendance updates using Employee ID
        Route::get('/admin/employees', 'adminEmployees')->name('admin.employees');
        Route::get('/admin/employee/{employeeIdentifier}', 'adminEmployeeStatus')->name('admin.employee.status');
        Route::post('/admin/employee/{employeeIdentifier}/action', 'adminEmployeeAction')->name('admin.employee.action');
    });

    Route::prefix('attendance')->name('attendance.')->controller(AttendanceController::class)->group(function () {
        Route::get('/dashboard', 'dashboard')->name('dashboard');
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::put('/{attendance}', 'update')->name('update');
        Route::get('/monthly/view', 'monthly')->name('monthly');
        Route::get('/monthly/export/{format?}', 'monthlyExport')->name('monthly.export');
        Route::post('/monthly-overtime', 'saveMonthlyOvertime')->name('monthly-overtime');
        Route::get('/reports/view', 'report')->name('report');
        Route::get('/reports/export/{format}', 'export')->name('export');
    });
    Route::prefix('leaves')->name('leaves.')->controller(LeaveController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::put('/{leave}/review', 'review')->name('review');
        Route::delete('/{leave}/cancel', 'cancel')->name('cancel');
        Route::get('/{leave}/attachment', 'attachment')->name('attachment');
    });

    // Holidays Module (Admin Only)
    Route::prefix('holidays')->name('holidays.')->controller(HolidayController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::put('/{holiday}', 'update')->name('update');
        Route::delete('/{holiday}', 'destroy')->name('destroy');
        Route::get('/list-json', 'listJson')->name('list-json');
    });
    // Maintenance Mode
    Route::get('/lock-screen', [AdminController::class, 'lock'])->name('lock.screen');
    Route::post('/lock-screen', [AdminController::class, 'unlock'])->name('lock.screen.unlock');

    Route::group(['controller' => AdminController::class], function () {
        Route::get('/dashboard','index')->name('dashboard');
        Route::get('/dashboard/year-charts', 'yearCharts')->name('dashboard.year-charts');
        Route::get('/dashboard/monthly-targets', 'monthlyTargets')->name('dashboard.monthly-targets');
        Route::get('/profile', 'profile')->name('profile');
        Route::post('/upload-profile-image', 'uploadProfile')->name('upload.profile');
        Route::post('/profile/change-password', 'changePassword')->middleware('throttle:6,1')->name('profile.change-password');
    });

    // Payslips
    Route::prefix('payslip')->name('payslip.')->controller(PayslipController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/overtime', 'saveOvertime')->name('save-overtime');
        Route::get('/download', 'download')->name('download');
        Route::get('/preview', 'preview')->name('preview');
    });

    // Notifications
    Route::prefix('notifications')->name('notifications.')->controller(NotificationController::class)->group(function () {
        Route::get('/unread', 'getUnread')->name('unread');
        Route::post('/{id}/mark-read', 'markAsRead')->name('mark-read');
        Route::post('/mark-all-read', 'markAllAsRead')->name('mark-all-read');
    });

    // Roles
    Route::prefix('roles')->group(function () {
        Route::resource('role', RoleController::class)->except(['show']);
    });

    // Settings
    Route::prefix('settings')->controller(SettingsController::class)->group(function () {
        Route::get('/index', 'index')->name('settings.index');
        Route::post('/store/{type}', 'store')->name('settings.store');
    });

    // Users
    Route::prefix('users')->group(function () {
        Route::resource('user', UserController::class);
    });

    Route::prefix('pages')->name('pages.')->controller(PageController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/datatable', 'datatable')->name('datatable');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::delete('/delete-all','deleteAll')->name('deleteAll');
        Route::post('/bulk-upload', 'bulkUpload')->name('bulk.upload');
        Route::get('/{id}/edit', 'edit')->name('edit');
        Route::put('/{id}/update', 'update')->name('update');
        Route::delete('/{id}', 'destroy')->name('delete');
    });

    Route::prefix('masters')->group(function () {
        Route::prefix('clients')->name('clients.')->controller(ClientController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/export', 'export')->name('export');
            Route::get('/import-template', 'importTemplate')->name('import-template');
            Route::post('/import', 'import')->name('import');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}/update', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('delete');
        });

        Route::prefix('interview-levels')->name('interview-levels.')->controller(InterviewLevelController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}/update', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('delete');
        });

        Route::prefix('locations')->name('locations.')->controller(LocationController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}/update', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('delete');
        });

        Route::prefix('divisions')->name('divisions.')->controller(DivisionController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}/update', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('delete');
        });

        Route::prefix('recruiters')->name('recruiters.')->controller(RecruiterController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}/update', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('delete');
        });

        Route::prefix('job-roles')->name('job-roles.')->controller(JobRoleController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}/update', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('delete');
        });

        Route::prefix('modes')->name('modes.')->controller(ModeController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}/update', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('delete');
        });

        Route::prefix('client-job-roles')->name('client-job-roles.')->controller(ClientJobRoleController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/export', 'export')->name('export');
            Route::get('/import-template', 'importTemplate')->name('import-template');
            Route::post('/import', 'import')->name('import');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}/update', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('delete');
        });

        Route::prefix('billings')->name('billings.')->controller(BillingController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
            Route::get('/{id}/invoice', 'downloadInvoice')->name('invoice');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}/update', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('delete');
        });

        Route::prefix('interview-modes')->name('interview-modes.')->controller(InterviewModeController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}/update', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('delete');
        });

        Route::prefix('employees')->name('employees.')->controller(EmployeeController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/export', 'export')->name('export');
            Route::post('/generate-link', 'generateLink')->name('generate-link');
            Route::post('/{id}/activate', 'activate')->name('activate');
            Route::get('/{id}/checklist', 'checklist')->name('checklist');
            Route::post('/{id}/verify-checklist', 'verifyChecklist')->name('verify-checklist');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}/update', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('delete');
        });

        Route::resource('targets', TargetController::class)->except('show');
    });

    Route::prefix('client-requirements')->name('client-requirements.')->controller(ClientRequirementController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/export', 'export')->name('export');
        Route::get('/import-template', 'importTemplate')->name('import-template');
        Route::post('/import', 'import')->name('import');
        Route::get('/clients-report-data', 'clientsReportData')->name('clients-report-data');
        Route::get('/client-report/{id}', 'clientReport')->name('client-report');
        Route::get('/client-report-data/{id}', 'clientReportData')->name('client-report-data');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('/{id}/job-description', 'jobDescription')->name('job-description');
        Route::get('/{id}/edit', 'edit')->name('edit');
        Route::put('/{id}/update', 'update')->name('update');
        Route::delete('/{id}', 'destroy')->name('delete');
    });

    Route::prefix('profile-sourced')->name('profile-sourced.')->controller(ProfileSourcedController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/export', 'export')->name('export');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::post('/parse-cv', 'parseCv')->name('parse-cv');
        Route::get('/{profileSourced}/edit', 'edit')->name('edit');
        Route::put('/{profileSourced}', 'update')->name('update');
        Route::post('/{profileSourced}/move-to-candidate', 'moveToCandidate')->name('move');
        Route::delete('/{profileSourced}', 'destroy')->name('delete');
    });

    Route::prefix('candidates')->name('candidates.')->controller(CandidateController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/export', 'export')->name('export');
        Route::get('/import-template', 'importTemplate')->name('import-template');
        Route::post('/import', 'import')->name('import');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('/{id}/edit', 'edit')->name('edit');
        Route::put('/{id}/update', 'update')->name('update');
        Route::delete('/{id}', 'destroy')->name('delete');
    });

    Route::prefix('reports')->name('reports.')->controller(ReportController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/export', 'export')->name('export');
        Route::get('/pdf', 'pdf')->name('pdf');
    });

    Route::prefix('contract-reports')->name('contract-reports.')->controller(ContractReportController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/refresh', 'refresh')->name('refresh');
        Route::put('/{contractReport}', 'update')->name('update');
        Route::get('/pdf', 'pdf')->name('pdf');
        Route::get('/{contractReport}/invoice', 'invoice')->name('invoice');
    });

    Route::prefix('revenues')->name('revenues.')->controller(RevenueController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{revenue}', 'show')->name('show');
        Route::get('/{revenue}/edit', 'edit')->name('edit');
        Route::put('/{revenue}', 'update')->name('update');
        Route::get('/{revenue}/download', 'download')->name('download');
    });

    Route::prefix('petty-cash')->name('petty-cash.')->controller(PettyCashController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::get('/summary', 'summary')->name('summary');
        Route::get('/export', 'export')->name('export');
        Route::get('/receipt/{id}', 'receipt')->name('receipt');
        Route::get('/{pettyCash}', 'show')->name('show');
        Route::put('/{pettyCash}', 'update')->name('update');
        Route::delete('/{pettyCash}', 'destroy')->name('destroy');
    });

    Route::prefix('interview-schedules')->name('interview-schedules.')->controller(InterviewScheduleController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/export', 'export')->name('export');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('/candidate/{candidateId}', 'show')->name('show');
        Route::get('/{id}/edit', 'edit')->name('edit');
        Route::put('/{id}/update', 'update')->name('update');
        Route::delete('/{id}', 'destroy')->name('delete');
    });

    Route::prefix('sitemap')->name('sitemap.')->controller(SitemapRobotsController::class)->group(function () {
        Route::get('/sitemap-robots', 'index')->name('sitemap-robots.index');
        Route::post('/robots-upload',  'upload')->name('robots.upload');
        Route::get('/sitemap-download', 'downloadSitemap')->name('sitemap.download');
        Route::get('/robots-download', 'downloadRobots')->name('robots.download');
    });

    Route::get('/enquiries',[ContactController::class,'index'])->name('enquiry.index');
    Route::delete('/enquiry/delete/{id}',[ContactController::class,'delete'])->name('enquiry.delete');
    Route::post('/enquiry/status',[ContactController::class,'changeStatus'])->name('enquiry.status');

    // Sales Dashboard
    Route::get('/sales-follow-ups', [\App\Http\Controllers\backend\LeadActivityController::class, 'followUps'])->name('sales-follow-ups.index');
    Route::post('/sales-follow-ups/{activity}/update', [\App\Http\Controllers\backend\LeadActivityController::class, 'updateFollowUp'])->name('sales-follow-ups.update');
    Route::get('/lead-activity/{activity}/attachment', [\App\Http\Controllers\backend\LeadActivityController::class, 'downloadAttachment'])->name('lead-activities.attachment');
    Route::get('/sales-dashboard', [\App\Http\Controllers\backend\SalesDashboardController::class, 'index'])->name('sales-dashboard.index');

    // Master Management
    Route::prefix('master-management')->group(function () {
        Route::prefix('client-profiles')->name('client-profiles.')->controller(\App\Http\Controllers\backend\ClientProfileController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}/update', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('delete');
            Route::post('/{id}/convert', 'convertToClient')->name('convert');
            Route::get('/export', 'export')->name('export');
            Route::get('/import-template', 'importTemplate')->name('import-template');
            Route::post('/import', 'import')->name('import');
        });

        Route::prefix('lead-generations')->name('lead-generations.')->controller(\App\Http\Controllers\backend\LeadGenerationController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
            Route::post('/{id}/activities', [\App\Http\Controllers\backend\LeadActivityController::class, 'store'])->name('activities.store');
            Route::post('/{id}/convert-to-profile', 'convertToClientProfile')->name('convert');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}/update', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('delete');
            Route::get('/export', 'export')->name('export');
            Route::get('/import-template', 'importTemplate')->name('import-template');
            Route::post('/import', 'import')->name('import');
        });

        Route::prefix('business-intelligences')->name('business-intelligences.')->controller(\App\Http\Controllers\backend\BusinessIntelligenceController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}/update', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('delete');
            Route::get('/export', 'export')->name('export');
            Route::get('/import-template', 'importTemplate')->name('import-template');
            Route::post('/import', 'import')->name('import');
        });

        Route::prefix('services-offered')->name('services-offered.')->controller(\App\Http\Controllers\backend\ServiceOfferedController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}/update', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('delete');
            Route::get('/export', 'export')->name('export');
            Route::get('/import-template', 'importTemplate')->name('import-template');
            Route::post('/import', 'import')->name('import');
        });
    });

    // Investers Module & Dashboard
    Route::prefix('investers')->group(function () {
        // Investor Dedicated Dashboard
        Route::get('/dashboard', [\App\Http\Controllers\backend\InvesterDashboardController::class, 'index'])->name('investers.dashboard');

        // Master 1: Investers
        Route::name('investers.')->controller(\App\Http\Controllers\backend\InvesterController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
            Route::get('/export', 'export')->name('export');
            Route::get('/{id}', 'show')->name('show.direct');
            Route::get('/{id}/show', 'show')->name('show');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}/update', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('delete');
        });

        // Invest Modules: Employment Details & Profit Sharing Deployments
        Route::prefix('deployments')->name('invester-deployments.')->controller(\App\Http\Controllers\backend\InvesterDeploymentController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
            Route::get('/client-employees', 'getClientEmployees')->name('client-employees');
            Route::get('/export', 'export')->name('export');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}/update', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('delete');
        });

        // Master 2: Team & Management Scope
        Route::prefix('team-managements')->name('invester-team-managements.')->controller(\App\Http\Controllers\backend\InvesterTeamManagementController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
            Route::get('/export', 'export')->name('export');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}/update', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('delete');
        });

        // Master 3: Financial & Investment Details
        Route::prefix('financial-details')->name('invester-financial-details.')->controller(\App\Http\Controllers\backend\InvesterFinancialDetailController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
            Route::get('/export', 'export')->name('export');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}/update', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('delete');
        });

        // Master 4: Legal, Compliance & Governance
        Route::prefix('legal-compliances')->name('invester-legal-compliances.')->controller(\App\Http\Controllers\backend\InvesterLegalComplianceController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
            Route::get('/export', 'export')->name('export');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}/update', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('delete');
        });
    });
});

// AJAX Routes
Route::get('/ajax/states', [\App\Http\Controllers\AjaxController::class, 'getStates'])->name('ajax.states');
Route::get('/ajax/cities', [\App\Http\Controllers\AjaxController::class, 'getCities'])->name('ajax.cities');

// SEO: Sitemap and Robots
Route::get('/sitemap.xml', function () {
    $path = public_path('sitemap.xml');
    if (!file_exists($path)) {
        $path = base_path('sitemap.xml');
    }
    if (file_exists($path)) {
        return response(file_get_contents($path), 200, [
            'Content-Type' => 'application/xml',
        ]);
    }
    abort(404);
});

Route::get('/robots.txt', function () {
    $path = public_path('robots.txt');
    if (!file_exists($path)) {
        $path = base_path('robots.txt');
    }
    if (file_exists($path)) {
        return response(file_get_contents($path), 200, [
            'Content-Type' => 'text/plain',
        ]);
    }
    abort(404);
});

// Landing Pages
Route::get('{slug}', [HomeController::class, 'landing'])->name('landing');
