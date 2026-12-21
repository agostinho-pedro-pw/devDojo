<?php

use App\Http\Controllers\Site\IndexController;
use Illuminate\Support\Facades\Route;

Route::get('/home', [IndexController::class, 'index'])->name('homePage');
Route::get('/checkEnrollment', [IndexController::class, 'check'])->name('checkEnrollment');
Route::get('/enrollmentsWeb', [IndexController::class, 'enrollmentsWeb'])->name('enrollmentsWeb.create');
Route::post('/enrollmentsWeb', [IndexController::class, 'storeEnrollment'])->name('enrollmentsWeb.store');
Route::get('/enrollmentsWeb/success', [IndexController::class, 'success'])->name('enrollmentsWeb.success');
Route::get('/enrollmentsWeb/receipt/{enrollmentCode}', [IndexController::class, 'downloadEnrollmentReceipt'])
    ->whereNumber('enrollmentCode')
    ->name('enrollmentsWeb.receipt');
