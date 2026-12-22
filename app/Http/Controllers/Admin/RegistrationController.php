<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Registration;
use App\Models\SchoolClass;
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
    public function create(Request $request, ?Enrollment $enrollment = null)
    {
        $enrollmentSearchMessage = null;

        // Pesquisa uma candidatura pelo código ou pelo BI
        if ($request->filled('enrollmentCode')) {
            $request->validate([
                'enrollmentCode' => 'required|string|max:20',
            ]);

            $value = strtoupper(ltrim(trim($request->enrollmentCode), '#'));

            $enrollment = Enrollment::where(function ($query) use ($value) {
                $query->where('enrollmentCode', 'like', '%' . $value)
                    ->orWhere('idCard', $value);
            })
                ->where('status', Enrollment::APPROVED_STATUS)
                ->latest()
                ->first();

            if (!$enrollment) {
                $enrollmentSearchMessage = 'Não foi encontrada uma candidatura aprovada com este código.';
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

        return view('admin.students.create.index', [
            'enrollment' => $enrollment,
            'enrollmentSearchMessage' => $enrollmentSearchMessage,
            'enrollmentCourses' => $enrollmentCourses,
            'studentId' => $studentId,
            'studentIdToken' => $studentIdToken,
            'courses' => Course::orderBy('courseName')->get(),
            'schoolClasses' => SchoolClass::select('id', 'className', 'course_id')
                ->orderBy('className')
                ->get(),
            'academicYears' => AcademicYear::orderBy('id')->get(),
            'selectedCourseId' => $enrollmentCourses->count() === 1
                ? $enrollmentCourses->first()->id
                : '',
        ]);
    }

    // Guarda uma nova matrícula
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'courseId' => 'required|exists:courses,id',
            'schoolClassId' => [
                'required',
                Rule::exists('school_classes', 'id')
                    ->where('course_id', $request->courseId),
            ],
            'observation' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'fatherName' => ['nullable', 'string', 'max:255'],
            'motherName' => ['nullable', 'string', 'max:255'],
            'guardianPhone' => ['nullable', 'string', 'max:30'],
        ], [
            'schoolClassId.exists' => 'A turma selecionada não pertence ao curso escolhido.',
        ]);

        return DB::transaction(function () use ($request) {

            // Verifica se a matrícula veio de uma candidatura
            if ($request->filled('enrollment')) {
                $enrollment = Enrollment::whereKey($request->enrollment)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Impede a matrícula enquanto o pagamento da inscrição estiver pendente.
                if ($enrollment->payment?->status !== 'pago') {
                    throw ValidationException::withMessages([
                        'enrollment' => 'O pagamento deve estar pago antes de aceitar a inscrição.',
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
        $request->validate([
            'gender' => ['required', Rule::in(array_keys(Registration::GENDERS))],
            'period' => ['required', Rule::in(array_keys(Registration::SHIFTS))],
            'observation' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'fatherName' => ['nullable', 'string', 'max:255'],
            'motherName' => ['nullable', 'string', 'max:255'],
            'guardianPhone' => ['nullable', 'string', 'max:30'],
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
        ]) + $this->registrationDetails($request));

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
        // Só permite criar a matrícula a partir de uma candidatura aprovada.
        if ($enrollment->status !== Enrollment::APPROVED_STATUS) {
            throw ValidationException::withMessages([
                'enrollment' => 'Esta candidatura já foi processada.',
            ]);
        }

        // Verifica se a candidatura tem algum curso
        if (!$enrollment->course_id && !$enrollment->courseId2 && !$enrollment->courseId3) {
            throw ValidationException::withMessages([
                'courseId' => 'Esta candidatura não tem cursos associados.',
            ]);
        }

        // Cria a matrícula com os dados da candidatura
        Registration::create(
            $enrollment->only([
                'fullName',
                'dateOfBirth',
                'idCard',
                'phone',
                'email',
                'gender',
            ]) + [
                'courseId' => $request->courseId,
                'schoolClassId' => $request->schoolClassId,
                'period' => $request->period,
                'studentId' => $this->generateStudentId(),
            ] + $this->registrationDetails($request)
        );

        // Atualiza o estado da candidatura
        $enrollment->update(['status' => Enrollment::ACCEPTED_STATUS]);

        return redirect()
            ->route('registrations.index')
            ->with('success', 'Estudante criado com sucesso. Candidatura aceite.');
    }

    // Cria uma matrícula diretamente pelo formulário
    private function storeDirect(Request $request)
    {
        $token = $request->input('studentIdToken');

        // Recupera o número reservado na sessão
        $studentId = session()->pull("registration_student_ids.$token");

        // Gera outro número caso o anterior não esteja disponível
        if (!$studentId || Registration::withTrashed()->where('studentId', $studentId)->exists()) {
            $studentId = $this->generateStudentId();
        }

        Registration::create(
            $request->only([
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
            ]) + $this->registrationDetails($request) + ['studentId' => $studentId]
        );

        return redirect()
            ->route('registrations.index')
            ->with('success', 'Matrícula criada com sucesso.');
    }

    // Lista as turmas com os respetivos cursos e salas
    private function schoolClasses()
    {
        return SchoolClass::with(['course', 'room'])
            ->orderBy('className')
            ->get();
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
        $number = 111 + Registration::withTrashed()->count();

        return sprintf('AL-%03d%s', $number, now()->format('y'));
    }
}
