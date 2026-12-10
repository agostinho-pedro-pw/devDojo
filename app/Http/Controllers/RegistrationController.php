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

class RegistrationController extends Controller
{
    // Lista as matrículas.
    public function index()
    {
        $registrations = Registration::with([
            'course',
            'schoolClass.room',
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
    public function create(Request $request, ?Enrollment $enrollment = null)
    {
        if ($request->enrollment) {
            $enrollment = Enrollment::where('id', $request->enrollment)
                ->where('status', 'aceite')
                ->firstOrFail();
        }

        if ($enrollment) {
            $enrollment->load([
                'course',
                'course2',
                'course3',
            ]);
        }

        $enrollmentCourses = [];

        if ($enrollment?->course) {
            $enrollmentCourses[] = $enrollment->course;
        }

        if ($enrollment?->course2) {
            $enrollmentCourses[] = $enrollment->course2;
        }

        if ($enrollment?->course3) {
            $enrollmentCourses[] = $enrollment->course3;
        }

        $studentId = $this->generateStudentId();
        $studentIdToken = (string) Str::uuid();

        $pendingStudentIds = session()->get('registration_student_ids', []);
        $pendingStudentIds = is_array($pendingStudentIds)
            ? $pendingStudentIds
            : [];

        $pendingStudentIds[$studentIdToken] = $studentId;

        session()->put('registration_student_ids', $pendingStudentIds);

        $selectedCourseId = count($enrollmentCourses) === 1
            ? $enrollmentCourses[0]->id
            : ($enrollment?->course_id ?? '');

        return view('admin.students.create.index', [
            'enrollment' => $enrollment,
            'enrollmentCourses' => $enrollmentCourses,
            'studentId' => $studentId,
            'studentIdToken' => $studentIdToken,
            'courses' => Course::orderBy('courseName')->get(),
            'schoolClasses' => SchoolClass::with(['course', 'room'])
                ->orderBy('className')
                ->get(),
            'academicYears' => AcademicYear::orderBy('start_date', 'desc')->get(),
            'selectedCourseId' => $selectedCourseId,
        ]);
    }

    // Guarda uma matrícula.
    public function store(Request $request)
    {
        $hasEnrollment = $request->filled('enrollment');

        $rules = [
            'schoolClassId' => 'required|integer|exists:school_classes,id',
            'period' => [
                'required',
                Rule::in(array_keys(Registration::SHIFTS)),
            ],
        ];

        if ($hasEnrollment) {
            $rules['enrollment'] = [
                'required',
                'integer',
                Rule::exists('enrollments', 'id')->where('status', 'aceite'),
            ];

            $rules['courseId'] = [
                'required',
                'integer',
            ];
        } else {
            $rules['fullName'] = 'required|string|max:255';
            $rules['dateOfBirth'] = 'required|date';
            $rules['idCard'] = 'required|string|max:255';
            $rules['phone'] = 'required|string|max:30';
            $rules['email'] = 'required|email|max:255';
            $rules['gender'] = [
                'required',
                Rule::in(array_keys(Registration::GENDERS)),
            ];
            $rules['courseId'] = 'required|integer|exists:courses,id';
        }

        $data = $request->validate($rules);

        if ($hasEnrollment) {
            $enrollment = Enrollment::where('id', $data['enrollment'])
                ->where('status', 'aceite')
                ->firstOrFail();

            $enrollmentCourseIds = array_filter([
                $enrollment->course_id,
                $enrollment->courseId2,
                $enrollment->courseId3,
            ]);

            $request->validate([
                'courseId' => [
                    'required',
                    'integer',
                    Rule::in($enrollmentCourseIds),
                ],
            ]);
        }

        return DB::transaction(function () use (
            $request,
            $data,
            $hasEnrollment
        ) {
            $studentId = null;

            if (! $hasEnrollment) {
                $pendingStudentIds = $request->session()->get(
                    'registration_student_ids',
                    []
                );

                $studentIdToken = $request->input('studentIdToken');

                if (
                    is_array($pendingStudentIds)
                    && is_string($studentIdToken)
                    && isset($pendingStudentIds[$studentIdToken])
                ) {
                    $studentId = $pendingStudentIds[$studentIdToken];

                    unset($pendingStudentIds[$studentIdToken]);

                    $request->session()->put(
                        'registration_student_ids',
                        $pendingStudentIds
                    );
                }
            }

            if (
                ! is_string($studentId)
                || Registration::withTrashed()
                    ->where('studentId', $studentId)
                    ->exists()
            ) {
                $studentId = $this->generateStudentId();
            }

            if ($hasEnrollment) {
                $enrollment = Enrollment::where('id', $data['enrollment'])
                    ->where('status', 'aceite')
                    ->lockForUpdate()
                    ->firstOrFail();

                $enrollment->load(['course', 'course2', 'course3']);

                $allowedCourses = array_filter([
                    $enrollment->course_id,
                    $enrollment->courseId2,
                    $enrollment->courseId3,
                ]);

                abort_unless(
                    in_array($data['courseId'], $allowedCourses),
                    422,
                    'O curso selecionado não pertence à candidatura.'
                );

                $registrationData = [
                    'fullName' => $enrollment->fullName,
                    'studentId' => $studentId,
                    'dateOfBirth' => $enrollment->dateOfBirth,
                    'idCard' => $enrollment->idCard,
                    'phone' => $enrollment->phone,
                    'email' => $enrollment->email,
                    'gender' => $enrollment->gender,
                    'courseId' => $data['courseId'],
                    'schoolClassId' => $data['schoolClassId'],
                    'period' => $data['period'],
                ];

                Registration::create($registrationData);

                $enrollment->update([
                    'status' => 'matriculado',
                ]);

                return redirect()
                    ->route('registrations.index')
                    ->with('success', 'Matrícula criada com sucesso.');
            }

            Registration::create(array_merge(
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
                ]),
                [
                    'studentId' => $studentId,
                ]
            ));

            return redirect()
                ->route('registrations.index')
                ->with('success', 'Matrícula criada com sucesso.');
        });
    }

    // Mostra uma matrícula.
    public function show(Registration $registration)
    {
        $registration->load([
            'course',
            'schoolClass.room',
        ]);

        return view('admin.students.show.index', compact('registration'));
    }

    // Abre o formulário para editar uma matrícula.
    public function edit(Registration $registration)
    {
        $registration->load([
            'course',
            'schoolClass',
        ]);

        return view('admin.students.edit.index', [
            'enrollment' => $registration,
            'courses' => Course::orderBy('courseName')
                ->get(),
            'schoolClasses' => SchoolClass::with(['course', 'room'])
                ->orderBy('className')
                ->get(),
        ]);
    }

    // Atualiza uma matrícula.
    public function update(Request $request, Registration $registration)
    {
        $request->validate([
            'gender' => [
                'required',
                Rule::in(array_keys(Registration::GENDERS)),
            ],
            'period' => [
                'required',
                Rule::in(array_keys(Registration::SHIFTS)),
            ],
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

    // Gera um número de estudante sequencial.
    private function generateStudentId(): string
    {
        $number = 111 + Registration::withTrashed()->count();
        $year = now()->format('y');

        return sprintf('AL-%03d%s', $number, $year);
    }
}
