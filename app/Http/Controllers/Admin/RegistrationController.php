<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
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
    // Lista as matrículas
    public function index()
    {
        $registrations = Registration::with(['course', 'schoolClass.room'])
            ->orderBy('id')
            ->get();

        // Nomes dos cursos (sem repetições e por ordem alfabética) para o filtro
        $courseNames = $registrations->pluck('course.courseName')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        return view('admin.students.list.index', compact('registrations', 'courseNames'));
    }

    // Abre o formulário de matrícula (com ou sem candidatura)
    public function create(Request $request, ?Enrollment $enrollment = null)
    {
        $enrollmentSearchMessage = null;

        // Pesquisa uma candidatura pendente pelo código ou pelo bilhete
        if ($request->has('enrollmentCode')) {
            $request->validate([
                'enrollmentCode' => ['required', 'string', 'max:20'],
            ]);

            $valor = trim($request->enrollmentCode);
            $valor = ltrim($valor, '#');
            $valor = strtoupper($valor);

            $enrollment = Enrollment::where(function ($query) use ($valor) {
                $query->where('enrollmentCode', 'like', '%'.$valor)
                    ->orWhere('idCard', $valor);
            })
                ->whereIn('status', Enrollment::PENDING_STATUSES)
                ->latest()
                ->first();

            if (! $enrollment) {
                $enrollmentSearchMessage = 'Não foi encontrada uma candidatura pendente com este código.';
            }
        }

        $enrollment?->load(['course', 'course2', 'course3']);

        // Cursos escolhidos na candidatura (até 3)
        $enrollmentCourses = collect([
            $enrollment?->course,
            $enrollment?->course2,
            $enrollment?->course3,
        ])->filter()->unique('id')->values();

        // Reserva o número de estudante na sessão, identificado por um token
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
            'schoolClasses' => SchoolClass::query()
                ->select('id', 'className', 'course_id')
                ->orderBy('className')
                ->get(),
            'academicYears' => AcademicYear::orderBy('id')->get(),
            // Se houver só um curso, já vem selecionado
            'selectedCourseId' => $enrollmentCourses->count() === 1
                ? $enrollmentCourses->first()->id
                : '',
        ]);
    }

    // Guarda uma matrícula
    public function store(Request $request)
    {
        $request->validate([
            'courseId' => ['required', 'exists:courses,id'],
            'schoolClassId' => [
                'required',
                Rule::exists('school_classes', 'id')
                    ->where('course_id', $request->input('courseId')),
            ],
        ], [
            'schoolClassId.exists' => 'A turma selecionada não pertence ao curso escolhido.',
        ]);

        // Transação: se algo falhar, nada é gravado
        return DB::transaction(function () use ($request) {
            // Veio de uma candidatura? Usa os dados dela. Senão, usa o formulário.
            if ($request->filled('enrollment')) {
                return $this->storeFromEnrollment($request);
            }

            return $this->storeDirect($request);
        });
    }

    // Mostra uma matrícula
    public function show(Registration $registration)
    {
        $registration->load(['course', 'schoolClass.room']);

        return view('admin.students.show.index', compact('registration'));
    }

    // Abre o formulário de edição
    public function edit(Registration $registration)
    {
        $registration->load(['course', 'schoolClass']);

        return view('admin.students.edit.index', [
            'enrollment' => $registration, // a view usa o nome "enrollment"
            'courses' => Course::orderBy('courseName')->get(),
            'schoolClasses' => $this->schoolClasses(),
        ]);
    }

    // Atualiza uma matrícula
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
            ->route('registrations.', $registration)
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

    // Cria a matrícula a partir de uma candidatura pendente
    private function storeFromEnrollment(Request $request)
    {
        // Bloqueia o registo para não ser processado duas vezes ao mesmo tempo
        $enrollment = Enrollment::whereKey($request->enrollment)
            ->lockForUpdate()
            ->firstOrFail();

        // Só candidaturas pendentes podem ser aceites
        if (! in_array($enrollment->status, Enrollment::PENDING_STATUSES, true)) {
            throw ValidationException::withMessages([
                'enrollment' => 'Esta candidatura já foi processada.',
            ]);
        }

        // A candidatura tem de ter pelo menos um curso
        if (! $enrollment->course_id && ! $enrollment->courseId2 && ! $enrollment->courseId3) {
            throw ValidationException::withMessages([
                'courseId' => 'Esta candidatura não tem cursos associados.',
            ]);
        }

        // Dados pessoais vêm da candidatura; curso, turma e turno vêm do formulário
        Registration::create(
            $enrollment->only(['fullName', 'dateOfBirth', 'idCard', 'phone', 'email', 'gender'])
                + $request->only(['courseId', 'schoolClassId', 'period'])
                + ['studentId' => $this->generateStudentId()]
        );

        // A candidatura passa a aceite
        $enrollment->update(['status' => Enrollment::ACCEPTED_STATUS]);

        return redirect()
            ->route('enrollments.index')
            ->with('success', 'Estudante criado com sucesso. Candidatura aceite.');
    }

    // Cria a matrícula com os dados do formulário
    private function storeDirect(Request $request)
    {
        // Recupera (e remove da sessão) o número mostrado no formulário
        $token = (string) $request->input('studentIdToken');
        $studentId = $request->session()->pull("registration_student_ids.$token");

        // Gera outro se não existir ou já estiver em uso
        if (! $studentId || Registration::withTrashed()->where('studentId', $studentId)->exists()) {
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

    // Turmas com curso e sala (usado no create e no edit)
    private function schoolClasses()
    {
        return SchoolClass::with(['course', 'room'])->orderBy('className')->get();
    }

    // Número de estudante, ex.: AL-11126 (sequência + ano)
    private function generateStudentId(): string
    {
        $number = 111 + Registration::withTrashed()->count();

        return sprintf('AL-%03d%s', $number, now()->format('y'));
    }
}
