<?php

use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\CompanyNameSuggestionController;
use App\Http\Controllers\CompanySocialPurposeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/iniciar-sesion', function () {
    return view('welcome');
})->name('iniciar-sesion');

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

Route::post('/api/company-name-suggestions', [CompanyNameSuggestionController::class, 'suggest'])
    ->middleware(['web', 'throttle:10,1'])
    ->name('company-name-suggestions');

Route::post('/api/company-social-purpose', [CompanySocialPurposeController::class, 'generate'])
    ->middleware(['web', 'throttle:10,1'])
    ->name('company-social-purpose');
