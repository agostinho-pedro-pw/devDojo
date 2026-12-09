<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Registration;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
<<<<<<< HEAD
use Illuminate\Support\Str;
=======
use Illuminate\Validation\Rule;
>>>>>>> 5cdc36a (Agent host session 147126e1-d90a-430b-986f-5da98dcceffe - baseline checkpoint)

class RegistrationController extends Controller
{
    // Lista as matrículas.
    public function index()
    {
        $registrations = Registration::with([
            'department',
            'course',
            'schoolClass',
            'academicYear',
        ])
            ->orderBy('id')
            ->get();

        $courseNames = $registrations
            ->pluck('course.courseName')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        return view('admin.students.list.index', [
            'registrations' => $registrations,
            'courseNames' => $courseNames,
        ]);
    }

    // Abre o formulário para criar uma matrícula.
<<<<<<< HEAD
    public function create(?Enrollment $enrollment = null)
    {
        $enrollment?->load('course.department');

        $studentId = $this->generateStudentId();
        $studentIdToken = (string) Str::uuid();

        $pendingStudentIds = session()->get('registration_student_ids', []);
        $pendingStudentIds = is_array($pendingStudentIds) ? $pendingStudentIds : [];
        $pendingStudentIds[$studentIdToken] = $studentId;

        session()->put('registration_student_ids', $pendingStudentIds);

        return view('admin.students.create.index', [
            'enrollment' => $enrollment,
            'studentId' => $studentId,
            'studentIdToken' => $studentIdToken,
            'courses' => Course::orderBy('courseName')->get(),
            'schoolClasses' => SchoolClass::with(['course', 'room'])
                ->orderBy('className')
                ->get(),
            'academicYears' => AcademicYear::orderBy('start_date', 'desc')->get(),
            'selectedCourseId' => $enrollment?->course_id,
=======
    public function create(Request $request)
    {
        // Buscar a candidatura pelo ID e confirmar que foi aceite.
        $enrollment = Enrollment::where('id', $request->query('enrollment'))
            ->where('status', 'aceite')
            ->firstOrFail();

        // Carregar o curso para mostrar os dados da candidatura.
        $enrollment->load('course');

        // Buscar as turmas disponíveis.
        $schoolClasses = SchoolClass::with(['course', 'room'])
            ->orderBy('className')
            ->get();

        // Buscar os anos letivos disponíveis.
        $academicYears = AcademicYear::orderBy('start_date', 'desc')->get();

        // Guardar o curso escolhido na candidatura.
        $selectedCourseId = $enrollment->course_id;

        return view('admin.students.create.index', [
            'enrollment' => $enrollment,
            'selectedCourseId' => $selectedCourseId,
            'schoolClasses' => $schoolClasses,
            'academicYears' => $academicYears,
>>>>>>> 5cdc36a (Agent host session 147126e1-d90a-430b-986f-5da98dcceffe - baseline checkpoint)
        ]);
    }

    // Guarda uma matrícula.
    public function store(Request $request)
    {
<<<<<<< HEAD
        $pendingStudentIds = $request->session()->get('registration_student_ids', []);
        $studentIdToken = $request->input('studentIdToken');
        $studentId = null;

        if (
            is_array($pendingStudentIds)
            && is_string($studentIdToken)
            && isset($pendingStudentIds[$studentIdToken])
        ) {
            $studentId = $pendingStudentIds[$studentIdToken];

            unset($pendingStudentIds[$studentIdToken]);
            $request->session()->put('registration_student_ids', $pendingStudentIds);
        }

        if (
            ! is_string($studentId)
            || Registration::withTrashed()->where('studentId', $studentId)->exists()
        ) {
            $studentId = $this->generateStudentId();
        }

        Registration::create(array_merge(
            $request->only([
                'fullName',
                'academicYearId',
                'dateOfBirth',
                'phone',
                'email',
                'gender',
                'courseId',
                'schoolClassId',
                'period',
            ]),
            [
                'studentId' => $studentId,
            ]
        ));

        return redirect()
            ->route('allStudents')
=======
        // Validar a candidatura aceite, a turma, o ano letivo e o turno.
        $data = $request->validate([
            'enrollment' => [
                'required',
                'integer',
                Rule::exists('enrollments', 'id')->where('status', 'aceite'),
            ],
            'schoolClassId' => 'required|integer|exists:school_classes,id',
            'academicYearId' => 'required|integer|exists:academic_years,id',
            'period' => 'required|in:manha,tarde,noite',
        ]);

        // Buscar a candidatura que será matriculada.
        $enrollment = Enrollment::where('id', $data['enrollment'])
            ->where('status', 'aceite')
            ->firstOrFail();

        // Criar o registo do estudante com os dados da candidatura.
        Registration::create([
            'fullName' => $enrollment->fullName,
            'studentId' => $this->generateStudentId(),
            'academicYearId' => $data['academicYearId'],
            'dateOfBirth' => $enrollment->dateOfBirth,
            'phone' => $enrollment->phone,
            'email' => $enrollment->email,
            'gender' => $enrollment->gender,
            'courseId' => $enrollment->course_id,
            'schoolClassId' => $data['schoolClassId'],
            'period' => $data['period'],
        ]);

        // Marcar a candidatura como matriculada.
        $enrollment->update([
            'status' => 'matriculado',
        ]);

        return redirect()
            ->route('registrations.index')
>>>>>>> 5cdc36a (Agent host session 147126e1-d90a-430b-986f-5da98dcceffe - baseline checkpoint)
            ->with('success', 'Matrícula criada com sucesso.');
    }

    // Mostra uma matrícula.
    public function show(Registration $registration)
    {
        $registration->load([
            'department',
            'course',
            'schoolClass',
            'academicYear',
        ]);

        return view('admin.students.show.index', compact('registration'));
    }

    // Abre o formulário para editar uma matrícula.
    public function edit(Registration $registration)
    {
        $registration->load([
            'department',
            'course',
            'schoolClass',
            'academicYear',
        ]);

        return view('admin.students.edit.index', [
            'enrollment' => $registration,
            'courses' => Course::with('department')->orderBy('courseName')->get(),
            'schoolClasses' => SchoolClass::with(['course', 'room'])
                ->orderBy('className')
                ->get(),
            'academicYears' => AcademicYear::orderBy('start_date', 'desc')->get(),
        ]);
    }

    // Atualiza uma matrícula.
    public function update(Request $request, Registration $registration)
    {
        $registration->update($request->only([
            'fullName',
            'studentId',
            'academicYearId',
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
            ->route('allStudents')
            ->with('success', 'Matrícula atualizada com sucesso.');
    }

    // Elimina uma matrícula.
    public function destroy(Registration $registration)
    {
        $registration->delete();

        return redirect()
            ->route('allStudents')
            ->with('success', 'Matrícula eliminada com sucesso.');
    }

    // Gera um número de estudante único no formato AL-XXXAA.
    private function generateStudentId(): string
    {
        $year = now()->format('y');

        do {
            $studentId = sprintf('%03d%s', random_int(0, 999), $year);

            $alreadyExists = Registration::withTrashed()
                ->where('studentId', $studentId)
                ->exists();
        } while ($alreadyExists);

        return $studentId;
    }
}
