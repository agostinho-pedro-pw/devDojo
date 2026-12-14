<?php

use App\Http\Controllers\Site\IndexController;
use App\Http\Controllers\Site\SiteEnrollmentController;
use Illuminate\Support\Facades\Route;

Route::get('/home', [IndexController::class, 'home'])->name('homePage');
Route::get('/checkEnrollment', [IndexController::class, 'checkEnrollment'])->name('checkout');
Route::get('/inscricao', [SiteEnrollmentController::class, 'create'])->name('site.inscricao');
Route::post('/inscricao', [SiteEnrollmentController::class, 'store'])
    ->name('site.inscricao.store');
