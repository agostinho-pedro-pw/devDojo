<?php


use App\Http\Controllers\AcademicYearController;
use App\Http\Controllers\ClassLevelController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\SchoolClassController;
use Illuminate\Support\Facades\Route;

// Dashboard
Route::redirect('/', '/dashboard')->name('dashboard_sec');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Inscrições
Route::redirect('/register', '/enrollments/create')->name('register');

Route::resource('enrollments', EnrollmentController::class)
    ->only(['index', 'show', 'edit', 'update', 'destroy']);

Route::post('/enrollments/{enrollment}/accept', [EnrollmentController::class, 'accept'])
    ->name('enrollments.accept');

// Matrículas
Route::resource('registrations', RegistrationController::class);

Route::get('/all-students', [RegistrationController::class, 'index'])->name('all-students');
Route::get('/add-students', [RegistrationController::class, 'create'])->name('add-students');
Route::get('/edit-students/{registration}/edit', [RegistrationController::class, 'edit'])->name('edit-students');
Route::get('/profile-students/{registration}', [RegistrationController::class, 'show'])->name('profile-students');

// Turmas e anos letivos
Route::resource('schoolClasses', SchoolClassController::class);
Route::resource('academicYears', AcademicYearController::class);
Route::resource('classes', ClassLevelController::class)
    ->parameters(['classes' => 'classLevel']);

// Salas e departamentos
Route::resource('rooms', RoomController::class);
Route::resource('departments', DepartmentController::class)->except('show');
Route::get('/departments/{department}', [DepartmentController::class, 'show'])->name('departments.show');

// Cursos
Route::resource('courses', CourseController::class);

Route::redirect('/all-course', '/courses')->name('all-course');
Route::redirect('/add-courses', '/courses/create')->name('add-courses');
Route::redirect('/edit-course', '/courses')->name('edit-course');
Route::redirect('/course-info', '/courses')->name('course-info');

Route::view('/course-payment', 'admin.courses.course-payment.index')
    ->name('course-payment');
