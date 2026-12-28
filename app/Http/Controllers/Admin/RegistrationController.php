<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Registration;
use App\Models\SchoolClass;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class RegistrationController extends Controller
{
    // Lista todas as matrículas
    public function index()
    {
        $registrations = Registration::with(['course', 'schoolClass.room'])
            ->orderBy('id')
            ->get();

        // Cursos disponíveis para o filtro
        $courseNames = Course::orderBy('courseName')->pluck('courseName');

        return view('admin.students.list.index', compact('registrations', 'courseNames'));
    }

    // Abre o formulário de matrícula
    public function create(Request $request)
    {
        $enrollmentSearchMessage = null;
        $enrollment = null;

        if ($request->filled('enrollmentCode')) {
            $request->validate([
                'enrollmentCode' => 'required|string|max:30',
            ]);
        }

        // Mostra apenas candidaturas aprovadas, pagas e sem matrícula ativa.
        $eligibleEnrollments = Enrollment::with(['course', 'course2', 'course3'])
            ->where('status', Enrollment::APPROVED_STATUS)
            ->whereHas('payment', function ($query) {
                $query->where('status', 'pago');
            })
            ->whereNotExists(function ($query) {
                $query->selectRaw('1')
                    ->from('registrations')
                    ->whereColumn('registrations.idCard', 'enrollments.idCard')
                    ->whereNull('registrations.deleted_at');
            })
            ->orderBy('enrollmentCode')
            ->get();

        if ($request->filled('enrollmentCode')) {
            $value = strtoupper(trim($request->enrollmentCode));

            $enrollment = $eligibleEnrollments->first(function (Enrollment $candidate) use ($value) {
                return strtoupper($candidate->enrollmentCode ?? '') === $value
                    || strtoupper($candidate->idCard ?? '') === $value;
            });

            if (! $enrollment) {
                $enrollmentSearchMessage = 'Candidatura ainda não aprovada';
            }
        }

        $enrollment?->load(['course', 'course2', 'course3']);

        // Cursos escolhidos pelo candidato
        $enrollmentCourses = collect([
            $enrollment?->course,
            $enrollment?->course2,
            $enrollment?->course3,
        ])->filter()->unique('id')->values();

        // Reserva o número de estudante
        $studentId = $this->generateStudentId();
        $studentIdToken = (string) Str::uuid();

        session()->put("registration_student_ids.$studentIdToken", $studentId);

        $academicYearId = AcademicYear::query()
            ->where('designation', '2026/2027')
            ->value('id');

        $schoolClasses = $academicYearId
            ? SchoolClass::query()
                ->with('room')
                ->withCount(['registrations as registered_count' => function ($query) use ($academicYearId) {
                    $query->where('academic_year_id', $academicYearId);
                }])
                ->where('academic_year_id', $academicYearId)
                ->orderBy('className')
                ->get()
            : collect();

        return view('admin.students.create.index', [
            'enrollment' => $enrollment,
            'enrollmentSearchMessage' => $enrollmentSearchMessage,
            'eligibleEnrollments' => $eligibleEnrollments,
            'enrollmentCourses' => $enrollmentCourses,
            'studentId' => $studentId,
            'studentIdToken' => $studentIdToken,
            'schoolClasses' => $schoolClasses,
            'courses' => Course::orderBy('courseName')->get(),
            'selectedCourseId' => $enrollmentCourses->count() === 1
                ? $enrollmentCourses->first()->id
                : '',
        ]);
    }

    // Guarda uma nova matrícula
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'fullName' => ['required_without:enrollment', 'string', 'max:255'],
            'email' => ['required_without:enrollment', 'email', 'max:255'],
            'courseId' => 'required|exists:courses,id',
            'schoolClassId' => ['required', 'integer', Rule::exists('school_classes', 'id')],
            'observation' => ['nullable', 'string'],
            // Aceita imagens sem restringir a extensão do ficheiro.
            'photo' => 'nullable|image|max:2048',
            'fatherName' => ['nullable', 'string', 'max:255'],
            'motherName' => ['nullable', 'string', 'max:255'],
            'guardianPhone' => ['nullable', 'string', 'max:30'],
        ]);

        return DB::transaction(function () use ($request) {

            // Verifica se a matrícula veio de uma candidatura
            if ($request->filled('enrollment')) {
                $enrollment = Enrollment::whereKey($request->enrollment)
                    ->lockForUpdate()
                    ->firstOrFail();

                $hasRegistration = $enrollment->idCard !== null
                    && Registration::where('idCard', $enrollment->idCard)->exists();

                if (
                    $enrollment->status !== Enrollment::APPROVED_STATUS
                    || $enrollment->payment?->status !== 'pago'
                    || $hasRegistration
                ) {
                    throw ValidationException::withMessages([
                        'enrollment' => 'Candidatura ainda não aprovada',
                    ]);
                }

                return $this->storeFromEnrollment($request, $enrollment);
            }

            return $this->storeDirect($request);
        });
    }

    // Mostra os dados de uma matrícula
    public function show(Registration $registration)
    {
        $registration->load(['course', 'schoolClass.room']);

        return view('admin.students.show.index', compact('registration'));
    }

    // Carrega os dados académicos necessários e prepara a ficha do estudante em PDF.
    public function report(Registration $registration): Response
    {
        // Carrega o curso, a turma e a sala, se estiverem associados.
        $registration->load(['course', 'schoolClass.room']);

        // Gera o PDF A4 a partir da view da ficha do estudante.
        $pdf = Pdf::loadView('admin.students.report.index', [
            'registration' => $registration,
            'issuedAt' => now(),
        ])->setPaper('A4', 'portrait');

        // Devolve o PDF para transferência com o número do estudante no nome.
        return $pdf->download('ficha-'.$registration->studentId.'.pdf');
    }

    // Abre o formulário de edição
    public function edit(Registration $registration)
    {
        $registration->load(['course', 'schoolClass']);

        return view('admin.students.edit.index', [
            'enrollment' => $registration,
            'courses' => Course::orderBy('courseName')->get(),
            'schoolClasses' => $this->schoolClasses(),
        ]);
    }

    // Atualiza uma matrícula
    public function update(Request $request, Registration $registration)
    {
        $validated = $request->validate([
            'gender' => ['required', Rule::in(array_keys(Registration::GENDERS))],
            'period' => ['required', Rule::in(array_keys(Registration::SHIFTS))],
            'courseId' => ['required', 'integer', Rule::exists('courses', 'id')],
            'schoolClassId' => [
                'required',
                'integer',
                Rule::exists('school_classes', 'id')
                    ->where('academic_year_id', $registration->academic_year_id)
                    ->where('course_id', $request->input('courseId'))
                    ->where('period', $request->input('period')),
            ],
            'observation' => ['nullable', 'string'],
            // Aceita imagens sem restringir a extensão do ficheiro.
            'photo' => 'nullable|image|max:2048',
            'fatherName' => ['nullable', 'string', 'max:255'],
            'motherName' => ['nullable', 'string', 'max:255'],
            'guardianPhone' => ['nullable', 'string', 'max:30'],
        ]);

        DB::transaction(function () use ($request, $registration, $validated): void {
            $schoolClass = SchoolClass::query()->findOrFail($validated['schoolClassId']);
            $schoolClass->assignRegistration($registration);

            $registration->update($request->only([
                'fullName',
                'studentId',
                'dateOfBirth',
                'phone',
                'email',
                'gender',
            ]) + $this->registrationDetails($request));
        });

        return redirect()
            ->route('registrations.index')
            ->with('success', 'Matrícula atualizada com sucesso.');
    }

    // Elimina uma matrícula
    public function destroy(Registration $registration)
    {
        $registration->delete();

        return redirect()
            ->route('registrations.index')
            ->with('success', 'Matrícula eliminada com sucesso.');
    }

    // Cria uma matrícula a partir de uma candidatura
    private function storeFromEnrollment(Request $request, Enrollment $enrollment): RedirectResponse
    {
        $courseId = (int) $request->input('courseId');
        $enrollmentCourseIds = array_map('intval', array_filter([
            $enrollment->course_id,
            $enrollment->courseId2,
            $enrollment->courseId3,
        ]));

        if (! in_array($courseId, $enrollmentCourseIds, true)) {
            throw ValidationException::withMessages([
                'courseId' => 'O curso selecionado não pertence a esta candidatura.',
            ]);
        }

        $schoolClass = $this->findAvailableSchoolClass(
            $courseId,
            (int) $request->input('schoolClassId')
        );

        if (! $schoolClass) {
            throw ValidationException::withMessages([
                'schoolClassId' => 'A turma selecionada é inválida ou não tem vagas disponíveis.',
            ]);
        }

        // Cria a matrícula com os dados da candidatura
        $registration = Registration::create(
            $enrollment->only([
                'fullName',
                'dateOfBirth',
                'idCard',
                'phone',
                'email',
                'gender',
            ]) + [
                'courseId' => $schoolClass->course_id,
                'schoolClassId' => $schoolClass->id,
                'academic_year_id' => $schoolClass->academic_year_id,
                'period' => $schoolClass->period,
                'studentId' => $this->generateStudentId(),
            ] + $this->registrationDetails($request)
        );

        $this->createStudentAccount($registration, $enrollment->email);

        // Atualiza o estado da candidatura
        $enrollment->update(['status' => Enrollment::ACCEPTED_STATUS]);

        return redirect()
            ->route('registrations.index')
            ->with('success', 'Estudante criado com sucesso. Candidatura aceite.');
    }

    // Cria uma matrícula diretamente pelo formulário
    private function storeDirect(Request $request): RedirectResponse
    {
        $schoolClass = $this->findAvailableSchoolClass(
            (int) $request->input('courseId'),
            (int) $request->input('schoolClassId')
        );

        if (! $schoolClass) {
            throw ValidationException::withMessages([
                'schoolClassId' => 'A turma selecionada é inválida ou não tem vagas disponíveis.',
            ]);
        }

        $token = $request->input('studentIdToken');

        // Recupera o número reservado na sessão
        $studentId = session()->pull("registration_student_ids.$token");

        // Gera outro número caso o anterior não esteja disponível
        if (! $studentId || Registration::withTrashed()->where('studentId', $studentId)->exists()) {
            $studentId = $this->generateStudentId();
        }

        $registration = Registration::create(
            $request->only([
                'fullName',
                'academicYearId',
                'dateOfBirth',
                'idCard',
                'phone',
                'email',
                'gender',
            ]) + $this->registrationDetails($request) + [
                'courseId' => $schoolClass->course_id,
                'studentId' => $studentId,
                'schoolClassId' => $schoolClass->id,
                'academic_year_id' => $schoolClass->academic_year_id,
                'period' => $schoolClass->period,
            ]
        );

        $this->createStudentAccount($registration, $registration->email);

        return redirect()
            ->route('registrations.index')
            ->with('success', 'Matrícula criada com sucesso.');
    }

    // Liga a matrícula a uma conta que só pode consultar o portal do aluno.
    private function createStudentAccount(Registration $registration, ?string $email): void
    {
        $email = Str::lower(trim((string) $email));

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw ValidationException::withMessages([
                'email' => 'O email do aluno é obrigatório e deve ser válido.',
            ]);
        }

        if (User::query()->whereRaw('LOWER(username) = ?', [$email])->exists()) {
            throw ValidationException::withMessages([
                'email' => 'Este email já está associado a outra conta.',
            ]);
        }

        $user = User::create([
            'name' => $registration->fullName ?: Str::before($email, '@'),
            'username' => $email,
            'role' => 'aluno',
            'password' => 'Aluno@2026',
        ]);

        $registration->update([
            'email' => $email,
            'user_id' => $user->id,
        ]);
    }

    // Lista as turmas com os respetivos cursos e salas
    private function schoolClasses()
    {
        return SchoolClass::with(['course', 'room'])
            ->orderBy('className')
            ->get();
    }

    private function findAvailableSchoolClass(
        int $courseId,
        int $schoolClassId
    ): ?SchoolClass {
        $academicYearId = AcademicYear::query()
            ->where('designation', '2026/2027')
            ->value('id');

        if (! $academicYearId) {
            return null;
        }

        $schoolClass = SchoolClass::query()
            ->with('room')
            ->whereKey($schoolClassId)
            ->where('course_id', $courseId)
            ->where('academic_year_id', $academicYearId)
            ->lockForUpdate()
            ->first();

        if (! $schoolClass) {
            return null;
        }

        $capacity = (int) ($schoolClass->room?->capacity ?? 0);
        $registered = $schoolClass->registrations()
            ->where('academic_year_id', $academicYearId)
            ->count();

        return $capacity > $registered ? $schoolClass : null;
    }

    // Guarda os dados complementares e a fotografia, se tiver sido enviada.
    private function registrationDetails(Request $request): array
    {
        $details = $request->only([
            'observation',
            'fatherName',
            'motherName',
            'guardianPhone',
        ]);

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('registrations/photos', 'public');

            if ($photoPath === false) {
                throw new RuntimeException('Não foi possível guardar a fotografia.');
            }

            $details['photoPath'] = $photoPath;
        }

        return $details;
    }

    // Gera o número de estudante
    private function generateStudentId(): string
    {
        return Registration::nextStudentId();
    }
}
