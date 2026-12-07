<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Department;
use App\Models\Enrollment;
use App\Models\Registration;
use App\Models\Room;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RegistrationController extends Controller
{
    // Lista as matrículas.
    public function index()
    {
        $registrations = Registration::with([
            'department',
            'course',
            'schoolClass',
            'room',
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

        return view('admin.students.all-students.index', [
            'registrations' => $registrations,
            'courseNames' => $courseNames,
        ]);
    }

    // Abre o formulário para criar uma matrícula.
    public function create(?Enrollment $enrollment = null)
    {
        $enrollment?->load('course.department');

        $studentId = $this->generateStudentId();
        $studentIdToken = (string) Str::uuid();

        $pendingStudentIds = session()->get('registration_student_ids', []);
        $pendingStudentIds = is_array($pendingStudentIds) ? $pendingStudentIds : [];
        $pendingStudentIds[$studentIdToken] = $studentId;

        session()->put('registration_student_ids', $pendingStudentIds);

        return view('admin.students.add-student.index', [
            'enrollment' => $enrollment,
            'studentId' => $studentId,
            'studentIdToken' => $studentIdToken,
            'departments' => Department::orderBy('department_name')->get(),
            'courses' => Course::with('department')->orderBy('courseName')->get(),
            'schoolClasses' => SchoolClass::with(['course', 'room'])
                ->orderBy('className')
                ->get(),
            'rooms' => Room::orderBy('designation')->get(),
            'academicYears' => AcademicYear::orderBy('start_date', 'desc')->get(),
            'selectedDepartmentId' => $enrollment?->course?->department?->department_id,
            'selectedCourseId' => $enrollment?->course_id,
        ]);
    }

    // Guarda uma matrícula.
    public function store(Request $request)
    {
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
                'roomId',
                'period',
            ]),
            [
                'studentId' => $studentId,
            ]
        ));

        return redirect()
            ->route('all-students')
            ->with('success', 'Matrícula criada com sucesso.');
    }

    // Mostra uma matrícula.
    public function show(Registration $registration)
    {
        $registration->load([
            'department',
            'course',
            'schoolClass',
            'room',
            'academicYear',
        ]);

        return view(
            'admin.students.student-profile.index',
            compact('registration')
        );
    }

    // Abre o formulário para editar uma matrícula.
    public function edit(Registration $registration)
    {
        $registration->load([
            'department',
            'course',
            'schoolClass',
            'room',
            'academicYear',
        ]);

        return view('admin.students.edit-student.index', [
            'enrollment' => $registration,
            'departments' => Department::orderBy('department_name')->get(),
            'courses' => Course::with('department')->orderBy('courseName')->get(),
            'schoolClasses' => SchoolClass::with(['course', 'room'])
                ->orderBy('className')
                ->get(),
            'rooms' => Room::orderBy('designation')->get(),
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
            ->route('all-students')
            ->with('success', 'Matrícula atualizada com sucesso.');
    }

    // Elimina uma matrícula.
    public function destroy(Registration $registration)
    {
        $registration->delete();

        return redirect()
            ->route('all-students')
            ->with('success', 'Matrícula eliminada com sucesso.');
    }

    // Gera um número de estudante único no formato AL-XXXAA.
    private function generateStudentId(): string
    {
        $year = now()->format('y');

        do {
            $studentId = sprintf('AL-%03d%s', random_int(0, 999), $year);

            $alreadyExists = Registration::withTrashed()
                ->where('studentId', $studentId)
                ->exists();
        } while ($alreadyExists);

        return $studentId;
    }
}
