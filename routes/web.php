<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Site\IndexController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function (): void {
    Route::middleware('role:admin,secretaria,professor')->group(function (): void {
        Route::get('/profile', [AccountController::class, 'profile'])->name('admin.profile');
        Route::get('/help', [AccountController::class, 'help'])->name('admin.help');
    });

    Route::get('/settings', [AccountController::class, 'settings'])
        ->middleware('role:admin,secretaria,professor,aluno')
        ->name('admin.settings');
    Route::post('/settings/password', [AccountController::class, 'updatePassword'])
        ->middleware('role:admin,secretaria,professor,aluno')
        ->name('admin.settings.password');
});

Route::get('/home', [IndexController::class, 'index'])->name('homePage');
Route::get('/checkEnrollment', [IndexController::class, 'check'])->name('checkEnrollment');
Route::get('/enrollmentsWeb', [IndexController::class, 'enrollmentsWeb'])->name('enrollmentsWeb.create');
Route::post('/enrollmentsWeb', [IndexController::class, 'storeEnrollment'])->name('enrollmentsWeb.store');
Route::get('/enrollmentsWeb/success', [IndexController::class, 'success'])->name('enrollmentsWeb.success');
Route::get('/enrollmentsWeb/receipt/{enrollmentCode}', [IndexController::class, 'downloadEnrollmentReceipt'])
    ->name('enrollmentsWeb.receipt');
