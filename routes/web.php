<?php

use App\Http\Controllers\Site\IndexController;
use App\Http\Controllers\Site\SiteEnrollmentController;
use Illuminate\Support\Facades\Route;

Route::get('/home', [IndexController::class, 'home'])->name('homePage');
Route::get('/checkEnrollment', [IndexController::class, 'checkEnrollment'])->name('checkout');
Route::get('/checkEnrollments/search', [SiteEnrollmentController::class, 'search'])
    ->name('checkEnrollments.search');
Route::get('/enrollmentsWeb', [SiteEnrollmentController::class, 'create'])
    ->name('enrollmentsWeb.create');
Route::post('/enrollmentsWeb', [SiteEnrollmentController::class, 'store'])
    ->name('enrollmentsWeb.store');
Route::get('/enrollmentsWeb/receipt', [SiteEnrollmentController::class, 'receipt'])
    ->name('enrollmentsWeb.receipt');
