<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\ClassLevel;
use App\Models\Course;
use App\Models\Registration;
use App\Models\SchoolClass;
use App\Models\TeachingAssignment;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StudentsByClassController extends Controller
{
    public function index(Request $request): View
    {
        $professorId = null;
        if ($request->user()->role === 'professor') {
            $professorId = $request->user()->professor?->id;
            abort_if($professorId === null, 403);
        }

        $filters = $request->validate([
            'academic_year_id' => ['nullable', 'integer', Rule::exists('academic_years', 'id')],
            'course_id' => ['nullable', 'integer', Rule::exists('courses', 'id')],
            'class_level_id' => ['nullable', 'integer', Rule::exists('class_levels', 'classLevelId')],
            'school_class_id' => ['nullable', 'integer', Rule::exists('school_classes', 'id')],
        ]);

        $defaultAcademicYearId = AcademicYear::query()
            ->where('designation', '2026/2027')
            ->value('id');
        $academicYearId = (string) ($filters['academic_year_id'] ?? $defaultAcademicYearId ?? '');
        $schoolClassId = (string) ($filters['school_class_id'] ?? '');
        $schoolClassIds = $professorId === null || $academicYearId === ''
            ? collect()
            : TeachingAssignment::query()
                ->where('professor_id', $professorId)
                ->where('academic_year_id', $academicYearId)
                ->distinct()
                ->pluck('school_class_id');

        if ($professorId !== null && $schoolClassId !== ''
            && ! $schoolClassIds->contains((int) $schoolClassId)) {
            abort(403);
        }

        $schoolClasses = SchoolClass::query()
            ->where('academic_year_id', $academicYearId)
            ->when(
                $professorId !== null,
                fn (Builder $query) => $query->whereIn('id', $schoolClassIds)
            )
            ->when(
                isset($filters['course_id']),
                fn (Builder $query) => $query->where('course_id', $filters['course_id'])
            )
            ->when(
                isset($filters['class_level_id']),
                fn (Builder $query) => $query->where('class_level_id', $filters['class_level_id'])
            )
            ->with(['course', 'room', 'classLevel'])
            ->withCount([
                'registrations as registrations_count' => fn (Builder $query) => $query
                    ->where('academic_year_id', $academicYearId),
            ])
            ->orderBy('className')
            ->get();

        $schoolClasses->each(function (SchoolClass $schoolClass): void {
            $capacity = (int) ($schoolClass->room?->capacity ?? 0);
            $schoolClass->setAttribute(
                'available_vacancies',
                max(0, $capacity - (int) $schoolClass->registrations_count)
            );
        });

        $selectedSchoolClass = $schoolClassId === ''
            ? null
            : $schoolClasses->firstWhere('id', (int) $schoolClassId);
        $classIsUnavailable = $schoolClassId !== '' && $selectedSchoolClass === null;
        $registrations = $selectedSchoolClass
            ? $selectedSchoolClass->registrations()
                ->where('academic_year_id', $academicYearId)
                ->orderBy('fullName')
                ->orderBy('studentId')
                ->get()
            : collect();
        $availableRegistrations = collect();

        if ($selectedSchoolClass && $professorId === null) {
            $availableRegistrations = Registration::query()
                ->with('schoolClass')
                ->where('academic_year_id', $selectedSchoolClass->academic_year_id)
                ->where('courseId', $selectedSchoolClass->course_id)
                ->where(function (Builder $query) use ($selectedSchoolClass): void {
                    $query->whereNull('schoolClassId')
                        ->orWhereHas('schoolClass', function (Builder $classQuery) use ($selectedSchoolClass): void {
                            $classQuery
                                ->where('id', '<>', $selectedSchoolClass->id)
                                ->where('course_id', $selectedSchoolClass->course_id)
                                ->where('class_level_id', $selectedSchoolClass->class_level_id)
                                ->where('academic_year_id', $selectedSchoolClass->academic_year_id);
                        });
                })
                ->orderBy('fullName')
                ->orderBy('studentId')
                ->get();
        }

        return view('admin.studentsByClass.list.index', [
            'academicYears' => AcademicYear::query()
                ->when(
                    $professorId !== null,
                    fn (Builder $query) => $query->whereIn(
                        'id',
                        TeachingAssignment::query()
                            ->where('professor_id', $professorId)
                            ->select('academic_year_id')
                    )
                )
                ->orderBy('designation')
                ->get(),
            'courses' => Course::query()->orderBy('courseName')->get(),
            'classLevels' => ClassLevel::query()->orderBy('classLevelName')->get(),
            'schoolClasses' => $schoolClasses,
            'registrations' => $registrations,
            'availableRegistrations' => $availableRegistrations,
            'academicYearId' => $academicYearId,
            'courseId' => (string) ($filters['course_id'] ?? ''),
            'classLevelId' => (string) ($filters['class_level_id'] ?? ''),
            'schoolClassId' => $schoolClassId,
            'selectedSchoolClass' => $selectedSchoolClass,
            'classIsUnavailable' => $classIsUnavailable,
        ]);
    }

    public function assign(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'registration_id' => ['required', 'integer', Rule::exists('registrations', 'id')],
            'school_class_id' => ['required', 'integer', Rule::exists('school_classes', 'id')],
        ]);

        $schoolClass = SchoolClass::query()
            ->with('classLevel')
            ->findOrFail($validated['school_class_id']);
        $registration = Registration::query()
            ->with('schoolClass')
            ->findOrFail($validated['registration_id']);

        if ((int) $registration->academic_year_id !== (int) $schoolClass->academic_year_id) {
            throw ValidationException::withMessages([
                'schoolClassId' => 'O aluno e a turma devem pertencer ao mesmo ano letivo.',
            ]);
        }

        if ((int) $registration->courseId !== (int) $schoolClass->course_id
            || ($registration->schoolClass !== null
                && (int) $registration->schoolClass->class_level_id !== (int) $schoolClass->class_level_id)) {
            throw ValidationException::withMessages([
                'registration_id' => 'O aluno não pertence ao curso e à classe desta turma.',
            ]);
        }

        $schoolClass->assignRegistration($registration);

        return redirect()
            ->route('studentsByClass.index', [
                'academic_year_id' => $schoolClass->academic_year_id,
                'course_id' => $schoolClass->course_id,
                'class_level_id' => $schoolClass->class_level_id,
                'school_class_id' => $schoolClass->id,
            ])
            ->with('success', 'Aluno associado à turma com sucesso.');
    }
}
