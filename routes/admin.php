<?php

use App\Http\Controllers\Admin\AcademicYearController;
use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\ClassLevelController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\CurriculumController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EnrollmentController;
use App\Http\Controllers\Admin\PautaController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ProfessorController;
use App\Http\Controllers\Admin\RegistrationController;
use App\Http\Controllers\Admin\ReportCardController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\SchoolClassController;
use App\Http\Controllers\Admin\ScoreController;
use App\Http\Controllers\Admin\StudentsByClassController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\TeachingAssignmentController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\YearResultController;
use App\Http\Controllers\ProfessorPortalController;
use App\Http\Controllers\StudentPortalController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function (): void {
    // A secretaria só acede às operações administrativas indicadas.
    Route::middleware('role:admin,secretaria')->group(function (): void {
        Route::get(
            '/enrollments/download-receipt',
            [EnrollmentController::class, 'downloadReceipt']
        )->name('enrollments.downloadReceipt');
        Route::get(
            '/enrollments/{enrollment}/report',
            [EnrollmentController::class, 'report']
        )->name('enrollments.report');
        Route::resource('enrollments', EnrollmentController::class);
        Route::post(
            '/enrollments/{enrollment}/verify-payment',
            [EnrollmentController::class, 'verifyPayment']
        )->name('enrollments.verifyPayment');
        Route::post(
            '/enrollments/{enrollment}/accept',
            [EnrollmentController::class, 'accept']
        )->name('enrollments.accept');

        Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
        Route::get('/payments/{enrollment}', [PaymentController::class, 'show'])->name('payments.show');
        Route::patch(
            '/payments/{enrollment}/confirm',
            [PaymentController::class, 'confirmPayment']
        )->name('payments.confirm');

        Route::get(
            '/registrations/{registration}/report',
            [RegistrationController::class, 'report']
        )->name('registrations.report');
        Route::get(
            '/registrations/{registration}/report-card',
            [ReportCardController::class, 'show']
        )->name('registrations.reportCard');
        Route::resource('registrations', RegistrationController::class);

    });

    Route::middleware('role:admin,secretaria,professor')->group(function (): void {
        Route::get('/students-by-class', [StudentsByClassController::class, 'index'])
            ->name('studentsByClass.index');
        Route::get('/pauta', [PautaController::class, 'index'])->name('pauta.index');
        Route::get('/pauta/pdf', [PautaController::class, 'download'])->name('pauta.pdf');
    });

    Route::middleware('role:admin,professor')->group(function (): void {
        Route::get('/scores', [ScoreController::class, 'index'])->name('scores.index');
        Route::post('/scores', [ScoreController::class, 'store'])->name('scores.store');
        Route::patch('/scores/{score}', [ScoreController::class, 'update'])->name('scores.update');
        Route::delete('/scores/{score}', [ScoreController::class, 'destroy'])->name('scores.destroy');

        Route::get('/attendances', [AttendanceController::class, 'index'])->name('attendances.index');
        Route::post('/attendances', [AttendanceController::class, 'store'])->name('attendances.store');
    });

    Route::middleware('role:aluno')->prefix('student')->name('student.')->group(function (): void {
        Route::prefix('portal')->name('portal.')->group(function (): void {
            Route::get('/', [StudentPortalController::class, 'index'])->name('index');
            Route::get('/data', [StudentPortalController::class, 'personalData'])->name('data');
            Route::get('/scores', [StudentPortalController::class, 'scores'])->name('scores');
            Route::get('/pauta', [StudentPortalController::class, 'pauta'])->name('pauta');
            Route::get('/absences', [StudentPortalController::class, 'absences'])->name('absences');
        });
        Route::get('/portal/report-card', [ReportCardController::class, 'showMine'])
            ->name('portal.reportCard');
    });

    Route::middleware('role:professor')->prefix('professor')->name('professor.')->group(function (): void {
        Route::prefix('portal')->name('portal.')->group(function (): void {
            Route::get('/', [ProfessorPortalController::class, 'index'])->name('index');
            Route::get('/dados', [ProfessorPortalController::class, 'data'])->name('data');
            Route::get('/turmas', [ProfessorPortalController::class, 'classes'])->name('classes');
            Route::get('/notas', [ProfessorPortalController::class, 'scores'])->name('scores');
            Route::post('/notas/{teachingAssignment}', [ProfessorPortalController::class, 'storeScores'])
                ->name('scores.store');
            Route::get('/faltas', [ProfessorPortalController::class, 'absences'])->name('absences');
            Route::post('/faltas/{teachingAssignment}', [ProfessorPortalController::class, 'storeAbsences'])
                ->name('absences.store');
            Route::get('/pauta', [ProfessorPortalController::class, 'pauta'])->name('pauta');
            Route::get('/pauta/pdf', [ProfessorPortalController::class, 'downloadPauta'])
                ->name('pauta.pdf');
        });
    });

    Route::middleware('role:admin')->group(function (): void {
        Route::get('/', fn () => redirect()->route('dashboard'));
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('users', UserController::class);

        Route::resource('schoolClasses', SchoolClassController::class);
        Route::resource('academicYears', AcademicYearController::class);
        Route::resource('classes', ClassLevelController::class)
            ->parameters(['classes' => 'classLevel']);
        Route::resource('rooms', RoomController::class);
        Route::resource('courses', CourseController::class);
        Route::resource('subjects', SubjectController::class);
        Route::resource('professors', ProfessorController::class);
        Route::resource('curriculums', CurriculumController::class);
        Route::resource('teachingAssignments', TeachingAssignmentController::class);

        Route::get('/year-results', [YearResultController::class, 'index'])->name('yearResults.index');
        Route::post('/year-results/calculate', [YearResultController::class, 'calculate'])
            ->name('yearResults.calculate');
        Route::post(
            '/year-results/{yearResult}/confirm-enrollment',
            [YearResultController::class, 'confirmEnrollment']
        )->name('yearResults.confirmEnrollment');
    });
});
