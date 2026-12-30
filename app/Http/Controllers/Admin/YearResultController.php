<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\ClassLevel;
use App\Models\Registration;
use App\Models\SchoolClass;
use App\Models\TeachingAssignment;
use App\Models\YearResult;
use App\Services\YearResultCalculator;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class YearResultController extends Controller
{
    public function index(Request $request, YearResultCalculator $calculator): View
    {
        $filters = $request->validate([
            'academic_year_id' => ['nullable', 'integer', Rule::exists('academic_years', 'id')],
            'school_class_id' => ['nullable', 'integer', Rule::exists('school_classes', 'id')],
        ]);

        $academicYearId = (string) ($filters['academic_year_id'] ?? '');
        $schoolClassId = (string) ($filters['school_class_id'] ?? '');
        $schoolClassIds = $academicYearId === ''
            ? collect()
            : TeachingAssignment::query()
                ->where('academic_year_id', $academicYearId)
                ->distinct()
                ->pluck('school_class_id');
        $schoolClasses = SchoolClass::query()
            ->whereIn('id', $schoolClassIds)
            ->with(['course', 'classLevel'])
            ->orderBy('className')
            ->get();
        $selectedSchoolClass = $schoolClassId === ''
            ? null
            : $schoolClasses->firstWhere('id', (int) $schoolClassId);
        $yearResultsQuery = YearResult::query()
            ->with(['registration', 'schoolClass.classLevel', 'academicYear']);
        $calculationsByRegistration = collect();
        $hasConfirmedResults = false;

        if ($selectedSchoolClass !== null && $academicYearId !== '') {
            $yearResultsQuery
                ->where('academic_year_id', $academicYearId)
                ->where('school_class_id', $selectedSchoolClass->id);
            $hasConfirmedResults = YearResult::query()
                ->where('academic_year_id', $academicYearId)
                ->where('school_class_id', $selectedSchoolClass->id)
                ->whereNotNull('confirmed_at')
                ->exists();
        } else {
            $yearResultsQuery->whereNull('id');
        }

        $yearResults = $yearResultsQuery
            ->orderBy('registration_id')
            ->paginate(10)
            ->withQueryString();

        if ($selectedSchoolClass !== null && $academicYearId !== '') {
            $registrations = $yearResults->pluck('registration')->filter()->values();
            $calculationsByRegistration = $calculator->calculateForClass(
                new EloquentCollection($registrations->all()),
                (int) $academicYearId,
                $selectedSchoolClass
            )->keyBy(fn (array $calculation): int => $calculation['registration']->id);
        }

        return view('admin.yearResults.list.index', [
            'academicYears' => AcademicYear::query()->orderBy('designation')->get(),
            'schoolClasses' => $schoolClasses,
            'selectedSchoolClass' => $selectedSchoolClass,
            'academicYearId' => $academicYearId,
            'schoolClassId' => $schoolClassId,
            'yearResults' => $yearResults,
            'calculationsByRegistration' => $calculationsByRegistration,
            'lastClassLevelId' => (int) ClassLevel::query()->max('classLevelId'),
            'hasConfirmedResults' => $hasConfirmedResults,
        ]);
    }

    public function calculate(Request $request, YearResultCalculator $calculator): RedirectResponse
    {
        $validated = $request->validate([
            'academic_year_id' => ['required', 'integer', Rule::exists('academic_years', 'id')],
            'school_class_id' => ['required', 'integer', Rule::exists('school_classes', 'id')],
        ]);
        $academicYearId = (int) $validated['academic_year_id'];
        $schoolClassId = (int) $validated['school_class_id'];
        $schoolClass = SchoolClass::query()->findOrFail($schoolClassId);

        if (! TeachingAssignment::query()
            ->where('academic_year_id', $academicYearId)
            ->where('school_class_id', $schoolClassId)
            ->exists()
        ) {
            return back()
                ->withInput()
                ->withErrors(['school_class_id' => 'Esta turma não tem atribuições neste ano lectivo.']);
        }

        if (YearResult::query()
            ->where('academic_year_id', $academicYearId)
            ->where('school_class_id', $schoolClassId)
            ->whereNotNull('confirmed_at')
            ->exists()
        ) {
            return back()
                ->withInput()
                ->withErrors(['school_class_id' => 'Não é possível recalcular resultados já confirmados.']);
        }

        $registrations = Registration::query()
            ->where('schoolClassId', $schoolClassId)
            ->orderBy('fullName')
            ->get();
        $calculations = $calculator->calculateForClass(
            $registrations,
            $academicYearId,
            $schoolClass
        );

        DB::transaction(function () use (
            $calculations,
            $academicYearId,
            $schoolClassId
        ): void {
            foreach ($calculations as $calculation) {
                YearResult::query()->updateOrCreate(
                    [
                        'registration_id' => $calculation['registration']->id,
                        'academic_year_id' => $academicYearId,
                    ],
                    [
                        'school_class_id' => $schoolClassId,
                        'result' => $calculation['result'],
                    ]
                );
            }
        });

        return redirect()
            ->route('yearResults.index', [
                'academic_year_id' => $academicYearId,
                'school_class_id' => $schoolClassId,
            ])
            ->with('success', 'Resultados do ano lectivo calculados e guardados.');
    }

    public function confirmEnrollment(
        YearResult $yearResult,
        YearResultCalculator $calculator
    ): RedirectResponse {
        $successMessage = DB::transaction(function () use ($yearResult, $calculator): string {
            $lockedResult = YearResult::query()
                ->whereKey($yearResult->id)
                ->lockForUpdate()
                ->firstOrFail();
            $lockedResult->load(['registration', 'schoolClass.classLevel', 'academicYear']);

            if ($lockedResult->confirmed_at !== null) {
                throw ValidationException::withMessages([
                    'year_result' => 'Esta matrícula já foi confirmada.',
                ]);
            }

            if (! in_array($lockedResult->result, [YearResult::APPROVED, YearResult::FAILED], true)) {
                throw ValidationException::withMessages([
                    'year_result' => 'A matrícula só pode ser confirmada com um resultado completo.',
                ]);
            }

            $registration = Registration::query()
                ->whereKey($lockedResult->registration_id)
                ->lockForUpdate()
                ->firstOrFail();
            $currentSchoolClass = $lockedResult->schoolClass;

            if ((int) $registration->schoolClassId !== (int) $currentSchoolClass->id) {
                throw ValidationException::withMessages([
                    'year_result' => 'A turma do aluno mudou; recalcule o resultado antes de confirmar.',
                ]);
            }

            $currentCalculation = $calculator->calculateForClass(
                new EloquentCollection([$registration]),
                $lockedResult->academic_year_id,
                $currentSchoolClass
            )->first();

            if ($currentCalculation['result'] !== $lockedResult->result) {
                throw ValidationException::withMessages([
                    'year_result' => 'As notas ou faltas mudaram; recalcule o resultado antes de confirmar.',
                ]);
            }

            $nextClassLevel = ClassLevel::query()
                ->where('classLevelId', '>', $currentSchoolClass->class_level_id)
                ->orderBy('classLevelId')
                ->first();
            $isGraduating = $lockedResult->result === YearResult::APPROVED
                && $nextClassLevel === null;

            if (! $isGraduating) {
                $this->nextAcademicYear($lockedResult->academicYear);
                $targetClassLevelId = $lockedResult->result === YearResult::APPROVED
                    ? $nextClassLevel->classLevelId
                    : $currentSchoolClass->class_level_id;
                $targetSchoolClass = SchoolClass::query()
                    ->where('course_id', $currentSchoolClass->course_id)
                    ->where('class_level_id', $targetClassLevelId)
                    ->where('period', $currentSchoolClass->period)
                    ->orderBy('id')
                    ->first()
                    ?? SchoolClass::query()
                        ->where('course_id', $currentSchoolClass->course_id)
                        ->where('class_level_id', $targetClassLevelId)
                        ->orderBy('id')
                        ->first();

                if ($targetSchoolClass === null) {
                    throw ValidationException::withMessages([
                        'year_result' => 'Não existe turma de destino para o próximo ano lectivo.',
                    ]);
                }

                $registration->schoolClassId = $targetSchoolClass->id;
                $registration->save();
            }

            $lockedResult->confirmed_at = now();
            $lockedResult->save();

            return $isGraduating
                ? 'Curso concluído; a matrícula foi mantida sem criar outro aluno.'
                : 'Matrícula confirmada para o ano lectivo seguinte.';
        });

        return redirect()
            ->route('yearResults.index', [
                'academic_year_id' => $yearResult->academic_year_id,
                'school_class_id' => $yearResult->school_class_id,
            ])
            ->with('success', $successMessage);
    }

    private function nextAcademicYear(AcademicYear $academicYear): AcademicYear
    {
        if (preg_match('/^(\d{4})\/(\d{4})$/', $academicYear->designation, $years) !== 1) {
            throw ValidationException::withMessages([
                'year_result' => 'O formato do ano lectivo não permite determinar o ano seguinte.',
            ]);
        }

        $nextDesignation = sprintf('%04d/%04d', (int) $years[1] + 1, (int) $years[2] + 1);
        $nextAcademicYear = AcademicYear::query()
            ->where('designation', $nextDesignation)
            ->first();

        if ($nextAcademicYear === null) {
            throw ValidationException::withMessages([
                'year_result' => 'Cadastre o ano lectivo '.$nextDesignation.' antes de confirmar.',
            ]);
        }

        return $nextAcademicYear;
    }
}
