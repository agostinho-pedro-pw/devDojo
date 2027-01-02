<?php

use App\Http\Controllers\Admin\AcademicYearController;
use App\Http\Controllers\Admin\AdminPdfController;
use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\ClassLevelController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\CurriculumController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EnrollmentController;
use App\Http\Controllers\Admin\GradeSheetController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\Portal\ProfessorPortalController;
use App\Http\Controllers\Admin\Portal\StudentPortalController;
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
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function (): void {
    // A secretaria só acede às operações administrativas indicadas.
    Route::middleware('role:admin,secretaria')->group(function (): void {
        Route::get('/enrollments/pdf', [AdminPdfController::class, 'enrollments'])
            ->name('enrollments.pdf');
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

        Route::get('/payments/pdf', [AdminPdfController::class, 'payments'])->name('payments.pdf');
        Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
        Route::get('/payments/create', [PaymentController::class, 'create'])->name('payments.create');
        Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
        Route::get('/payments/enrollments/{enrollment}', [PaymentController::class, 'showEnrollment'])
            ->name('payments.enrollments.show');
        Route::get('/payments/{payment}/receipt', [PaymentController::class, 'receipt'])
            ->name('payments.receipt');
        Route::get('/payments/{payment}', [PaymentController::class, 'show'])->name('payments.show');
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
        Route::get('/registrations/pdf', [AdminPdfController::class, 'registrations'])
            ->name('registrations.pdf');
        Route::resource('registrations', RegistrationController::class);
    });

    Route::middleware('role:admin,secretaria,professor')->group(function (): void {
        Route::get('/students-by-class/pdf', [AdminPdfController::class, 'studentsByClass'])
            ->name('studentsByClass.pdf');
        Route::get('/students-by-class', [StudentsByClassController::class, 'index'])
            ->name('studentsByClass.index');
        Route::get('/grade-sheet/print', [AdminPdfController::class, 'gradeSheet'])
            ->name('gradeSheet.print');
        Route::get('/grade-sheet', [GradeSheetController::class, 'index'])->name('gradeSheet.index');
        Route::get('/grade-sheet/pdf', [GradeSheetController::class, 'download'])->name('gradeSheet.pdf');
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
            Route::get('/profile', [StudentPortalController::class, 'profile'])->name('profile');
            Route::get('/scores', [StudentPortalController::class, 'scores'])->name('scores');
            Route::get('/grade-sheet', [StudentPortalController::class, 'gradeSheet'])->name('gradeSheet');
            Route::get('/attendance', [StudentPortalController::class, 'attendance'])->name('attendance');
        });
        Route::get('/portal/report-card', [ReportCardController::class, 'showMine'])
            ->name('portal.reportCard');
    });

    Route::middleware('role:professor')->prefix('professor')->name('professor.')->group(function (): void {
        Route::prefix('portal')->name('portal.')->group(function (): void {
            Route::get('/', [ProfessorPortalController::class, 'index'])->name('index');
            Route::get('/profile', [ProfessorPortalController::class, 'profile'])->name('profile');
            Route::get('/classes', [ProfessorPortalController::class, 'classes'])->name('classes');
            Route::get('/scores', [ProfessorPortalController::class, 'scores'])->name('scores');
            Route::post('/scores/{teachingAssignment}', [ProfessorPortalController::class, 'storeScores'])
                ->name('scores.store');
            Route::get('/attendance', [ProfessorPortalController::class, 'attendance'])->name('attendance');
            Route::post('/attendance/{teachingAssignment}', [ProfessorPortalController::class, 'storeAttendance'])
                ->name('attendance.store');
            Route::get('/grade-sheet', [ProfessorPortalController::class, 'gradeSheet'])->name('gradeSheet');
            Route::get('/grade-sheet/pdf', [ProfessorPortalController::class, 'downloadGradeSheet'])
                ->name('gradeSheet.pdf');
        });
    });

    Route::middleware('role:admin')->group(function (): void {
        Route::get('/', fn () => redirect()->route('dashboard'));
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/users/pdf', [AdminPdfController::class, 'users'])->name('users.pdf');
        Route::resource('users', UserController::class);

        Route::get('/schoolClasses/pdf', [AdminPdfController::class, 'schoolClasses'])
            ->name('schoolClasses.pdf');
        Route::get('/schoolClasses/name', [SchoolClassController::class, 'previewName'])
            ->name('schoolClasses.previewName');
        Route::resource('schoolClasses', SchoolClassController::class);
        Route::get('/academicYears/pdf', [AdminPdfController::class, 'academicYears'])
            ->name('academicYears.pdf');
        Route::resource('academicYears', AcademicYearController::class);
        Route::get('/classes/pdf', [AdminPdfController::class, 'classLevels'])->name('classes.pdf');
        Route::resource('classes', ClassLevelController::class)
            ->parameters(['classes' => 'classLevel']);
        Route::get('/rooms/pdf', [AdminPdfController::class, 'rooms'])->name('rooms.pdf');
        Route::resource('rooms', RoomController::class);
        Route::get('/courses/pdf', [AdminPdfController::class, 'courses'])->name('courses.pdf');
        Route::resource('courses', CourseController::class);
        Route::resource('subjects', SubjectController::class);
        Route::resource('professors', ProfessorController::class);
        Route::delete(
            '/curriculums/{curriculum}/subject',
            [CurriculumController::class, 'destroySubject']
        )->name('curriculums.destroySubject');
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
