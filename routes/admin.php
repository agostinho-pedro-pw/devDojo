<?php

use App\Http\Controllers\AcademicYearController;
use App\Http\Controllers\ClassLevelController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\SchoolClassController;
use Illuminate\Support\Facades\Route;

// Dashboard
Route::redirect('/', '/dashboard')->name('dashboardMain');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Inscrição
Route::resource('enrollments', EnrollmentController::class);

Route::post('/enrollments/{enrollment}/accept', [EnrollmentController::class, 'accept'])
    ->name('enrollments.accept');

// Matrículas
Route::resource('registrations', RegistrationController::class);

// Turmas 
Route::resource('schoolClasses', SchoolClassController::class);
//Anos letivos
Route::resource('academicYears', AcademicYearController::class);
// Classe
Route::resource('classes', ClassLevelController::class)
    ->parameters(['classes' => 'classLevel']);

// Salas
Route::resource('rooms', RoomController::class);

// Cursos
Route::resource('courses', CourseController::class);

// Dompdf

Route::get(
    '/enrollments/payment-receipt',
    [EnrollmentController::class, 'downloadReceipt']
)->name('enrollments.receipt');
