<?php

use App\Http\Controllers\SessionController;
use App\Http\Controllers\OrganizationReviewController;
use App\Http\Controllers\AccountSetupController;
use App\Http\Controllers\JobSeekerDashboardController;
use App\Http\Controllers\JobSeekerProfileController;
use App\Http\Controllers\EmployerSetupController;
use App\Http\Controllers\EmployerProfileController;
use App\Http\Controllers\ServiceRequestController;
use App\Http\Middleware\RequireAccountSetup;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\GoogleSessionController;
use App\Http\Controllers\EmailVerificationController;
use App\Http\Controllers\PasswordController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing')->name('home');

Route::middleware('guest')->group(function () {
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/register', [RegistrationController::class, 'begin'])->middleware('throttle:10,1,register.begin')->name('register.begin');
    Route::get('/register/password', [RegistrationController::class, 'password'])->name('register.password');
    Route::post('/register/password', [RegistrationController::class, 'store'])->middleware('throttle:6,1,register.store')->name('register.store');
    Route::get('/auth/google', [GoogleSessionController::class, 'redirect'])->name('google.redirect');
    Route::view('/forgot-password', 'auth.forgot')->name('password.request');
    Route::post('/forgot-password', [PasswordController::class, 'send'])->middleware('throttle:5,1,password.email')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordController::class, 'edit'])->name('password.reset');
    Route::post('/reset-password', [PasswordController::class, 'update'])->middleware('throttle:6,1,password.update')->name('password.update');
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [SessionController::class, 'store'])
        ->middleware('throttle:10,1,login.store')->name('login.store');
});

Route::get('/auth/google/callback', [GoogleSessionController::class, 'callback'])
    ->middleware('throttle:12,1,google.callback')->name('google.callback');

Route::middleware('auth')->group(function () {
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::post('/email/verify', [EmailVerificationController::class, 'verify'])->middleware('throttle:5,10,verification.verify')->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'resend'])->middleware('throttle:1,1,verification.send')->name('verification.send');
    Route::get('/account/setup', [AccountSetupController::class, 'edit'])->middleware('verified')->name('account.setup');
    Route::post('/account/setup', [AccountSetupController::class, 'store'])->middleware('verified')->name('account.setup.store');
    Route::get('/jobseeker/dashboard', JobSeekerDashboardController::class)
        ->middleware(['verified', RequireAccountSetup::class])->name('jobseeker.dashboard');
    Route::middleware(['verified', RequireAccountSetup::class])->group(function () {
        Route::get('/employer/dashboard', JobSeekerDashboardController::class)->name('employer.dashboard');
        Route::middleware('can:access-employer-requests')->prefix('employer/requests')->name('employer.requests.')->controller(ServiceRequestController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/new', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{id}/edit', 'edit')->whereNumber('id')->name('edit');
            Route::patch('/{id}', 'update')->whereNumber('id')->name('update');
            Route::get('/{id}/image', 'image')->whereNumber('id')->name('image');
            Route::get('/{id}/applicants', 'applicants')->whereNumber('id')->name('applicants');
        });
        Route::get('/employer/profile', [EmployerProfileController::class, 'show'])->name('employer.profile');
        Route::get('/employer/profile/edit', [EmployerProfileController::class, 'edit'])->name('employer.profile.edit');
        Route::patch('/employer/profile', [EmployerProfileController::class, 'update'])->name('employer.profile.update');
        Route::get('/employer/profile/address-options', [EmployerProfileController::class, 'address'])->name('employer.profile.address');
        Route::get('/employer/profile/photos/{kind}', [EmployerProfileController::class, 'photo'])
            ->whereIn('kind', ['portrait', 'cover', 'logo'])->name('employer.photos.show');
        Route::post('/employer/profile/photos/{kind}', [EmployerProfileController::class, 'upload'])
            ->whereIn('kind', ['portrait', 'cover', 'logo'])->name('employer.photos.upload');
        Route::get('/jobseeker/profile', [JobSeekerDashboardController::class, 'profile'])->name('jobseeker.profile');
        Route::get('/jobseeker/profile/resume', [JobSeekerDashboardController::class, 'profile'])->name('jobseeker.resume');
        Route::patch('/jobseeker/profile/resume', [JobSeekerDashboardController::class, 'updateResume'])->name('jobseeker.resume.update');
        Route::get('/jobseeker/profile/resume/download', [JobSeekerDashboardController::class, 'profile'])->name('jobseeker.resume.download');
        Route::get('/jobseeker/profile/edit', [JobSeekerProfileController::class, 'edit'])->name('jobseeker.profile.edit');
        Route::get('/jobseeker/profile/address-options', [JobSeekerProfileController::class, 'address'])->name('jobseeker.profile.address');
        Route::patch('/jobseeker/profile', [JobSeekerProfileController::class, 'update'])->name('jobseeker.profile.update');
        Route::delete('/jobseeker/profile/certificates/{filename}', [\App\Http\Controllers\JobSeekerMediaController::class, 'destroyCertificate'])
            ->where('filename', '[A-Za-z0-9]+\.[A-Za-z0-9]+')->name('jobseeker.certificates.destroy');
        Route::post('/jobseeker/profile/media/{kind}', [\App\Http\Controllers\JobSeekerMediaController::class, 'store'])
            ->whereIn('kind', ['photo', 'certificates'])->name('jobseeker.media.store');
        Route::get('/jobseeker/profile/media/{kind}/{index?}', [\App\Http\Controllers\JobSeekerMediaController::class, 'show'])
            ->whereIn('kind', ['photo', 'certificates'])->whereNumber('index')->name('jobseeker.media.show');
        Route::post('/employer/switch', [EmployerSetupController::class, 'switchMode'])->name('employer.switch');
        Route::post('/jobseeker/switch', [EmployerSetupController::class, 'switchMode'])->name('jobseeker.switch');
        Route::get('/employer/setup', [EmployerSetupController::class, 'edit'])->name('employer.setup');
        Route::post('/employer/setup', [EmployerSetupController::class, 'store'])->name('employer.setup.store');
    });
    Route::view('/account', 'account')->middleware(['verified', RequireAccountSetup::class])->name('account');
    Route::view('/employer/verification/pending', 'auth.organization-pending')
        ->middleware(['verified', RequireAccountSetup::class])->name('employer.pending');
    Route::view('/company/verification/pending', 'auth.organization-pending')
        ->middleware(['verified', RequireAccountSetup::class])->name('company.pending');
    Route::view('/institution/verification/pending', 'auth.organization-pending')
        ->middleware(['verified', RequireAccountSetup::class])->name('institution.pending');
    Route::middleware(['verified', 'can:access-admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [OrganizationReviewController::class, 'index'])->name('dashboard');
        Route::get('/applications/{id}', [OrganizationReviewController::class, 'show'])
            ->whereNumber('id')->name('applications.show');
        Route::get('/applications/{id}/documents/{document}', [OrganizationReviewController::class, 'document'])
            ->whereNumber('id')->name('applications.document');
        Route::post('/applications/{id}/decision', [OrganizationReviewController::class, 'decide'])
            ->whereNumber('id')->name('applications.decide');
    });
    Route::post('/account/google', [GoogleSessionController::class, 'link'])->middleware(['verified', RequireAccountSetup::class])->name('google.link');
    Route::view('/registration/success', 'auth.success')->middleware(['verified', RequireAccountSetup::class])->name('registration.success');
    Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');
});
