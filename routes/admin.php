<?php

use App\Http\Controllers\Admin\ActivityFeedController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\AttorneyController;
use App\Http\Controllers\Admin\ComplianceController;
use App\Http\Controllers\Admin\DocumentRepositoryController;
use App\Http\Controllers\Admin\EmailCampaignController;
use App\Http\Controllers\Admin\FollowUpController;
use App\Http\Controllers\Admin\InternalMessageController;
use App\Http\Controllers\Admin\PerformanceReviewController;
use App\Http\Controllers\Admin\ReferralController;
use App\Http\Controllers\Admin\WorkflowController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\BlogCategoryController;
use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\BranchController;
use App\Http\Controllers\Admin\ConflictCheckController;
use App\Http\Controllers\Admin\ExpenseController;
use App\Http\Controllers\Admin\KnowledgeArticleController;
use App\Http\Controllers\Admin\LeaveRequestController;
use App\Http\Controllers\Admin\CareerController;
use App\Http\Controllers\Admin\CaseStudyController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\ConsultationController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\LeadController;
use App\Http\Controllers\Admin\MatterController;
use App\Http\Controllers\Admin\OfficeLocationController;
use App\Http\Controllers\Admin\PracticeAreaController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ResourceController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\TaskController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')
    ->middleware(['auth', 'role:super-admin,admin,lawyer,staff'])
    ->group(function () {

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // ---- Website content management ----
        Route::resource('practice-areas', PracticeAreaController::class)->except('show');
        Route::resource('attorneys', AttorneyController::class)->except('show');
        Route::resource('case-studies', CaseStudyController::class)->except('show');
        Route::resource('testimonials', TestimonialController::class)->except('show');
        Route::resource('faqs', FaqController::class)->except('show');
        Route::resource('blog/categories', BlogCategoryController::class)
            ->except('show')
            ->parameters(['categories' => 'category'])
            ->names('blog.categories');
        Route::resource('blog', BlogPostController::class)->except('show');
        Route::resource('careers', CareerController::class)->except('show');
        Route::resource('locations', OfficeLocationController::class)->except('show');
        Route::resource('resources', ResourceController::class)->except('show');

        // ---- Site settings ----
        Route::get('settings', [SettingsController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SettingsController::class, 'update'])->name('settings.update');

        // ---- CRM / marketing ----
        Route::get('enquiries', [EnquiryController::class, 'index'])->name('enquiries.index');
        Route::get('enquiries/{enquiry}', [EnquiryController::class, 'show'])->name('enquiries.show');
        Route::put('enquiries/{enquiry}', [EnquiryController::class, 'update'])->name('enquiries.update');
        Route::delete('enquiries/{enquiry}', [EnquiryController::class, 'destroy'])->name('enquiries.destroy');

        Route::get('consultations', [ConsultationController::class, 'index'])->name('consultations.index');
        Route::put('consultations/{consultation}', [ConsultationController::class, 'update'])->name('consultations.update');
        Route::delete('consultations/{consultation}', [ConsultationController::class, 'destroy'])->name('consultations.destroy');

        Route::resource('leads', LeadController::class)->except('show');

        Route::get('newsletter', [\App\Http\Controllers\Admin\NewsletterController::class, 'index'])->name('newsletter.index');
        Route::get('newsletter/export', [\App\Http\Controllers\Admin\NewsletterController::class, 'export'])->name('newsletter.export');
        Route::delete('newsletter/{subscriber}', [\App\Http\Controllers\Admin\NewsletterController::class, 'destroy'])->name('newsletter.destroy');

        // ---- Customization (page builder) ----
        Route::get('customization', [\App\Http\Controllers\Admin\CustomizationController::class, 'index'])->name('customization.index');
        Route::get('customization/{page}', [\App\Http\Controllers\Admin\CustomizationController::class, 'edit'])->name('customization.edit');
        Route::put('customization/section/{section}', [\App\Http\Controllers\Admin\CustomizationController::class, 'updateSection'])->name('customization.section.update');
        Route::post('customization/section/{section}/toggle', [\App\Http\Controllers\Admin\CustomizationController::class, 'toggle'])->name('customization.section.toggle');

        Route::resource('referrals', ReferralController::class)->except('show');

        Route::get('follow-ups', [FollowUpController::class, 'index'])->name('follow-ups.index');
        Route::put('follow-ups/{lead}', [FollowUpController::class, 'complete'])->name('follow-ups.complete');

        // ---- Email campaigns ----
        Route::get('campaigns', [EmailCampaignController::class, 'index'])->name('campaigns.index');
        Route::get('campaigns/create', [EmailCampaignController::class, 'create'])->name('campaigns.create');
        Route::post('campaigns', [EmailCampaignController::class, 'store'])->name('campaigns.store');
        Route::get('campaigns/{campaign}/edit', [EmailCampaignController::class, 'edit'])->name('campaigns.edit');
        Route::put('campaigns/{campaign}', [EmailCampaignController::class, 'update'])->name('campaigns.update');
        Route::post('campaigns/{campaign}/send', [EmailCampaignController::class, 'send'])->name('campaigns.send');
        Route::delete('campaigns/{campaign}', [EmailCampaignController::class, 'destroy'])->name('campaigns.destroy');

        // ---- Internal messaging & activity feed ----
        Route::get('messages', [InternalMessageController::class, 'index'])->name('messages.index');
        Route::post('messages', [InternalMessageController::class, 'store'])->name('messages.store');
        Route::get('activity', [ActivityFeedController::class, 'index'])->name('activity.index');

        // ---- Document repository ----
        Route::get('documents', [DocumentRepositoryController::class, 'index'])->name('documents.index');
        Route::post('documents', [DocumentRepositoryController::class, 'store'])->name('documents.store');
        Route::get('documents/{document}/download', [DocumentRepositoryController::class, 'download'])->name('documents.download');
        Route::get('documents/{document}/history', [DocumentRepositoryController::class, 'history'])->name('documents.history');
        Route::post('documents/{document}/version', [DocumentRepositoryController::class, 'uploadVersion'])->name('documents.version');
        Route::get('document-versions/{version}/download', [DocumentRepositoryController::class, 'downloadVersion'])->name('documents.version.download');
        Route::delete('documents/{document}', [DocumentRepositoryController::class, 'destroy'])->name('documents.destroy');

        // ---- Compliance ----
        Route::resource('compliance', ComplianceController::class)->except('show')->parameters(['compliance' => 'compliance']);

        // ---- Case management ----
        Route::resource('clients', ClientController::class);
        Route::resource('matters', MatterController::class);
        Route::post('matters/{matter}/notes', [MatterController::class, 'addNote'])->name('matters.notes.store');

        // ---- Team / tasks ----
        Route::get('tasks', [TaskController::class, 'index'])->name('tasks.index');
        Route::post('tasks', [TaskController::class, 'store'])->name('tasks.store');
        Route::put('tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
        Route::delete('tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');

        // ---- Knowledge & Document management ----
        Route::resource('knowledge', KnowledgeArticleController::class)->except('show');

        // ---- HR ----
        Route::get('hr/leave', [LeaveRequestController::class, 'index'])->name('hr.leave.index');
        Route::post('hr/leave', [LeaveRequestController::class, 'store'])->name('hr.leave.store');
        Route::put('hr/leave/{leave}', [LeaveRequestController::class, 'update'])->name('hr.leave.update');
        Route::delete('hr/leave/{leave}', [LeaveRequestController::class, 'destroy'])->name('hr.leave.destroy');
        Route::get('hr/attendance', [AttendanceController::class, 'index'])->name('hr.attendance.index');
        Route::post('hr/attendance', [AttendanceController::class, 'store'])->name('hr.attendance.store');
        Route::resource('performance-reviews', PerformanceReviewController::class)->except('show');

        // ---- Finance ----
        Route::resource('expenses', ExpenseController::class)->except('show');
        Route::get('invoices', [InvoiceController::class, 'index'])->name('invoices.index');
        Route::get('invoices/create', [InvoiceController::class, 'create'])->name('invoices.create');
        Route::post('invoices', [InvoiceController::class, 'store'])->name('invoices.store');
        Route::get('invoices/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');
        Route::get('invoices/{invoice}/print', [InvoiceController::class, 'print'])->name('invoices.print');
        Route::post('invoices/{invoice}/email', [InvoiceController::class, 'email'])->name('invoices.email');
        Route::post('invoices/{invoice}/payments', [InvoiceController::class, 'recordPayment'])->name('invoices.payments');

        // ---- Reports ----
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/cases/export', [ReportController::class, 'exportCases'])->name('reports.cases.export');
        Route::get('reports/finance/export', [ReportController::class, 'exportFinance'])->name('reports.finance.export');

        // ---- Marketing ----
        Route::resource('announcements', AnnouncementController::class)->except('show');

        // ---- Conflict check ----
        Route::get('conflict-checks', [ConflictCheckController::class, 'index'])->name('conflict-checks.index');
        Route::get('conflict-checks/search', [ConflictCheckController::class, 'search'])->name('conflict-checks.search');

        // ---- Enterprise / admin (restricted) ----
        Route::middleware('role:super-admin,admin')->group(function () {
            Route::resource('users', UserController::class)->except('show');
            Route::resource('branches', BranchController::class)->except('show');
            Route::get('roles', [\App\Http\Controllers\Admin\RoleController::class, 'index'])->name('roles.index');
            Route::get('roles/{role}/edit', [\App\Http\Controllers\Admin\RoleController::class, 'edit'])->name('roles.edit');
            Route::put('roles/{role}', [\App\Http\Controllers\Admin\RoleController::class, 'update'])->name('roles.update');
            Route::resource('workflows', WorkflowController::class)->except('show');
            Route::get('audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
        });
    });
