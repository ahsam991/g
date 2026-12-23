<?php

use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\BackupController;
use App\Http\Controllers\Admin\BranchController;
use App\Http\Controllers\Admin\CatalogueController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DataRequestController;
use App\Http\Controllers\Admin\DestinationController;
use App\Http\Controllers\Admin\DocumentTypeController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\ScholarshipController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UniversityController;
use App\Http\Controllers\Admin\UniversityDetailsController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\Auth\ForcedPasswordChangeController;
use App\Http\Controllers\Auth\TwoFactorChallengeController;
use App\Http\Controllers\Auth\TwoFactorSetupController;
use App\Http\Controllers\AvailabilityController;
use App\Http\Controllers\AvatarController;
use App\Http\Controllers\CandidateAcademicController;
use App\Http\Controllers\CandidateBulkController;
use App\Http\Controllers\CandidateContactController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\CandidateExtrasController;
use App\Http\Controllers\CandidateImportController;
use App\Http\Controllers\CandidateMessageController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\Finance\CommissionController;
use App\Http\Controllers\Finance\ConsultantPayController;
use App\Http\Controllers\Finance\EarningsController;
use App\Http\Controllers\Finance\InvoiceController;
use App\Http\Controllers\Finance\PayrollController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Portal\PortalAppointmentController;
use App\Http\Controllers\Portal\PortalDashboardController;
use App\Http\Controllers\Portal\PortalInvoiceController;
use App\Http\Controllers\Portal\PortalMessageController;
use App\Http\Controllers\Portal\PortalPrivacyController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\PublicStorageController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

// Public marketing site
// Public images when the storage symlink is missing (Hostinger without SSH).
Route::get('storage/{path}', PublicStorageController::class)->where('path', '.*')->name('storage.public');

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/destinations', [PublicController::class, 'destinations'])->name('destinations');
Route::get('/courses', [PublicController::class, 'courses'])->name('courses');
Route::get('/services', [PublicController::class, 'services'])->name('services');
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');
Route::get('/privacy', [PublicController::class, 'privacy'])->name('privacy');
Route::get('/terms', [PublicController::class, 'terms'])->name('terms');
Route::post('/enquiry', [EnquiryController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('enquiry.store');

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified', 'noindex'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    // Notification bell (staff and students)
    Route::get('notifications/{notification}', [NotificationController::class, 'open'])->name('notifications.open');
    Route::post('notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/profile/avatar', [AvatarController::class, 'update'])->name('avatar.update');
    Route::delete('/profile/avatar', [AvatarController::class, 'destroy'])->name('avatar.destroy');
    Route::get('/avatars/{user}', [AvatarController::class, 'show'])->name('avatars.show');
});

// Staff-only CRM. The role check stops a student reaching any staff screen,
// even one whose policy would otherwise let them through for their own record.
Route::middleware(['auth', 'verified', 'noindex', 'role:admin,consultant'])->group(function () {
    // Leads
    Route::resource('leads', LeadController::class)->except(['destroy']);
    Route::post('leads/{lead}/activity', [LeadController::class, 'addActivity'])->name('leads.activity');
    Route::post('leads/{lead}/convert', [LeadController::class, 'convert'])->name('leads.convert');
    Route::post('leads/{lead}/assign', [LeadController::class, 'assign'])->name('leads.assign');

    // Fixed segments first: otherwise /candidates/create matches {candidate}.
    Route::post('candidates/bulk', CandidateBulkController::class)->name('candidates.bulk');

    Route::get('candidates/import', [CandidateImportController::class, 'show'])->name('candidates.import');
    Route::post('candidates/import', [CandidateImportController::class, 'store'])->name('candidates.import.store');
    Route::get('candidates/export', [CandidateImportController::class, 'export'])->name('candidates.export');

    Route::resource('candidates', CandidateController::class)->except(['show', 'destroy']);

    Route::get('candidates/{candidate}', [CandidateController::class, 'show'])->name('candidates.show');
    Route::post('candidates/{candidate}/archive', [CandidateController::class, 'archive'])->name('candidates.archive');
    Route::post('candidates/{candidate}/restore', [CandidateController::class, 'restore'])->name('candidates.restore');

    // Contact log and guardians on a student
    Route::post('candidates/{candidate}/contact-log', [CandidateContactController::class, 'storeLog'])->name('candidates.contact-log.store');
    Route::post('candidates/{candidate}/guardians', [CandidateContactController::class, 'storeGuardian'])->name('candidates.guardians.store');
    Route::delete('candidates/{candidate}/guardians/{guardian}', [CandidateContactController::class, 'destroyGuardian'])->name('candidates.guardians.destroy');

    // Qualifications and English tests on a student
    Route::post('candidates/{candidate}/qualifications', [CandidateAcademicController::class, 'storeQualification'])->name('candidates.qualifications.store');
    Route::delete('candidates/{candidate}/qualifications/{qualification}', [CandidateAcademicController::class, 'destroyQualification'])->name('candidates.qualifications.destroy');
    Route::post('candidates/{candidate}/english-tests', [CandidateAcademicController::class, 'storeEnglishTest'])->name('candidates.english-tests.store');
    Route::delete('candidates/{candidate}/english-tests/{englishTest}', [CandidateAcademicController::class, 'destroyEnglishTest'])->name('candidates.english-tests.destroy');

    // Messages on a student's thread
    Route::post('candidates/{candidate}/messages', [CandidateMessageController::class, 'store'])->name('candidates.messages.store');

    // Appointments and consultant availability
    Route::get('appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('appointments/create', [AppointmentController::class, 'create'])->name('appointments.create');
    Route::post('appointments', [AppointmentController::class, 'store'])->name('appointments.store');
    Route::post('appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');
    Route::post('appointments/{appointment}/complete', [AppointmentController::class, 'complete'])->name('appointments.complete');
    Route::get('availability', [AvailabilityController::class, 'index'])->name('availability.index');
    Route::post('availability', [AvailabilityController::class, 'store'])->name('availability.store');
    Route::delete('availability/{slot}', [AvailabilityController::class, 'destroy'])->name('availability.destroy');

    // Finance: commissions, invoices, payroll, consultant pay, own earnings
    Route::get('finance/commissions', [CommissionController::class, 'index'])->name('finance.commissions.index');
    Route::post('applications/{application}/commission', [CommissionController::class, 'store'])->name('applications.commission.store');
    Route::post('finance/commissions/{commission}/approve', [CommissionController::class, 'approve'])->name('finance.commissions.approve');
    Route::get('finance/invoices', [InvoiceController::class, 'index'])->name('finance.invoices.index');
    Route::get('finance/invoices/create', [InvoiceController::class, 'create'])->name('finance.invoices.create');
    Route::post('finance/invoices', [InvoiceController::class, 'store'])->name('finance.invoices.store');
    Route::get('finance/invoices/{invoice}', [InvoiceController::class, 'show'])->name('finance.invoices.show');
    Route::get('finance/invoices/{invoice}/pdf', [InvoiceController::class, 'pdf'])->name('finance.invoices.pdf');
    Route::post('finance/invoices/{invoice}/payments', [InvoiceController::class, 'recordPayment'])->name('finance.invoices.payments.store');
    Route::post('finance/invoices/{invoice}/void', [InvoiceController::class, 'void'])->name('finance.invoices.void');
    Route::get('finance/payroll', [PayrollController::class, 'index'])->name('finance.payroll.index');
    Route::post('finance/payroll', [PayrollController::class, 'generate'])->name('finance.payroll.generate');
    Route::put('finance/payroll/{salaryLog}', [PayrollController::class, 'update'])->name('finance.payroll.update');
    Route::post('finance/payroll/{salaryLog}/paid', [PayrollController::class, 'markPaid'])->name('finance.payroll.paid');
    Route::get('finance/payroll/{salaryLog}/payslip', [PayrollController::class, 'payslip'])->name('finance.payroll.payslip');
    Route::get('finance/consultants', [ConsultantPayController::class, 'index'])->name('finance.consultants.index');
    Route::put('finance/consultants/{user}', [ConsultantPayController::class, 'update'])->name('finance.consultants.update');
    Route::get('earnings', EarningsController::class)->name('earnings');

    // Reports, GDPR tools and backups
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/{report}.{format}', [ReportController::class, 'export'])->where(['report' => '[a-z-]+', 'format' => 'csv|xlsx'])->name('reports.export');
    Route::get('admin/data-requests', [DataRequestController::class, 'index'])->name('admin.data-requests.index');
    Route::post('admin/data-requests/{dataRequest}/approve', [DataRequestController::class, 'approve'])->middleware(['permission:gdpr.manage', 'password.confirm'])->name('admin.data-requests.approve');
    Route::post('admin/data-requests/{dataRequest}/reject', [DataRequestController::class, 'reject'])->name('admin.data-requests.reject');
    Route::get('candidates/{candidate}/gdpr-export', [DataRequestController::class, 'export'])->middleware(['permission:gdpr.manage', 'password.confirm'])->name('candidates.gdpr-export');
    Route::get('admin/backups', [BackupController::class, 'index'])->name('admin.backups.index');
    Route::post('admin/backups', [BackupController::class, 'store'])->middleware(['permission:backup.manage', 'password.confirm'])->name('admin.backups.store');
    Route::get('admin/backups/{backup}', [BackupController::class, 'download'])->middleware(['permission:backup.manage', 'password.confirm'])->name('admin.backups.download');

    // Extra fields and attachments added by staff
    Route::post('candidates/{candidate}/fields', [CandidateExtrasController::class, 'storeField'])->name('candidates.fields.store');
    Route::delete('candidates/{candidate}/fields/{field}', [CandidateExtrasController::class, 'destroyField'])->name('candidates.fields.destroy');
    Route::post('candidates/{candidate}/attachments', [CandidateExtrasController::class, 'storeAttachment'])->name('candidates.attachments.store');
    Route::get('candidates/{candidate}/attachments/{attachment}', [CandidateExtrasController::class, 'downloadAttachment'])->name('candidates.attachments.download');
    Route::delete('candidates/{candidate}/attachments/{attachment}', [CandidateExtrasController::class, 'destroyAttachment'])->name('candidates.attachments.destroy');

    // Portal credential assignment (admin only, but within the auth group)
    Route::post('candidates/{candidate}/portal-access', [CandidateController::class, 'grantPortalAccess'])->name('candidates.portal-access');
    Route::post('candidates/{candidate}/portal-password', [CandidateController::class, 'resetPortalPassword'])->name('candidates.portal-password');

    // Applications
    Route::resource('applications', ApplicationController::class)->except(['edit', 'update', 'destroy']);
    Route::post('applications/{application}/transition', [ApplicationController::class, 'transition'])->name('applications.transition');
    Route::post('applications/{application}/notes', [ApplicationController::class, 'addNote'])->name('applications.notes.store');
    Route::post('applications/{application}/tasks', [ApplicationController::class, 'addTask'])->name('applications.tasks.store');
    Route::post('tasks/{task}/complete', [ApplicationController::class, 'completeTask'])->name('tasks.complete');

    // Documents
    Route::prefix('admin/documents')->name('admin.documents.')->group(function () {
        Route::get('/', [DocumentController::class, 'index'])->name('index');
        Route::get('candidates/{candidate}', [DocumentController::class, 'candidateDocuments'])->name('candidate');
        Route::get('candidates/{candidate}/upload', [DocumentController::class, 'upload'])->name('upload');
        Route::post('candidates/{candidate}/upload', [DocumentController::class, 'store'])->name('store');
        Route::post('candidates/{candidate}/request', [DocumentController::class, 'requestDocument'])->name('request');
        Route::get('{document}/download', [DocumentController::class, 'download'])->name('download');
        Route::get('{document}/preview', [DocumentController::class, 'preview'])->name('preview');
        Route::post('{document}/verify', [DocumentController::class, 'verify'])->name('verify');
        Route::post('{document}/reject', [DocumentController::class, 'reject'])->name('reject');
        Route::post('{document}/reverse', [DocumentController::class, 'reverseRejection'])->name('reverse');
        Route::get('{document}/access-log', [DocumentController::class, 'accessLog'])->name('access-log');
        Route::get('{document}/versions', [DocumentController::class, 'versions'])->name('versions');
        Route::get('{document}/versions/{version}/download', [DocumentController::class, 'downloadVersion'])->name('versions.download');
        Route::delete('{document}', [DocumentController::class, 'destroy'])->name('destroy');
    });
});

// Every signed-in area stays out of search engines.
Route::middleware(['auth', 'verified', 'noindex', 'permission:users.manage'])
    ->prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', UserController::class)->except(['show', 'update', 'destroy']);
        // Changing a user's role, details or status, or removing them, needs the admin to confirm their password.
        Route::middleware('password.confirm')->group(function () {
            Route::match(['put', 'patch'], 'users/{user}', [UserController::class, 'update'])->name('users.update');
            Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
            Route::put('roles/{role}', [RoleController::class, 'update'])->name('roles.update');
        });
        Route::get('roles', [RoleController::class, 'index'])->name('roles.index');
        Route::get('roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit');
        Route::resource('branches', BranchController::class)->except(['show', 'destroy']);
    });

Route::middleware(['auth', 'verified', 'noindex', 'permission:settings.manage'])
    ->prefix('admin')->name('admin.')->group(function () {
        Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
        Route::resource('sliders', SliderController::class)->except(['show']);
        Route::post('sliders/reorder', [SliderController::class, 'reorder'])->name('sliders.reorder');
    });

Route::middleware(['auth', 'verified', 'noindex', 'permission:catalogue.manage'])
    ->prefix('admin')->name('admin.')->group(function () {
        Route::resource('destinations', DestinationController::class)->except(['show']);
        Route::resource('universities', UniversityController::class)->except(['show']);
        Route::resource('courses', CourseController::class)->except(['index', 'show']);
        Route::resource('scholarships', ScholarshipController::class)->except(['show']);
        Route::post('universities/{university}/contacts', [UniversityDetailsController::class, 'storeContact'])->name('universities.contacts.store');
        Route::delete('universities/{university}/contacts/{contact}', [UniversityDetailsController::class, 'destroyContact'])->name('universities.contacts.destroy');
        Route::post('universities/{university}/campuses', [UniversityDetailsController::class, 'storeCampus'])->name('universities.campuses.store');
        Route::delete('universities/{university}/campuses/{campus}', [UniversityDetailsController::class, 'destroyCampus'])->name('universities.campuses.destroy');
        Route::resource('services', ServiceController::class)->except(['show']);
        Route::resource('testimonials', TestimonialController::class)->except(['show']);
    });

Route::middleware(['auth', 'verified', 'noindex', 'role:admin,consultant', 'permission:catalogue.view'])
    ->prefix('admin')->name('admin.')->group(function () {
        Route::get('catalogue', [CatalogueController::class, 'index'])->name('catalogue.index');
        Route::get('catalogue/deadlines', [CatalogueController::class, 'deadlines'])->name('catalogue.deadlines');
    });

Route::middleware(['auth', 'verified', 'noindex', 'permission:settings.manage'])
    ->prefix('admin')->name('admin.')->group(function () {
        Route::resource('document-types', DocumentTypeController::class)->except(['show', 'destroy']);
    });

Route::middleware(['auth', 'verified', 'noindex', 'permission:audit.view'])
    ->prefix('admin')->name('admin.')->group(function () {
        Route::get('audit', [AuditLogController::class, 'index'])->name('audit.index');
    });

Route::middleware('auth')->group(function () {
    Route::get('/password/change', [ForcedPasswordChangeController::class, 'show'])->name('password.change');
    Route::post('/password/change', [ForcedPasswordChangeController::class, 'store'])->name('password.change.store');

    Route::get('/two-factor', [TwoFactorSetupController::class, 'show'])->name('two-factor.show');
    Route::post('/two-factor', [TwoFactorSetupController::class, 'store'])->name('two-factor.store');
    Route::delete('/two-factor', [TwoFactorSetupController::class, 'destroy'])->name('two-factor.destroy');
});

Route::get('/two-factor/challenge', [TwoFactorChallengeController::class, 'show'])->name('two-factor.challenge');
Route::post('/two-factor/challenge', [TwoFactorChallengeController::class, 'store'])->name('two-factor.challenge.store');

require __DIR__.'/auth.php';

// Student portal: students see only their own record.
Route::middleware(['auth', 'verified', 'noindex', 'role:student'])
    ->prefix('portal')->name('portal.')->group(function () {
        Route::get('/', PortalDashboardController::class)->name('dashboard');
        Route::get('messages', [PortalMessageController::class, 'index'])->name('messages');
        Route::post('messages', [PortalMessageController::class, 'store'])->name('messages.store');
        Route::get('appointments', [PortalAppointmentController::class, 'index'])->name('appointments');
        Route::post('appointments', [PortalAppointmentController::class, 'store'])->name('appointments.store');
        Route::post('appointments/{appointment}/cancel', [PortalAppointmentController::class, 'cancel'])->name('appointments.cancel');
        Route::get('invoices', PortalInvoiceController::class)->name('invoices');
        Route::get('invoices/{invoice}/pdf', [PortalInvoiceController::class, 'pdf'])->name('invoices.pdf');
        Route::get('privacy', [PortalPrivacyController::class, 'index'])->name('privacy');
        Route::get('privacy/download', [PortalPrivacyController::class, 'download'])->name('privacy.download');
        Route::post('privacy/erasure', [PortalPrivacyController::class, 'requestErasure'])->name('privacy.erasure');
    });
