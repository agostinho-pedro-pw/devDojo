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
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class GradeSheetController extends Controller
{
    public function index(Request $request, YearResultCalculator $calculator): View
    {
        $period = $request->query('period', 'final');
        $period = is_string($period) ? $period : 'final';

        return view('admin.gradeSheet.index', $this->gradeSheetData(
            $request,
            $calculator,
            period: $period
        ));
    }

    public function download(Request $request, YearResultCalculator $calculator): Response
    {
        $period = $request->query('period', 'final');
        $period = is_string($period) ? $period : 'final';
        $gradeSheetData = $this->gradeSheetData($request, $calculator, true, $period);
        $fileName = $gradeSheetData['selectedSchoolClass'] === null
            ? 'pauta-virtual'
            : 'grade-sheet-'.$gradeSheetData['selectedSchoolClass']->className;

        return Pdf::loadView('admin.gradeSheet.pdf', $gradeSheetData)
            ->setPaper('A4', 'landscape')
            ->download(Str::slug(
                $fileName
                    .'-'.$gradeSheetData['academicYear']?->designation.'-'.$gradeSheetData['period']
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
        bool $required = false,
        string $period = 'final'
    ): array {
        $professorId = $this->professorId($request);

        $requiredOrNullable = $required ? 'required' : 'nullable';
        $filters = $request->validate([
            'academic_year_id' => [$requiredOrNullable, 'integer', Rule::exists('academic_years', 'id')],
            'school_class_id' => [
                'nullable',
                'integer',
                Rule::exists('school_classes', 'id'),
            ],
            'period' => [
                'nullable',
                'string',
                Rule::in(['1', '2', '3', 'final']),
            ],
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        $currentDesignation = now()->format('Y').'/'.(now()->year + 1);
        $defaultAcademicYearId = AcademicYear::query()
            ->where('designation', $currentDesignation)
            ->value('id')
            ?? AcademicYear::query()->latest('id')->value('id');
        $academicYearId = (string) ($filters['academic_year_id'] ?? $defaultAcademicYearId ?? '');
        $schoolClassId = (string) ($filters['school_class_id'] ?? '');
        $period = (string) ($filters['period'] ?? $period);
        $search = trim($filters['search'] ?? '');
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

        $gradeSheetSubjects = collect();
        $rows = collect();
        $summaryRows = collect();
        $paginatedRows = null;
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
                ->when($search !== '', function (Builder $query) use ($search): void {
                    $query->where(function (Builder $searchQuery) use ($search): void {
                        $searchQuery->where('fullName', 'like', "%{$search}%")
                            ->orWhere('studentId', 'like', "%{$search}%");
                    });
                })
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

        if ($selectedSchoolClass === null && $academicYear !== null) {
            $registrations = Registration::withTrashed()
                ->with(['schoolClass.course', 'schoolClass.classLevel'])
                ->where('academic_year_id', $academicYear->id)
                ->when($search !== '', function (Builder $query) use ($search): void {
                    $query->where(function (Builder $searchQuery) use ($search): void {
                        $searchQuery->where('fullName', 'like', "%{$search}%")
                            ->orWhere('studentId', 'like', "%{$search}%");
                    });
                })
                ->orderBy('fullName')
                ->orderBy('studentId')
                ->get();

            $yearResults = YearResult::query()
                ->where('academic_year_id', $academicYear->id)
                ->get()
                ->keyBy('registration_id');
            $registrationsByClass = $registrations
                ->filter(fn (Registration $registration): bool => $registration->schoolClass !== null)
                ->groupBy('schoolClassId');

            $summaryRows = $registrationsByClass
                ->map(function (EloquentCollection $classRegistrations) use (
                    $calculator,
                    $academicYear,
                    $yearResults,
                    $period
                ): Collection {
                    $schoolClass = $classRegistrations->first()->schoolClass;
                    $calculations = $calculator->calculateForClass(
                        $classRegistrations,
                        $academicYear->id,
                        $schoolClass
                    );

                    return $calculations->map(function (array $calculation) use (
                        $yearResults,
                        $period
                    ): array {
                        $registration = $calculation['registration'];
                        $yearResult = $yearResults->get($registration->id);
                        $calculatedResult = $calculation['result'];
                        $result = $calculatedResult === YearResult::INCOMPLETE
                            ? YearResult::INCOMPLETE
                            : ($yearResult?->confirmed_at !== null ? $yearResult->result : $calculatedResult);
                        $subjectAverages = collect($calculation['subjects'])
                            ->pluck(
                                $period === 'final'
                                    ? 'final_average'
                                    : 'trimester_averages'
                            )
                            ->map(function (mixed $average) use ($period): float {
                                if (is_array($average)) {
                                    return (float) ($average[(int) $period] ?? 0.0);
                                }

                                return (float) $average;
                            });

                        return [
                            'registration' => $registration,
                            'schoolClass' => $registration->schoolClass,
                            'average' => $subjectAverages->isEmpty()
                                ? 0.0
                                : round($subjectAverages->avg(), 2),
                            'result' => $result,
                        ];
                    });
                })
                ->flatten(1)
                ->sortBy([
                    ['registration.fullName', 'asc'],
                    ['registration.studentId', 'asc'],
                ])
                ->values();

            foreach ($summaryRows as $summaryRow) {
                if (array_key_exists($summaryRow['result'], $summary)) {
                    $summary[$summaryRow['result']]++;
                }
            }

            $currentPage = LengthAwarePaginator::resolveCurrentPage();
            $paginatedRows = new LengthAwarePaginator(
                $summaryRows->forPage($currentPage, 10)->values(),
                $summaryRows->count(),
                10,
                $currentPage,
                [
                    'path' => $request->url(),
                    'query' => $request->query(),
                ]
            );
        } elseif ($selectedSchoolClass !== null) {
            $currentPage = LengthAwarePaginator::resolveCurrentPage();
            $paginatedRows = new LengthAwarePaginator(
                $rows->forPage($currentPage, 10)->values(),
                $rows->count(),
                10,
                $currentPage,
                [
                    'path' => $request->url(),
                    'query' => $request->query(),
                ]
            );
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
            'paginatedRows' => $paginatedRows,
            'summaryRows' => $summaryRows,
            'search' => $search,
            'summary' => $summary,
            'resultLabels' => [
                YearResult::APPROVED => 'Aprovado',
                YearResult::FAILED => 'Reprovado',
                YearResult::INCOMPLETE => 'Em curso',
            ],
            'schoolName' => 'SGSchool',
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
