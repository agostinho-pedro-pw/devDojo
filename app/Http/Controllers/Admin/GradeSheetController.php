<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Curriculum;
use App\Models\Registration;
use App\Models\SchoolClass;
use App\Models\Score;
use App\Models\Subject;
use App\Models\TeachingAssignment;
use App\Models\YearResult;
use App\Services\YearResultCalculator;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class GradeSheetController extends Controller
{
    public function index(Request $request, YearResultCalculator $calculator): View
    {
        return view('admin.gradeSheet.index', $this->gradeSheetData($request, $calculator));
    }

    public function download(Request $request, YearResultCalculator $calculator): Response
    {
        $gradeSheetData = $this->gradeSheetData($request, $calculator, true);

        return Pdf::loadView('admin.gradeSheet.pdf', $gradeSheetData)
            ->setPaper('A4', 'landscape')
            ->download(Str::slug(
                'grade-sheet-'.$gradeSheetData['selectedSchoolClass']->className
                    .'-'.$gradeSheetData['academicYear']->designation.'-'.$gradeSheetData['period']
            ).'.pdf');
    }

    /**
     * Prepares the same data for the grade sheet page and PDF.
     *
     * @return array{
     *     academicYears: EloquentCollection<int, AcademicYear>,
     *     academicYear: AcademicYear|null,
     *     schoolClasses: EloquentCollection<int, SchoolClass>,
     *     schoolClassOptions: Collection<int, array{id: string, academicYearId: string, label: string}>,
     *     selectedSchoolClass: SchoolClass|null,
     *     academicYearId: string,
     *     schoolClassId: string,
     *     period: string,
     *     periodLabel: string,
     *     gradeSheetSubjects: Collection<int, Subject>,
     *     rows: Collection<int, array{
     *         registration: Registration,
     *         subjects: Collection<int, array{
     *             subject: Subject,
     *             score: Score|null,
     *             trimester_averages: array<int, float>,
     *             final_average: float
     *         }>,
     *         result: string
     *     }>,
     *     summary: array<string, int>,
     *     resultLabels: array<string, string>,
     *     schoolName: string
     * }
     */
    private function gradeSheetData(
        Request $request,
        YearResultCalculator $calculator,
        bool $required = false
    ): array {
        $professorId = $this->professorId($request);

        $requiredOrNullable = $required ? 'required' : 'nullable';
        $filters = $request->validate([
            'academic_year_id' => [$requiredOrNullable, 'integer', Rule::exists('academic_years', 'id')],
            'school_class_id' => [
                $requiredOrNullable,
                'integer',
                Rule::exists('school_classes', 'id'),
            ],
            'period' => [
                $requiredOrNullable,
                'string',
                Rule::in(['1', '2', '3', 'final']),
            ],
        ]);

        $defaultAcademicYearId = AcademicYear::query()
            ->where('designation', '2026/2027')
            ->value('id');
        $academicYearId = (string) ($filters['academic_year_id'] ?? $defaultAcademicYearId ?? '');
        $schoolClassId = (string) ($filters['school_class_id'] ?? '');
        $period = (string) ($filters['period'] ?? ($schoolClassId === '' ? '' : 'final'));
        $academicYearsQuery = AcademicYear::query();
        if ($professorId !== null) {
            $academicYearsQuery->whereIn(
                'id',
                TeachingAssignment::query()
                    ->where('professor_id', $professorId)
                    ->select('academic_year_id')
            );
        }
        $academicYears = $academicYearsQuery->orderBy('designation')->get();

        if ($professorId !== null && $academicYearId !== ''
            && ! $academicYears->contains('id', (int) $academicYearId)) {
            abort(403);
        }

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
            ->with(['course', 'classLevel'])
            ->orderBy('className')
            ->get();
        $schoolClassOptions = SchoolClass::query()
            ->whereIn('academic_year_id', $academicYears->modelKeys())
            ->when(
                $professorId !== null,
                fn (Builder $query) => $query->whereIn(
                    'id',
                    TeachingAssignment::query()
                        ->where('professor_id', $professorId)
                        ->select('school_class_id')
                )
            )
            ->with('course')
            ->orderBy('className')
            ->get()
            ->map(fn (SchoolClass $schoolClass): array => [
                'id' => (string) $schoolClass->id,
                'academicYearId' => (string) $schoolClass->academic_year_id,
                'label' => $schoolClass->className.' - '.$schoolClass->course->courseName.' - '
                    .(Registration::SHIFTS[$schoolClass->period] ?? ucfirst($schoolClass->period)),
            ]);
        $academicYear = $academicYears->firstWhere('id', (int) $academicYearId);
        $selectedSchoolClass = $schoolClasses->firstWhere('id', (int) $schoolClassId);

        if ($required && $selectedSchoolClass === null) {
            throw ValidationException::withMessages([
                'school_class_id' => 'A turma não pertence ao ano letivo selecionado.',
            ]);
        }

        $gradeSheetSubjects = collect();
        $rows = collect();
        $summary = [
            YearResult::APPROVED => 0,
            YearResult::FAILED => 0,
            YearResult::INCOMPLETE => 0,
        ];

        if ($academicYear !== null && $selectedSchoolClass !== null && $period !== '') {
            $curriculums = Curriculum::query()
                ->with('subject')
                ->where('course_id', $selectedSchoolClass->course_id)
                ->where('class_level_id', $selectedSchoolClass->class_level_id)
                ->orderBy('subject_id')
                ->get()
                ->filter(fn (Curriculum $curriculum): bool => $curriculum->subject !== null)
                ->values();
            $gradeSheetSubjects = $curriculums->pluck('subject');
            $assignmentsBySubject = TeachingAssignment::query()
                ->where('academic_year_id', $academicYear->id)
                ->where('school_class_id', $selectedSchoolClass->id)
                ->get()
                ->keyBy('subject_id');
            $yearResults = YearResult::query()
                ->where('academic_year_id', $academicYear->id)
                ->where('school_class_id', $selectedSchoolClass->id)
                ->get();
            $registrationIds = $yearResults->pluck('registration_id')
                ->merge(
                    Registration::query()
                        ->where('schoolClassId', $selectedSchoolClass->id)
                        ->where('academic_year_id', $academicYear->id)
                        ->pluck('id')
                )
                ->unique()
                ->values();
            $registrations = Registration::withTrashed()
                ->whereIn('id', $registrationIds)
                ->orderBy('fullName')
                ->orderBy('studentId')
                ->get();

            $calculations = $calculator->calculateForClass(
                new EloquentCollection($registrations->all()),
                $academicYear->id,
                $selectedSchoolClass
            );
            $calculationsByRegistration = $calculations->keyBy(
                fn (array $calculation): int => $calculation['registration']->id
            );
            $yearResultsByRegistration = $yearResults->keyBy('registration_id');
            $scoresByRegistration = collect();

            if ($period !== 'final') {
                $scoresByRegistration = Score::query()
                    ->whereIn('registration_id', $registrations->modelKeys())
                    ->whereIn('teaching_assignment_id', $assignmentsBySubject->modelKeys())
                    ->where('trimester', (int) $period)
                    ->get()
                    ->groupBy('registration_id')
                    ->map(fn (Collection $scores): Collection => $scores->keyBy('teaching_assignment_id'));
            }

            $rows = $registrations->map(function (Registration $registration) use (
                $curriculums,
                $assignmentsBySubject,
                $period,
                $calculationsByRegistration,
                $yearResultsByRegistration,
                $scoresByRegistration
            ): array {
                $calculation = $calculationsByRegistration->get($registration->id);
                $calculatedSubjects = collect($calculation['subjects'] ?? [])
                    ->keyBy(fn (array $subject): int => $subject['subject']->id);
                $scores = $scoresByRegistration->get($registration->id, collect());
                $subjects = $curriculums->map(function (Curriculum $curriculum) use (
                    $assignmentsBySubject,
                    $period,
                    $calculatedSubjects,
                    $scores
                ): array {
                    $assignment = $assignmentsBySubject->get($curriculum->subject_id);
                    $subjectCalculation = $calculatedSubjects->get($curriculum->subject_id);
                    $score = $period === 'final' || $assignment === null
                        ? null
                        : $scores->get($assignment->id);

                    return [
                        'subject' => $curriculum->subject,
                        'score' => $score,
                        'trimester_averages' => $subjectCalculation['trimester_averages']
                            ?? [1 => 0.0, 2 => 0.0, 3 => 0.0],
                        'final_average' => $subjectCalculation['final_average'] ?? 0.0,
                    ];
                });
                $yearResult = $yearResultsByRegistration->get($registration->id);
                $calculatedResult = $calculation['result'] ?? YearResult::INCOMPLETE;
                $result = $calculatedResult === YearResult::INCOMPLETE
                    ? YearResult::INCOMPLETE
                    : ($yearResult?->confirmed_at !== null ? $yearResult->result : $calculatedResult);

                return [
                    'registration' => $registration,
                    'subjects' => $subjects,
                    'result' => $result,
                ];
            });

            if ($period === 'final') {
                foreach ($rows as $row) {
                    if (array_key_exists($row['result'], $summary)) {
                        $summary[$row['result']]++;
                    }
                }
            }
        }

        return [
            'academicYears' => $academicYears,
            'academicYear' => $academicYear,
            'schoolClasses' => $schoolClasses,
            'schoolClassOptions' => $schoolClassOptions,
            'selectedSchoolClass' => $selectedSchoolClass,
            'academicYearId' => $academicYearId,
            'schoolClassId' => $schoolClassId,
            'period' => $period,
            'periodLabel' => [
                '1' => '1.º trimestre',
                '2' => '2.º trimestre',
                '3' => '3.º trimestre',
                'final' => 'Pauta final',
            ][$period] ?? '',
            'gradeSheetSubjects' => $gradeSheetSubjects,
            'rows' => $rows,
            'summary' => $summary,
            'resultLabels' => [
                YearResult::APPROVED => 'Aprovado',
                YearResult::FAILED => 'Reprovado',
                YearResult::INCOMPLETE => 'Em curso',
            ],
            'schoolName' => 'sgSchool',
        ];
    }

    private function professorId(Request $request): ?int
    {
        if ($request->user()->role !== 'professor') {
            return null;
        }

        $professorId = $request->user()->professor?->id;
        abort_if($professorId === null, 403);

        return (int) $professorId;
    }
}
