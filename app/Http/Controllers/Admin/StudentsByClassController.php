<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\SchoolClass;
use App\Models\TeachingAssignment;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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
            'schoolClasses' => $schoolClasses,
            'registrations' => $registrations,
            'academicYearId' => $academicYearId,
            'schoolClassId' => $schoolClassId,
            'selectedSchoolClass' => $selectedSchoolClass,
            'classIsUnavailable' => $classIsUnavailable,
        ]);
    }
}
