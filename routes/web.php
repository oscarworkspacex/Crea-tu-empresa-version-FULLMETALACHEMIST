<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\NotaryController;
use App\Http\Controllers\Admin\PaymentSettingController;
use App\Http\Controllers\Admin\SubmissionController;
use App\Http\Controllers\Admin\SubmissionTrackingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\UserAuthController;
use App\Http\Controllers\Auth\UserPasswordController;
use App\Http\Controllers\CompanyNameSuggestionController;
use App\Http\Controllers\CompanySocialPurposeController;
use App\Http\Controllers\IntakeSubmissionController;
use App\Http\Controllers\MercadoPagoWebhookController;
use App\Http\Controllers\MySubmissionController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\UserProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/api/csrf-token', function () {
    return response()->json(['token' => csrf_token()]);
})->middleware('web')->name('api.csrf-token');

Route::get('/aviso-de-privacidad', function () {
    return view('welcome');
})->name('aviso-de-privacidad');

Route::get('/iniciar-sesion', function () {
    return view('welcome');
})->name('iniciar-sesion');

Route::get('/crear-empresa', function () {
    return view('welcome');
})->name('crear-empresa');

Route::get('/restablecer-contrasena', function () {
    return view('welcome');
})->middleware('web')->name('password.reset');

Route::get('/mi-cuenta/{any?}', function () {
    return view('welcome');
})->where('any', '.*')->middleware(['web', 'auth'])->name('mi-cuenta');

Route::get('/mi-solicitud/{id?}', function () {
    return view('welcome');
})->middleware(['web', 'auth'])->name('mi-solicitud');

Route::get('/pago', function () {
    return view('welcome');
})->middleware(['web', 'auth'])->name('pago');

Route::get('/pago/resultado', function () {
    return view('welcome');
})->middleware(['web', 'auth'])->name('pago.resultado');

Route::get('/admin', function () {
    return view('welcome');
})->middleware(['web', 'auth'])->name('admin.panel');

Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])
    ->middleware('web')
    ->name('auth.google.redirect');

Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])
    ->middleware('web')
    ->name('auth.google.callback');

Route::post('/auth/admin/login', [AdminAuthController::class, 'login'])
    ->middleware(['web', 'throttle:10,1'])
    ->name('auth.admin.login');

Route::post('/auth/admin/logout', [AdminAuthController::class, 'logout'])
    ->middleware(['web', 'auth'])
    ->name('auth.admin.logout');

Route::post('/auth/register', [UserAuthController::class, 'register'])
    ->middleware(['web', 'throttle:5,1'])
    ->name('auth.register');

Route::post('/auth/login', [UserAuthController::class, 'login'])
    ->middleware(['web', 'throttle:10,1'])
    ->name('auth.login');

Route::post('/auth/logout', [UserAuthController::class, 'logout'])
    ->middleware(['web', 'auth'])
    ->name('auth.logout');

Route::post('/auth/password/forgot', [PasswordResetController::class, 'sendResetLink'])
    ->middleware(['web', 'throttle:5,1'])
    ->name('auth.password.forgot');

Route::post('/auth/password/reset', [PasswordResetController::class, 'reset'])
    ->middleware(['web', 'throttle:5,1'])
    ->name('auth.password.update');

Route::post('/api/intake/submissions', [IntakeSubmissionController::class, 'store'])
    ->middleware(['web', 'auth', 'throttle:30,1'])
    ->name('api.intake.submissions.store');

Route::get('/api/user/dashboard', [UserDashboardController::class, 'index'])
    ->middleware(['web', 'auth'])
    ->name('api.user.dashboard');

Route::get('/api/my-submissions', [MySubmissionController::class, 'index'])
    ->middleware(['web', 'auth'])
    ->name('api.my-submissions');

Route::get('/api/my-submissions/{submission}', [MySubmissionController::class, 'show'])
    ->middleware(['web', 'auth'])
    ->name('api.my-submissions.show');

Route::patch('/api/my-submissions/{submission}/project-name', [MySubmissionController::class, 'updateProjectName'])
    ->middleware(['web', 'auth', 'throttle:60,1'])
    ->name('api.my-submissions.update-project-name');

// Legacy route kept for backward compatibility
Route::get('/api/my-submission', [MySubmissionController::class, 'latest'])
    ->middleware(['web', 'auth'])
    ->name('api.my-submission');

Route::get('/api/user/profile', [UserProfileController::class, 'show'])
    ->middleware(['web', 'auth'])
    ->name('api.user.profile');

Route::put('/api/user/billing', [UserProfileController::class, 'updateBilling'])
    ->middleware(['web', 'auth', 'throttle:30,1'])
    ->name('api.user.billing');

Route::put('/api/user/password', [UserPasswordController::class, 'update'])
    ->middleware(['web', 'auth', 'throttle:10,1'])
    ->name('api.user.password.update');

Route::get('/api/payment-status', [PaymentController::class, 'status'])
    ->middleware(['web'])
    ->name('api.payment.status');

Route::get('/api/payment/reference/{reference}', [PaymentController::class, 'showByReference'])
    ->middleware(['web', 'auth'])
    ->name('api.payment.reference');

Route::post('/api/payment/reference/{reference}/sync', [PaymentController::class, 'syncByReference'])
    ->middleware(['web', 'auth', 'throttle:15,1'])
    ->name('api.payment.sync');

Route::get('/api/payment/{submission}', [PaymentController::class, 'show'])
    ->middleware(['web', 'auth'])
    ->name('api.payment.show');

Route::post('/api/payment/{submission}/preference', [PaymentController::class, 'createPreference'])
    ->middleware(['web', 'auth', 'throttle:10,1'])
    ->name('api.payment.preference');

Route::post('/api/webhooks/mercadopago', [MercadoPagoWebhookController::class, 'handle'])
    ->middleware(['web'])
    ->name('api.webhooks.mercadopago');

Route::middleware(['web', 'auth', 'role:admin|reviewer'])->prefix('admin/api')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.api.dashboard');
    Route::get('/users', [UserController::class, 'index'])->name('admin.api.users');
    Route::post('/users', [UserController::class, 'store'])->name('admin.api.users.store');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('admin.api.users.destroy');
    Route::get('/submissions', [SubmissionController::class, 'index'])->name('admin.api.submissions');
    Route::get('/submissions/{submission}', [SubmissionController::class, 'show'])->name('admin.api.submissions.show');
    Route::patch('/submissions/{submission}', [SubmissionController::class, 'update'])->name('admin.api.submissions.update');
    Route::delete('/submissions/{submission}', [SubmissionController::class, 'destroy'])->name('admin.api.submissions.destroy');
    Route::get('/submissions/{submission}/tracking', [SubmissionTrackingController::class, 'show'])->name('admin.api.submissions.tracking');
    Route::patch('/submissions/{submission}/tracking', [SubmissionTrackingController::class, 'update'])->name('admin.api.submissions.tracking.update');
    Route::post('/submissions/{submission}/send-email', [SubmissionController::class, 'sendEmail'])->name('admin.api.submissions.send-email');
    Route::get('/notaries', [NotaryController::class, 'index'])->name('admin.api.notaries');
    Route::post('/notaries', [NotaryController::class, 'store'])->name('admin.api.notaries.store');
    Route::patch('/notaries/{notary}', [NotaryController::class, 'update'])->name('admin.api.notaries.update');
    Route::delete('/notaries/{notary}', [NotaryController::class, 'destroy'])->name('admin.api.notaries.destroy');
    Route::get('/payment-settings', [PaymentSettingController::class, 'index'])->name('admin.api.payment-settings');
    Route::patch('/payment-settings', [PaymentSettingController::class, 'update'])->name('admin.api.payment-settings.update');
    Route::get('/payment-settings/status', [PaymentSettingController::class, 'connectionStatus'])->name('admin.api.payment-settings.status');
});

Route::post('/api/company-name-suggestions', [CompanyNameSuggestionController::class, 'suggest'])
    ->middleware(['web', 'throttle:10,1'])
    ->name('company-name-suggestions');

Route::post('/api/company-social-purpose', [CompanySocialPurposeController::class, 'generate'])
    ->middleware(['web', 'throttle:10,1'])
    ->name('company-social-purpose');
