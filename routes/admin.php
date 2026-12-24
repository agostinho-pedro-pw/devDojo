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
use App\Http\Controllers\Admin\YearResultController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function (): void {
    // Dashboard
    Route::get('/', function () {
        return redirect(route('dashboard'));
    });

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Inscrições

    // Descarregar comprovativo PDF
    // Esta rota deve ficar antes do Route::resource.
    Route::get(
        '/enrollments/download-receipt',
        [EnrollmentController::class, 'downloadReceipt']
    )->name('enrollments.downloadReceipt');

    // Descarrega a ficha da candidatura em PDF.
    Route::get(
        '/enrollments/{enrollment}/report',
        [EnrollmentController::class, 'report']
    )->name('enrollments.report');

    // Rotas de inscrições
    Route::resource('enrollments', EnrollmentController::class);

    // Verifica o pagamento de uma candidatura.
    Route::post(
        '/enrollments/{enrollment}/verify-payment',
        [EnrollmentController::class, 'verifyPayment']
    )->name('enrollments.verifyPayment');

    // Pagamentos
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/{enrollment}', [PaymentController::class, 'show'])->name('payments.show');
    Route::patch(
        '/payments/{enrollment}/confirm',
        [PaymentController::class, 'confirmPayment']
    )->name('payments.confirm');

    // Aceitar candidatura
    Route::post(
        '/enrollments/{enrollment}/accept',
        [EnrollmentController::class, 'accept']
    )->name('enrollments.accept');

    // Matrículas
    Route::get(
        '/registrations/{registration}/report',
        [RegistrationController::class, 'report']
    )->name('registrations.report');

    Route::get(
        '/registrations/{registration}/report-card',
        [ReportCardController::class, 'show']
    )->name('registrations.reportCard');

    Route::resource('registrations', RegistrationController::class);

    // Turmas
    Route::resource('schoolClasses', SchoolClassController::class);

    // Anos letivos
    Route::resource('academicYears', AcademicYearController::class);

    // Classes
    Route::resource('classes', ClassLevelController::class)
        ->parameters(['classes' => 'classLevel']);

    // Salas
    Route::resource('rooms', RoomController::class);

    // Cursos
    Route::resource('courses', CourseController::class);

    // Disciplinas e professores
    Route::resource('subjects', SubjectController::class);
    Route::resource('professors', ProfessorController::class);

    // Plano curricular e atribuições de professores.
    Route::resource('curriculums', CurriculumController::class);
    Route::resource('teachingAssignments', TeachingAssignmentController::class);

    // Alunos por turma e lançamento de notas.
    Route::get('/students-by-class', [StudentsByClassController::class, 'index'])
        ->name('studentsByClass.index');
    Route::get('/scores', [ScoreController::class, 'index'])->name('scores.index');
    Route::post('/scores', [ScoreController::class, 'store'])->name('scores.store');
    Route::patch('/scores/{score}', [ScoreController::class, 'update'])->name('scores.update');
    Route::delete('/scores/{score}', [ScoreController::class, 'destroy'])->name('scores.destroy');

    // Frequência dos alunos por atribuição e data.
    Route::get('/attendances', [AttendanceController::class, 'index'])->name('attendances.index');
    Route::post('/attendances', [AttendanceController::class, 'store'])->name('attendances.store');

    // Apuramento e confirmação de resultados anuais.
    Route::get('/year-results', [YearResultController::class, 'index'])->name('yearResults.index');
    Route::post('/year-results/calculate', [YearResultController::class, 'calculate'])
        ->name('yearResults.calculate');
    Route::post(
        '/year-results/{yearResult}/confirm-enrollment',
        [YearResultController::class, 'confirmEnrollment']
    )->name('yearResults.confirmEnrollment');

    // Pauta escolar, sem guardar dados duplicados.
    Route::get('/pauta', [PautaController::class, 'index'])->name('pauta.index');
    Route::get('/pauta/pdf', [PautaController::class, 'download'])->name('pauta.pdf');
});
