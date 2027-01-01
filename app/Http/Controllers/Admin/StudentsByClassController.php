<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Registration;
use App\Models\SchoolClass;
use App\Models\TeachingAssignment;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\Rule;

class StudentsByClassController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.studentsByClass.list.index', $this->pageData($request));
    }

    /**
     * @return array{
     *     academicYears: Collection<int, AcademicYear>,
     *     schoolClasses: Collection<int, SchoolClass>,
     *     registrations: LengthAwarePaginator|Collection<int, Registration>,
     *     academicYearId: string,
     *     schoolClassId: string,
     *     search: string,
     *     selectedSchoolClass: SchoolClass|null,
     *     hasActiveFilters: bool
     * }
     */
    public function pageData(Request $request, bool $paginate = true): array
    {
        $professorId = null;
        if ($request->user()->role === 'professor') {
            $professorId = $request->user()->professor?->id;
            abort_if($professorId === null, 403);
        }

        $filters = $request->validate([
            'academic_year_id' => ['nullable', 'integer', Rule::exists('academic_years', 'id')],
            'school_class_id' => ['nullable', 'integer', Rule::exists('school_classes', 'id')],
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        $defaultAcademicYearId = AcademicYear::query()
            ->where('designation', '2026/2027')
            ->value('id');
        $academicYearId = (string) ($filters['academic_year_id'] ?? $defaultAcademicYearId ?? '');
        $schoolClassId = (string) ($filters['school_class_id'] ?? '');
        $search = trim($filters['search'] ?? '');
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

        $registrationsQuery = Registration::query()
            ->with(['schoolClass', 'course'])
            ->where('academic_year_id', $academicYearId)
            ->when(
                $schoolClassId !== '',
                fn (Builder $query) => $query->where('schoolClassId', $schoolClassId)
            )
            ->when(
                $professorId !== null,
                fn (Builder $query) => $query->whereIn('schoolClassId', $schoolClassIds)
            )
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('fullName', 'like', "%{$search}%")
                        ->orWhere('studentId', 'like', "%{$search}%");
                });
            })
            ->orderBy('fullName')
            ->orderBy('studentId')
            ->orderBy('id');

        $registrations = $paginate
                ? $registrationsQuery->paginate(10)->withQueryString()
                : $registrationsQuery->get();

        return [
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
            'search' => $search,
            'selectedSchoolClass' => $selectedSchoolClass,
            'hasActiveFilters' => $search !== ''
                || $schoolClassId !== ''
                || $request->query->has('academic_year_id'),
        ];
    }
}
