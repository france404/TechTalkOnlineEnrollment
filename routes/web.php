<?php

use App\Http\Controllers\Admin\AchievementController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\ApplicantController;
use App\Http\Controllers\Admin\CertificateBatchController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EnrolledStudentController;
use App\Http\Controllers\Admin\EnrollmentController as AdminEnrollmentController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\QrCodeController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\Admin\TestingController;
use App\Http\Controllers\Admin\ToolController;
use App\Http\Controllers\Admin\TrainingBatchController;
use App\Http\Controllers\Admin\TrainingLocationController;
use App\Http\Controllers\Admin\TrainingProgramController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Applicant\CertificateController;
use App\Http\Controllers\Applicant\DashboardController;
use App\Http\Controllers\Applicant\EnrollmentController;
use App\Http\Controllers\Applicant\EnrollmentWizardController;
use App\Http\Controllers\Applicant\NotificationController;
use App\Http\Controllers\Applicant\ProfileController;
use App\Http\Controllers\Applicant\TestimonialController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\ForcedPasswordChangeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LoginOtpController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SupportChatController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Website
|--------------------------------------------------------------------------
*/
Route::name('public.')->group(function (): void {
    Route::get('/', [HomeController::class, 'home'])->name('home');
    Route::get('/about', [HomeController::class, 'about'])->name('about');
    Route::get('/tools', [HomeController::class, 'tools'])->name('tools');
    Route::get('/training', [HomeController::class, 'training'])->name('training');
    Route::get('/how-to-enroll', [HomeController::class, 'howToEnroll'])->name('how-to-enroll');
    Route::get('/achievements', [HomeController::class, 'achievements'])->name('achievements');
    Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
    Route::get('/techtalk-branch', [HomeController::class, 'branches'])->name('branches');
});

Route::post('/support/chat', SupportChatController::class)
    ->middleware('throttle:support-chat')
    ->name('support.chat');

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.store');
    Route::get('/forgot-password', [PasswordResetController::class, 'requestForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'email'])->name('password.email');
});

// Keep reset links usable even when a session is still active (email clients
// often open the app while the user is already signed in).
Route::get('/reset-password/{token}', [PasswordResetController::class, 'resetForm'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'update'])->name('password.update');

Route::middleware('otp.pending')->group(function (): void {
    Route::get('/login/otp', [LoginOtpController::class, 'show'])->name('login.otp.show');
    Route::post('/login/otp', [LoginOtpController::class, 'verify'])->name('login.otp.verify');
    Route::post('/login/otp/resend', [LoginOtpController::class, 'resend'])
        ->middleware('throttle:3,1')
        ->name('login.otp.resend');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'otp.verified'])->group(function (): void {
    Route::get('/password/forced', [ForcedPasswordChangeController::class, 'show'])->name('password.forced');
    Route::put('/password/forced', [ForcedPasswordChangeController::class, 'update'])->name('password.forced.update');
});

/*
|--------------------------------------------------------------------------
| Email Verification
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function (): void {
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware('signed')->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'resend'])
        ->middleware('throttle:6,1')->name('verification.resend');
});

/*
|--------------------------------------------------------------------------
| Secure Document Downloads
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'otp.verified', 'password.changed'])->group(function (): void {
    Route::get('/documents/requirements/{requirement}', [DocumentController::class, 'requirement'])
        ->name('documents.requirement');
    Route::get('/documents/requirements/{requirement}/preview', [DocumentController::class, 'requirementPreview'])
        ->name('documents.requirement.preview');
    Route::get('/documents/payments/{payment}', [DocumentController::class, 'paymentProof'])
        ->name('documents.payment-proof');
    Route::get('/documents/payments/{payment}/preview', [DocumentController::class, 'paymentProofPreview'])
        ->name('documents.payment-proof.preview');
});

/*
|--------------------------------------------------------------------------
| Applicant Portal
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'otp.verified', 'password.changed', 'role:applicant|admin'])->prefix('portal')->name('applicant.')->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/enrollment/start', [EnrollmentWizardController::class, 'start'])->name('enrollment.start');
    Route::get('/enrollment/create/{step}', [EnrollmentWizardController::class, 'show'])
        ->whereNumber('step')->name('enrollment.create');
    Route::post('/enrollment/create/{step}', [EnrollmentWizardController::class, 'save'])
        ->whereNumber('step')->name('enrollment.save');
    Route::post('/enrollment/submit', [EnrollmentWizardController::class, 'submit'])->name('enrollment.submit');
    Route::post('/enrollment/cancel', [EnrollmentWizardController::class, 'cancel'])->name('enrollment.cancel');

    Route::get('/my-enrollment', [EnrollmentController::class, 'index'])->name('enrollments.index');
    Route::get('/my-enrollment/{enrollment}', [EnrollmentController::class, 'show'])->name('enrollments.show');
    Route::get('/my-enrollment/{enrollment}/confirmation', [EnrollmentController::class, 'confirmation'])->name('enrollments.confirmation');
    Route::get('/my-enrollment/{enrollment}/confirmation/pdf', [EnrollmentController::class, 'printConfirmation'])->name('enrollments.confirmation.print');
    Route::post('/my-enrollment/{enrollment}/cancel', [EnrollmentController::class, 'cancel'])->name('enrollments.cancel');

    Route::get('/training-programs', [ProfileController::class, 'programs'])->name('programs');
    Route::get('/schedule', [NotificationController::class, 'schedules'])->name('schedules');
    Route::get('/certificates', [CertificateController::class, 'index'])->name('certificates');
    Route::get('/testimonial', [TestimonialController::class, 'edit'])->name('testimonial');
    Route::post('/testimonial', [TestimonialController::class, 'store'])->name('testimonial.store');
    Route::get('/certificates/{certificate}', [CertificateController::class, 'show'])
        ->whereNumber('certificate')->name('certificates.show');
    Route::get('/certificates/{certificate}/download', [CertificateController::class, 'download'])
        ->whereNumber('certificate')->name('certificates.download');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');
    Route::get('/notifications/{id}/read', [NotificationController::class, 'read'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/password', [ProfileController::class, 'passwordForm'])->name('password');
    Route::put('/password', [ProfileController::class, 'passwordUpdate'])->name('password.update');
});

/*
|--------------------------------------------------------------------------
| Admin Portal
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'otp.verified', 'password.changed', 'role:admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/notifications', [AdminNotificationController::class, 'index'])->name('notifications');
    Route::get('/notifications/{id}/read', [AdminNotificationController::class, 'read'])->name('notifications.read');
    Route::post('/notifications/read-all', [AdminNotificationController::class, 'readAll'])->name('notifications.read-all');

    // Applicants
    Route::get('/applicants', [ApplicantController::class, 'index'])->name('applicants.index');
    Route::get('/applicants/export', [ApplicantController::class, 'export'])->name('applicants.export');
    Route::get('/applicants/{applicant}', [ApplicantController::class, 'show'])
        ->whereNumber('applicant')->name('applicants.show');
    Route::get('/applicants/{applicant}/edit', [ApplicantController::class, 'edit'])
        ->whereNumber('applicant')->name('applicants.edit');
    Route::put('/applicants/{applicant}', [ApplicantController::class, 'update'])
        ->whereNumber('applicant')->name('applicants.update');

    // Enrollments
    Route::get('/enrollments', [AdminEnrollmentController::class, 'index'])->name('enrollments.index');
    Route::get('/enrollments/export', [AdminEnrollmentController::class, 'export'])->name('enrollments.export');
    Route::get('/enrollments/{enrollment}', [AdminEnrollmentController::class, 'show'])
        ->whereNumber('enrollment')->name('enrollments.show');
    Route::post('/enrollments/{enrollment}/status', [AdminEnrollmentController::class, 'updateStatus'])
        ->whereNumber('enrollment')->name('enrollments.update-status');

    // Training Programs
    Route::get('/programs', [TrainingProgramController::class, 'index'])->name('programs.index');
    Route::get('/programs/create', [TrainingProgramController::class, 'create'])->name('programs.create');
    Route::post('/programs', [TrainingProgramController::class, 'store'])->name('programs.store');
    Route::get('/programs/{program}/edit', [TrainingProgramController::class, 'edit'])
        ->whereNumber('program')->name('programs.edit');
    Route::put('/programs/{program}', [TrainingProgramController::class, 'update'])
        ->whereNumber('program')->name('programs.update');
    Route::post('/programs/{program}/modules', [TrainingProgramController::class, 'storeModule'])
        ->whereNumber('program')->name('programs.modules.store');
    Route::put('/programs/{program}/modules/{module}', [TrainingProgramController::class, 'updateModule'])
        ->whereNumber('program')->whereNumber('module')->name('programs.modules.update');
    Route::delete('/programs/{program}/modules/{module}', [TrainingProgramController::class, 'destroyModule'])
        ->whereNumber('program')->whereNumber('module')->name('programs.modules.destroy');

    // Training Batches & Schedules
    Route::get('/batches', [TrainingBatchController::class, 'index'])->name('batches.index');
    Route::get('/batches/create', [TrainingBatchController::class, 'create'])->name('batches.create');
    Route::post('/batches', [TrainingBatchController::class, 'store'])->name('batches.store');
    Route::get('/batches/{batch}/edit', [TrainingBatchController::class, 'edit'])
        ->whereNumber('batch')->name('batches.edit');
    Route::put('/batches/{batch}', [TrainingBatchController::class, 'update'])
        ->whereNumber('batch')->name('batches.update');
    Route::get('/schedules', [TrainingBatchController::class, 'index'])->name('schedules.index');

    // Batches & Location
    Route::get('/batches-location/enrolled-students', [EnrolledStudentController::class, 'index'])
        ->name('batches-location.enrolled-students');
    Route::get('/batches-location/locations', [TrainingLocationController::class, 'index'])
        ->name('batches-location.locations.index');
    Route::get('/batches-location/locations/create', [TrainingLocationController::class, 'create'])
        ->name('batches-location.locations.create');
    Route::post('/batches-location/locations', [TrainingLocationController::class, 'store'])
        ->name('batches-location.locations.store');
    Route::get('/batches-location/locations/{location}/edit', [TrainingLocationController::class, 'edit'])
        ->whereNumber('location')->name('batches-location.locations.edit');
    Route::put('/batches-location/locations/{location}', [TrainingLocationController::class, 'update'])
        ->whereNumber('location')->name('batches-location.locations.update');
    Route::delete('/batches-location/locations/{location}', [TrainingLocationController::class, 'destroy'])
        ->whereNumber('location')->name('batches-location.locations.destroy');

    // Certificates Training
    Route::get('/certificates', [CertificateBatchController::class, 'index'])->name('certificates.index');
    Route::get('/certificates/create', [CertificateBatchController::class, 'create'])->name('certificates.create');
    Route::post('/certificates', [CertificateBatchController::class, 'store'])->name('certificates.store');
    Route::get('/certificates/{certificateBatch}', [CertificateBatchController::class, 'show'])
        ->whereNumber('certificateBatch')->name('certificates.show');
    Route::post('/certificates/{certificateBatch}/generate', [CertificateBatchController::class, 'generate'])
        ->whereNumber('certificateBatch')->name('certificates.generate');
    Route::post('/certificates/{certificateBatch}/send-all', [CertificateBatchController::class, 'sendAll'])
        ->whereNumber('certificateBatch')->name('certificates.send-all');
    Route::post('/certificates/{certificateBatch}/download-selected', [CertificateBatchController::class, 'downloadSelected'])
        ->whereNumber('certificateBatch')->name('certificates.download-selected');
    Route::put('/certificates/{certificateBatch}/certificates/{certificate}', [CertificateBatchController::class, 'updateRecipient'])
        ->whereNumber('certificateBatch')->whereNumber('certificate')->name('certificates.update-recipient');
    Route::post('/certificates/{certificateBatch}/certificates/{certificate}/send', [CertificateBatchController::class, 'sendOne'])
        ->whereNumber('certificateBatch')->whereNumber('certificate')->name('certificates.send-one');
    Route::get('/certificates/{certificateBatch}/certificates/{certificate}/preview', [CertificateBatchController::class, 'preview'])
        ->whereNumber('certificateBatch')->whereNumber('certificate')->name('certificates.preview');
    Route::get('/certificates/{certificateBatch}/certificates/{certificate}/download', [CertificateBatchController::class, 'download'])
        ->whereNumber('certificateBatch')->whereNumber('certificate')->name('certificates.download');

    // Testimonials
    Route::get('/testimonials', [AdminTestimonialController::class, 'index'])->name('testimonials.index');
    Route::post('/testimonials/{testimonial}/publish', [AdminTestimonialController::class, 'publish'])
        ->whereNumber('testimonial')->name('testimonials.publish');
    Route::post('/testimonials/{testimonial}/unpublish', [AdminTestimonialController::class, 'unpublish'])
        ->whereNumber('testimonial')->name('testimonials.unpublish');
    Route::delete('/testimonials/{testimonial}', [AdminTestimonialController::class, 'destroy'])
        ->whereNumber('testimonial')->name('testimonials.destroy');

    Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
    Route::get('/announcements/create', [AnnouncementController::class, 'create'])->name('announcements.create');
    Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
    Route::get('/announcements/{announcement}/edit', [AnnouncementController::class, 'edit'])
        ->whereNumber('announcement')->name('announcements.edit');
    Route::put('/announcements/{announcement}', [AnnouncementController::class, 'update'])
        ->whereNumber('announcement')->name('announcements.update');
    Route::post('/announcements/{announcement}/publish', [AnnouncementController::class, 'publish'])
        ->whereNumber('announcement')->name('announcements.publish');
    Route::post('/announcements/{announcement}/unpublish', [AnnouncementController::class, 'unpublish'])
        ->whereNumber('announcement')->name('announcements.unpublish');
    Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'destroy'])
        ->whereNumber('announcement')->name('announcements.destroy');

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');

    // Users
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])
        ->whereNumber('user')->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])
        ->whereNumber('user')->name('users.update');

    // Settings, Testing & Logs
    Route::get('/settings', [SettingsController::class, 'edit'])->name('settings');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::get('/testing', fn () => redirect()->route('admin.testing.mock-data'))->name('testing.index');
    Route::get('/testing/mock-data', [TestingController::class, 'mockData'])->name('testing.mock-data');
    Route::post('/testing/mock-data', [TestingController::class, 'generateMock'])->name('testing.mock-data.generate');
    Route::get('/testing/email-outbox', [TestingController::class, 'emailOutbox'])->name('testing.email-outbox');
    Route::get('/testing/email-outbox/messages', [TestingController::class, 'emailOutboxMessages'])->name('testing.email-outbox.messages');
    Route::post('/testing/email-outbox/clear', [TestingController::class, 'clearEmailOutbox'])->name('testing.email-outbox.clear');
    Route::post('/testing/email-outbox/send', [TestingController::class, 'sendNotification'])->name('testing.email-outbox.send');
    Route::get('/logs', [ActivityLogController::class, 'index'])->name('logs.index');

    // QR Code Generator
    Route::get('/qr-codes', [QrCodeController::class, 'index'])->name('qr-codes.index');
    Route::get('/qr-codes/image/{target}', [QrCodeController::class, 'image'])->name('qr-codes.image');

    // Tools catalog
    Route::get('/tools', [ToolController::class, 'index'])->name('tools.index');
    Route::get('/tools/create', [ToolController::class, 'create'])->name('tools.create');
    Route::post('/tools', [ToolController::class, 'store'])->name('tools.store');
    Route::get('/tools/{tool}/edit', [ToolController::class, 'edit'])
        ->whereNumber('tool')->name('tools.edit');
    Route::put('/tools/{tool}', [ToolController::class, 'update'])
        ->whereNumber('tool')->name('tools.update');
    Route::delete('/tools/{tool}', [ToolController::class, 'destroy'])
        ->whereNumber('tool')->name('tools.destroy');

    Route::get('/achievements', [AchievementController::class, 'index'])->name('achievements.index');
    Route::post('/achievements', [AchievementController::class, 'store'])->name('achievements.store');
    Route::post('/achievements/{achievement}/move-up', [AchievementController::class, 'moveUp'])
        ->whereNumber('achievement')->name('achievements.move-up');
    Route::post('/achievements/{achievement}/move-down', [AchievementController::class, 'moveDown'])
        ->whereNumber('achievement')->name('achievements.move-down');
    Route::post('/achievements/{achievement}/toggle-active', [AchievementController::class, 'toggleActive'])
        ->whereNumber('achievement')->name('achievements.toggle-active');
    Route::delete('/achievements/{achievement}', [AchievementController::class, 'destroy'])
        ->whereNumber('achievement')->name('achievements.destroy');

    Route::get('/profile', [AdminProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [AdminProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [AdminProfileController::class, 'passwordUpdate'])->name('profile.password');
});
