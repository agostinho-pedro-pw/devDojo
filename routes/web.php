<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Site\IndexController;

Route::get('/home', [IndexController::class, 'home'])->name('homePage');
Route::get('/checkEnrollment', [IndexController::class, 'checkEnrollment'])->name('checkout');
