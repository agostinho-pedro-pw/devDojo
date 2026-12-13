<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Site\HomeController;

Route::get('/home', [HomeController::class, 'home'])->name('homePage');
