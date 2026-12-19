<?php

use App\Http\Controllers\Site\IndexController;
use Illuminate\Support\Facades\Route;

Route::get('/home', [IndexController::class, 'index'])->name('homePage');
Route::get('/checkEnrollment', [IndexController::class, 'check'])->name('checkEnrollment');
Route::get('/enrollmentsWeb', function () {
    return view('site.enrollmentsWeb.index');
})->name('enrollmentsWeb.create');
