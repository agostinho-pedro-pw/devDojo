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
        ])->orderBy('id')->get();

        return view('admin.students.all-students.index', compact('registrations'));
    }

    // Abre o formulário para criar uma matrícula.
    public function create(?Enrollment $enrollment = null)
    {
        $enrollment?->load('course.department');

        return view('admin.students.add-student.index', [
            'enrollment' => $enrollment,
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
        Registration::create($request->only([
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

        return view('admin.students.student-profile.index', compact('registration'));
    }

    // Abre o formulário para editar uma matrícula.
    public function edit(Registration $registration)
    {
        return view('admin.students.edit-student.index', compact('registration'));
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
}
