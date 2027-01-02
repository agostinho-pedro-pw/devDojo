<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\ClassLevel;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\Registration;
use App\Models\Room;
use App\Models\SchoolClass;
use App\Models\User;
use App\Services\YearResultCalculator;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminPdfController extends Controller
{
    public function academicYears(Request $request): Response
    {
        $academicYears = app(AcademicYearController::class)->index()->getData()['academicYears'];
        $rows = $academicYears->map(fn (AcademicYear $year): array => [$year->designation])->all();
        $rows = $this->filterRows($rows, $request);

        return $this->tablePdf(
            'Listar Anos Letivos',
            $this->searchFilter($request),
            ['Designação'],
            $rows
        );
    }

    public function users(Request $request): Response
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);
        $search = trim($filters['search'] ?? '');
        $users = app(UserController::class)->usersQuery($search)->get();
        $rows = $users->map(fn (User $user): array => [
            $user->name,
            $user->username,
            ucfirst($user->role),
            $user->email_verified_at ? 'Verificado' : 'Pendente',
        ])->all();

        return $this->tablePdf(
            'Listar Utilizadores',
            $search === '' ? [] : ['Pesquisa' => $search],
            ['Nome', 'Email', 'Perfil', 'Estado'],
            $rows
        );
    }

    public function studentsByClass(Request $request): Response
    {
        $data = app(StudentsByClassController::class)->pageData($request, false);
        $registrations = $data['registrations'];
        $columns = ['N.º', 'N.º estudante', 'Nome', 'Género', 'Turma', 'Curso'];
        $includeGuardianPhone = $request->user()->role !== 'professor';

        if ($includeGuardianPhone) {
            $columns[] = 'Telefone do encarregado';
        }

        $rows = $registrations->values()->map(function (Registration $registration, int $index) use ($includeGuardianPhone): array {
            $row = [
                $index + 1,
                $registration->studentId ?? '—',
                $registration->fullName ?? '—',
                $registration->gender ?? '—',
                $registration->schoolClass?->className ?? 'Sem turma',
                $registration->course?->courseName ?? '—',
            ];

            if ($includeGuardianPhone) {
                $row[] = $registration->guardianPhone ?? '—';
            }

            return $row;
        })->all();

        $filters = [];
        if ($data['academicYearId'] !== '') {
            $filters['Ano letivo'] = (string) ($data['academicYears']
                ->firstWhere('id', (int) $data['academicYearId'])?->designation ?? $data['academicYearId']);
        }
        if ($data['selectedSchoolClass'] !== null) {
            $filters['Turma'] = $data['selectedSchoolClass']->className;
        }
        if ($data['search'] !== '') {
            $filters['Pesquisa'] = $data['search'];
        }

        return $this->tablePdf('Alunos', $filters, $columns, $rows, true);
    }

    public function registrations(Request $request): Response
    {
        $data = app(RegistrationController::class)->index()->getData();
        $filters = $request->validate([
            'course' => ['nullable', 'string', 'max:255'],
            'schoolClass' => ['nullable', 'string', 'max:255'],
            'search' => ['nullable', 'string', 'max:255'],
        ]);
        $courseName = $filters['course'] ?? '';
        $className = $filters['schoolClass'] ?? '';
        $registrations = $data['registrations']
            ->when($courseName !== '', fn ($items) => $items->filter(
                fn (Registration $registration): bool => $registration->course?->courseName === $courseName
            ))
            ->when($className !== '', fn ($items) => $items->filter(
                fn (Registration $registration): bool => $registration->schoolClass?->className === $className
            ));
        $columns = ['Estudante', 'N.º estudante', 'Curso', 'Turma', 'Sala', 'Turno'];
        $search = $this->validatedSearch($request);

        $rows = $registrations->map(fn (Registration $registration): array => [
            $registration->fullName ?? '—',
            $registration->studentId ?? '—',
            $registration->course?->courseName ?? '—',
            $registration->schoolClass?->className ?? '—',
            $registration->schoolClass?->room?->designation ?? '—',
            Registration::SHIFTS[$registration->period ?? ''] ?? $registration->period ?? '—',
        ])->all();
        $rows = $this->filterRows($rows, $request);

        $filters = [];
        if ($courseName !== '') {
            $filters['Curso'] = $courseName;
        }
        if ($className !== '') {
            $filters['Turma'] = $className;
        }
        if ($search !== '') {
            $filters['Pesquisa'] = $search;
        }

        return $this->tablePdf('Estudantes matriculados', $filters, $columns, $rows, true);
    }

    public function gradeSheet(Request $request, YearResultCalculator $calculator): Response
    {
        $data = app(GradeSheetController::class)->index($request, $calculator)->getData();
        if ($data['selectedSchoolClass'] === null) {
            $columns = ['N.º estudante', 'Nome', 'Turma', 'Média', 'Resultado'];
            $rows = $data['summaryRows']->map(fn (array $row): array => [
                $row['registration']->studentId ?? '—',
                $row['registration']->fullName ?? '—',
                $row['schoolClass']->className ?? '—',
                $this->formatGrade($row['average']),
                $data['resultLabels'][$row['result']] ?? $data['resultLabels']['incompleto'],
            ])->all();
            $filters = array_filter([
                'Ano letivo' => $data['academicYear']?->designation,
                'Período' => $data['periodLabel'],
                'Pesquisa' => $data['search'],
            ]);

            return $this->tablePdf('Pauta virtual', $filters, $columns, $rows, true);
        }

        $columns = ['N.º chamada', 'N.º estudante', 'Nome'];
        $gradeColumns = $data['period'] === 'final'
            ? ['1.º tri.', '2.º tri.', '3.º tri.', 'Média final']
            : ['P1', 'P2', 'MAC', 'Média'];

        foreach ($data['gradeSheetSubjects'] as $subject) {
            foreach ($gradeColumns as $gradeColumn) {
                $columns[] = $subject->name.' - '.$gradeColumn;
            }
        }

        if ($data['period'] === 'final') {
            $columns[] = 'Resultado';
        }

        $rows = $data['rows']->values()->map(function (array $row, int $index) use ($data): array {
            $values = [
                $index + 1,
                $row['registration']->studentId ?? '—',
                $row['registration']->fullName ?? '—',
            ];

            foreach ($row['subjects'] as $subjectRow) {
                if ($data['period'] === 'final') {
                    foreach ([1, 2, 3] as $trimester) {
                        $values[] = $this->formatGrade($subjectRow['trimester_averages'][$trimester] ?? 0);
                    }
                    $values[] = $this->formatGrade($subjectRow['final_average']);
                } else {
                    $score = $subjectRow['score'];
                    foreach ([$score?->p1, $score?->p2, $score?->mac] as $scoreValue) {
                        $values[] = $scoreValue === null ? 'NNL' : $this->formatGrade((float) $scoreValue);
                    }
                    $values[] = $this->formatGrade($score?->trimesterAverage() ?? 0);
                }
            }

            if ($data['period'] === 'final') {
                $values[] = $data['resultLabels'][$row['result']] ?? $data['resultLabels']['incompleto'];
            }

            return $values;
        })->all();

        $filters = array_filter([
            'Ano letivo' => $data['academicYear']?->designation,
            'Turma' => $data['selectedSchoolClass']?->className,
            'Período' => $data['periodLabel'],
            'Pesquisa' => $data['search'],
        ]);

        return $this->tablePdf('Pauta virtual', $filters, $columns, $rows, true);
    }

    public function schoolClasses(Request $request): Response
    {
        $schoolClasses = app(SchoolClassController::class)->index()->getData()['schoolClasses'];
        $rows = $schoolClasses->map(fn (SchoolClass $schoolClass): array => [
            $schoolClass->className,
            $schoolClass->classLevel?->classLevelName ?? '—',
            $schoolClass->course?->courseName ?? '—',
            ucfirst($schoolClass->period),
            $schoolClass->room?->designation ?? '—',
        ])->all();
        $rows = $this->filterRows($rows, $request);

        return $this->tablePdf(
            'Listar Turmas',
            $this->searchFilter($request),
            ['Sigla da Turma', 'Classe', 'Curso', 'Período', 'Sala'],
            $rows
        );
    }

    public function courses(Request $request): Response
    {
        $courses = app(CourseController::class)->index()->getData()['courses'];
        $rows = $courses->map(fn (Course $course): array => [
            $course->courseCode,
            $course->courseName,
            $course->courseDescription ?? '—',
        ])->all();
        $rows = $this->filterRows($rows, $request);

        return $this->tablePdf(
            'Listar Cursos',
            $this->searchFilter($request),
            ['Código do Curso', 'Nome do Curso', 'Descrição do Curso'],
            $rows
        );
    }

    public function classLevels(Request $request): Response
    {
        $classLevels = app(ClassLevelController::class)->index()->getData()['classLevels'];
        $rows = $classLevels->map(fn (ClassLevel $classLevel): array => [
            $classLevel->classLevelId,
            $classLevel->classLevelName,
            $classLevel->description ?? '—',
        ])->all();
        $rows = $this->filterRows($rows, $request);

        return $this->tablePdf(
            'Listar Classes',
            $this->searchFilter($request),
            ['ID', 'Nome da Classe', 'Descrição'],
            $rows
        );
    }

    public function payments(Request $request): Response
    {
        $filters = $request->validate([
            'course_id' => ['nullable', 'integer', Rule::exists('courses', 'id')],
            'search' => ['nullable', 'string', 'max:255'],
        ]);
        $courseId = (string) ($filters['course_id'] ?? '');
        $search = trim($filters['search'] ?? '');
        $payments = app(PaymentController::class)
            ->paymentsQuery($courseId, $search)
            ->get();
        $rows = $payments->map(function (Payment $payment): array {
            $target = $payment->enrollment ?? $payment->registration;
            $amount = $payment->amount === null
                ? '—'
                : number_format((float) $payment->amount, 2, ',', '.').' Kz';

            return [
                $payment->receiptNumber() ?? '—',
                $payment->enrollment?->enrollmentCode ?? $payment->registration?->studentId ?? '—',
                $target?->fullName ?? '—',
                $payment->type ?? Payment::TYPE_INSCRIPTION,
                filled($payment->method) ? $payment->method : '—',
                $payment->paymentMonthLabel() ?? '—',
                $amount,
                ($payment->paidAt ?? $payment->created_at)?->format('d/m/Y') ?? '—',
            ];
        })->all();
        $filtersApplied = ['Pagamento' => 'Pagos'];
        if ($courseId !== '') {
            $filtersApplied['Curso'] = Course::find($courseId)?->courseName ?? $courseId;
        }
        if ($search !== '') {
            $filtersApplied['Pesquisa'] = $search;
        }

        return $this->tablePdf(
            'Pagamentos',
            $filtersApplied,
            ['N.º do recibo', 'Código', 'Nome', 'Tipo', 'Método de pagamento', 'Mês', 'Valor', 'Data'],
            $rows,
            true
        );
    }

    public function rooms(Request $request): Response
    {
        $rooms = app(RoomController::class)->index()->getData()['rooms'];
        $rows = $rooms->map(fn (Room $room): array => [
            $room->designation,
            $room->capacity,
        ])->all();
        $rows = $this->filterRows($rows, $request);

        return $this->tablePdf(
            'Listar Salas',
            $this->searchFilter($request),
            ['Designação', 'Capacidade'],
            $rows
        );
    }

    public function enrollments(Request $request): Response
    {
        $filters = $request->validate([
            'status' => ['nullable', 'string', 'max:255'],
            'paymentStatus' => ['nullable', 'string', Rule::in(['pago', 'naoPago'])],
            'course_id' => ['nullable', 'integer', Rule::exists('courses', 'id')],
            'search' => ['nullable', 'string', 'max:255'],
        ]);
        $status = strtolower($filters['status'] ?? '');
        $paymentStatus = $filters['paymentStatus'] ?? '';
        $courseId = isset($filters['course_id']) ? (string) $filters['course_id'] : null;
        $search = trim($filters['search'] ?? '');
        $enrollments = app(EnrollmentController::class)
            ->enrollmentsQuery($status, $paymentStatus, $courseId, $search)
            ->get();
        $rows = $enrollments->values()->map(function (Enrollment $enrollment, int $index): array {
            $statusLabel = match (strtolower((string) $enrollment->status)) {
                Enrollment::PENDING_STATUS => 'Pendente',
                'aprovado' => 'Aprovado',
                default => $enrollment->status,
            };
            $paymentLabel = $enrollment->payment?->status === 'pago' ? 'Pago' : 'Não pago';

            return [
                $index + 1,
                $enrollment->enrollmentCode ?? '—',
                $enrollment->fullName ?? '—',
                $enrollment->phone ?? '—',
                $enrollment->idCard ?: '—',
                $enrollment->created_at?->format('d/m/Y H:i') ?? '—',
                $statusLabel,
                $paymentLabel,
            ];
        })->all();
        $filtersApplied = [];
        if ($courseId !== null) {
            $filtersApplied['Curso'] = Course::find($courseId)?->courseName ?? $courseId;
        }
        if ($status !== '') {
            $filtersApplied['Estado da inscrição'] = ucfirst($status);
        }
        if ($paymentStatus !== '') {
            $filtersApplied['Pagamento'] = $paymentStatus === 'pago' ? 'Pago' : 'Não pago';
        }
        if ($search !== '') {
            $filtersApplied['Pesquisa'] = $search;
        }

        return $this->tablePdf(
            'Candidaturas submetidas',
            $filtersApplied,
            [
                'N.º',
                'Código de inscrição',
                'Candidato',
                'Telefone',
                'Número do Bilhete',
                'Data da candidatura',
                'Estado',
                'Pagamento',
            ],
            $rows,
            true
        );
    }

    /**
     * @param  array<string, string>  $filters
     * @param  array<int, string>  $columns
     * @param  array<int, array<int, string|int|float|null>>  $rows
     */
    private function tablePdf(
        string $title,
        array $filters,
        array $columns,
        array $rows,
        bool $landscape = false
    ): Response {
        $pdf = Pdf::loadView('pdf.table', [
            'title' => $title,
            'filters' => $filters,
            'columns' => $columns,
            'rows' => $rows,
            'total' => count($rows),
            'issuedAt' => now()->format('d/m/Y H:i'),
        ])->setPaper('A4', $landscape || count($columns) > 5 ? 'landscape' : 'portrait');

        return $pdf->stream(Str::slug($title).'.pdf');
    }

    /**
     * @param  array<int, array<int, string|int|float|null>>  $rows
     * @return array<int, array<int, string|int|float|null>>
     */
    private function filterRows(array $rows, Request $request): array
    {
        $search = $this->validatedSearch($request);
        if ($search === '') {
            return $rows;
        }

        $needle = Str::lower($search);

        return array_values(array_filter($rows, static function (array $row) use ($needle): bool {
            $rowText = Str::lower(implode(' ', array_map(
                static fn (string|int|float|null $value): string => (string) $value,
                $row
            )));

            return str_contains($rowText, $needle);
        }));
    }

    private function validatedSearch(Request $request): string
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        return $filters['search'] ?? '';
    }

    /**
     * @return array<string, string>
     */
    private function searchFilter(Request $request): array
    {
        $search = $this->validatedSearch($request);

        return $search === '' ? [] : ['Pesquisa' => $search];
    }

    private function formatGrade(float|int|string $grade): string
    {
        return number_format((float) $grade, 2, ',', '.');
    }
}
