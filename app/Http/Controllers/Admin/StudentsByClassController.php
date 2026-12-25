<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Registration;
use App\Models\SchoolClass;
use App\Models\TeachingAssignment;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentsByClassController extends Controller
{
    // Mostra as matrículas da turma que tem atribuições no ano letivo escolhido.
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

        $academicYearId = (string) ($filters['academic_year_id'] ?? '');
        $schoolClassId = (string) ($filters['school_class_id'] ?? '');
        $assignmentsQuery = TeachingAssignment::query();

        if ($professorId !== null) {
            $assignmentsQuery->where('professor_id', $professorId);
        }

        $schoolClassIds = $academicYearId === ''
            ? collect()
            : $assignmentsQuery
                ->where('academic_year_id', $academicYearId)
                ->distinct()
                ->pluck('school_class_id');

        if ($professorId !== null && $schoolClassId !== ''
            && ! $schoolClassIds->contains((int) $schoolClassId)) {
            abort(403);
        }

        $schoolClasses = SchoolClass::query()
            ->whereIn('id', $schoolClassIds)
            ->with('classLevel')
            ->orderBy('className')
            ->get();

        $registrations = collect();
        $selectedSchoolClass = null;
        $classIsUnavailable = $schoolClassId !== ''
            && ! $schoolClassIds->contains((int) $schoolClassId);

        if ($schoolClassId !== '' && $schoolClassIds->contains((int) $schoolClassId)) {
            $selectedSchoolClass = $schoolClasses->firstWhere('id', (int) $schoolClassId);

            // O número de chamada é a posição desta lista, sem ser guardado na base de dados.
            $registrations = Registration::query()
                ->where('schoolClassId', $schoolClassId)
                ->orderBy('fullName')
                ->orderBy('studentId')
                ->get();
        }

        return view('admin.studentsByClass.list.index', [
            'academicYears' => AcademicYear::query()
                ->when(
                    $professorId !== null,
                    fn ($query) => $query->whereIn(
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
