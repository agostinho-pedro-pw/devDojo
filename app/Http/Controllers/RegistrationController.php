<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Registration;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class RegistrationController extends Controller
{
    // Lista as matrículas.
    public function index()
    {
        $registrations = Registration::with(['course', 'schoolClass.room'])
            ->orderBy('id')
            ->get();

        // Nomes dos cursos, sem repetições, em ordem alfabética.
        $courseNames = $registrations->pluck('course.courseName')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        return view('admin.students.list.index', compact('registrations', 'courseNames'));
    }

    // Abre o formulário de matrícula (com ou sem candidatura).
    public function create(Request $request, ?Enrollment $enrollment = null)
    {
        $enrollmentSearchMessage = null;

        // Pesquisa uma candidatura pendente pelo código.
        if ($request->has('enrollmentCode')) {
            $search = $request->validate([
                'enrollmentCode' => ['required', 'string', 'max:20'],
            ]);

            $enrollment = Enrollment::where('enrollmentCode', $search['enrollmentCode'])
                ->whereIn('status', Enrollment::PENDING_STATUSES)
                ->first();

            if (! $enrollment) {
                $enrollmentSearchMessage = 'Não foi encontrada uma candidatura pendente com este código.';
            }
        }

        $enrollment?->load(['course', 'course2', 'course3']);

        // Cursos escolhidos na candidatura (até 3).
        $enrollmentCourses = collect([
            $enrollment?->course,
            $enrollment?->course2,
            $enrollment?->course3,
        ])->filter()->unique('id')->values();

        // Reserva o número de estudante na sessão, identificado por um token.
        $studentId = $this->generateStudentId();
        $studentIdToken = (string) Str::uuid();
        session()->put("registration_student_ids.$studentIdToken", $studentId);

        return view('admin.students.create.index', [
            'enrollment' => $enrollment,
            'enrollmentSearchMessage' => $enrollmentSearchMessage,
            'enrollmentCourses' => $enrollmentCourses,
            'studentId' => $studentId,
            'studentIdToken' => $studentIdToken,
            'courses' => Course::orderBy('courseName')->get(),
            'schoolClasses' => $this->schoolClasses(),
            'academicYears' => AcademicYear::orderBy('start_date', 'desc')->get(),
            // Se houver só um curso, já vem selecionado.
            'selectedCourseId' => $enrollmentCourses->count() === 1
                ? $enrollmentCourses->first()->id
                : '',
        ]);
    }

    // Guarda uma matrícula.
    public function store(Request $request)
    {
        $hasEnrollment = $request->filled('enrollment');

        // Regras comuns aos dois casos.
        $rules = [
            'schoolClassId' => 'required|integer|exists:school_classes,id',
            'period' => ['required', Rule::in(array_keys(Registration::SHIFTS))],
            'courseId' => ['required', 'integer'],
        ];

        if ($hasEnrollment) {
            // Com candidatura: os dados pessoais vêm dela.
            $rules['enrollment'] = ['required', 'integer', Rule::exists('enrollments', 'id')];
        } else {
            // Sem candidatura: os dados vêm do formulário.
            $rules['courseId'][] = 'exists:courses,id';
            $rules += [
                'fullName' => 'required|string|max:255',
                'dateOfBirth' => 'required|date',
                'idCard' => 'required|string|max:255',
                'phone' => 'required|string|max:30',
                'email' => 'required|email|max:255',
                'gender' => ['required', Rule::in(array_keys(Registration::GENDERS))],
            ];
        }

        $data = $request->validate($rules);

        // Transação: se algo falhar, nada é gravado.
        return DB::transaction(
            fn() => $hasEnrollment
                ? $this->storeFromEnrollment($request, $data)
                : $this->storeDirect($request)
        );
    }

    // Mostra uma matrícula.
    public function show(Registration $registration)
    {
        $registration->load(['course', 'schoolClass.room']);

        return view('admin.students.show.index', compact('registration'));
    }

    // Abre o formulário de edição.
    public function edit(Registration $registration)
    {
        $registration->load(['course', 'schoolClass']);

        return view('admin.students.edit.index', [
            'enrollment' => $registration, // a view usa o nome "enrollment"
            'courses' => Course::orderBy('courseName')->get(),
            'schoolClasses' => $this->schoolClasses(),
        ]);
    }

    // Atualiza uma matrícula.
    public function update(Request $request, Registration $registration)
    {
        $request->validate([
            'gender' => ['required', Rule::in(array_keys(Registration::GENDERS))],
            'period' => ['required', Rule::in(array_keys(Registration::SHIFTS))],
        ]);

        $registration->update($request->only([
            'fullName',
            'studentId',
            'dateOfBirth',
            'phone',
            'email',
            'gender',
            'courseId',
            'schoolClassId',
            'roomId',
            'period',
        ]));

        return redirect()
            ->route('registrations.edit', $registration)
            ->with('success', 'Matrícula atualizada com sucesso.');
    }

    // Elimina uma matrícula.
    public function destroy(Registration $registration)
    {
        $registration->delete();

        return redirect()
            ->route('registrations.index')
            ->with('success', 'Matrícula eliminada com sucesso.');
    }

    // Cria a matrícula a partir de uma candidatura pendente.
    private function storeFromEnrollment(Request $request, array $data)
    {
        // Bloqueia o registo para não ser processado duas vezes ao mesmo tempo.
        $enrollment = Enrollment::whereKey($data['enrollment'])
            ->lockForUpdate()
            ->firstOrFail();

        if (! in_array($enrollment->status, Enrollment::PENDING_STATUSES, true)) {
            throw ValidationException::withMessages([
                'enrollment' => 'Esta candidatura já foi processada.',
            ]);
        }

        $allowedCourses = array_filter([
            $enrollment->course_id,
            $enrollment->courseId2,
            $enrollment->courseId3,
        ]);

        if ($allowedCourses === []) {
            throw ValidationException::withMessages([
                'courseId' => 'Esta candidatura não tem cursos associados.',
            ]);
        }

        // O curso tem de ser um dos escolhidos na candidatura.
        $request->validate(['courseId' => Rule::in($allowedCourses)]);

        Registration::create($enrollment->only([
            'fullName',
            'dateOfBirth',
            'idCard',
            'phone',
            'email',
            'gender',
        ]) + [
            'studentId' => $this->generateStudentId(),
            'courseId' => $data['courseId'],
            'schoolClassId' => $data['schoolClassId'],
            'period' => $data['period'],
        ]);

        $enrollment->update(['status' => Enrollment::ACCEPTED_STATUS]);

        return redirect()
            ->route('enrollments.index')
            ->with('success', 'Estudante criado com sucesso. Candidatura aceite.');
    }

    // Cria a matrícula com os dados do formulário.
    private function storeDirect(Request $request)
    {
        // Recupera (e remove da sessão) o número mostrado no formulário.
        $token = $request->input('studentIdToken');
        $studentId = is_string($token)
            ? $request->session()->pull("registration_student_ids.$token")
            : null;

        // Gera outro se não existir ou já estiver em uso.
        if (
            ! is_string($studentId)
            || Registration::withTrashed()->where('studentId', $studentId)->exists()
        ) {
            $studentId = $this->generateStudentId();
        }

        Registration::create($request->only([
            'fullName',
            'academicYearId',
            'dateOfBirth',
            'idCard',
            'phone',
            'email',
            'gender',
            'courseId',
            'schoolClassId',
            'period',
        ]) + ['studentId' => $studentId]);

        return redirect()
            ->route('registrations.index')
            ->with('success', 'Matrícula criada com sucesso.');
    }

    // Turmas com curso e sala (usado no create e no edit).
    private function schoolClasses()
    {
        return SchoolClass::with(['course', 'room'])->orderBy('className')->get();
    }

    // Número de estudante, ex.: AL-11126 (sequência + ano).
    private function generateStudentId(): string
    {
        $number = 111 + Registration::withTrashed()->count();

        return sprintf('AL-%03d%s', $number, now()->format('y'));
    }
}
