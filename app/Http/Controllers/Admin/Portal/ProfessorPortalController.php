<?php

namespace App\Http\Controllers\Admin\Portal;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\Professor;
use App\Models\Registration;
use App\Models\SchoolClass;
use App\Models\Score;
use App\Models\TeachingAssignment;
use App\Models\YearResult;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfessorPortalController extends Controller
{
    public function index(Request $request): RedirectResponse
    {
        return redirect()->route('professor.portal.profile');
    }

    public function profile(Request $request): View
    {
        $professor = $this->professor($request);
        $assignments = $this->assignments($professor);
        $schoolClassIds = $assignments->pluck('school_class_id')->unique();
        $registrations = Registration::query()
            ->whereIn('schoolClassId', $schoolClassIds)
            ->orderBy('fullName')
            ->orderBy('studentId')
            ->get();
        $subjects = $assignments->pluck('subject')->unique('id')->values();
        $schoolClasses = $assignments->pluck('schoolClass')->unique('id')->values();

        return view('admin.portal.professor.profile', [
            'professor' => $professor,
            'assignments' => $assignments,
            'subjects' => $subjects,
            'schoolClasses' => $schoolClasses,
            'totalStudents' => $registrations->count(),
        ]);
    }

    public function classes(Request $request): View
    {
        $assignments = $this->assignments($this->professor($request));
        $schoolClassIds = $assignments->pluck('school_class_id')->unique();
        $registrations = Registration::query()
            ->whereIn('schoolClassId', $schoolClassIds)
            ->orderBy('fullName')
            ->orderBy('studentId')
            ->get();
        $classCards = $assignments
            ->groupBy('school_class_id')
            ->map(fn (Collection $classAssignments): array => [
                'schoolClass' => $classAssignments->first()->schoolClass,
                'assignments' => $classAssignments,
                'registrations' => $registrations->where(
                    'schoolClassId',
                    $classAssignments->first()->school_class_id
                ),
            ]);

        return view('admin.portal.professor.classes', compact('classCards'));
    }

    public function scores(Request $request): View
    {
        $assignments = $this->assignments($this->professor($request));
        $filters = $request->validate([
            'teaching_assignment_id' => ['nullable', 'integer'],
            'trimester' => ['nullable', 'integer', Rule::in([1, 2, 3])],
        ]);
        $assignmentId = (int) ($filters['teaching_assignment_id'] ?? 0);
        $trimester = (int) ($filters['trimester'] ?? 1);
        $selectedAssignment = $assignmentId === 0
            ? null
            : $assignments->firstWhere('id', $assignmentId);
        abort_if($assignmentId !== 0 && $selectedAssignment === null, 404);

        $registrations = $selectedAssignment === null
            ? collect()
            : Registration::query()
                ->where('schoolClassId', $selectedAssignment->school_class_id)
                ->with([
                    'scores' => fn ($query) => $query
                        ->where('teaching_assignment_id', $selectedAssignment->id)
                        ->where('trimester', $trimester),
                ])
                ->orderBy('fullName')
                ->orderBy('studentId')
                ->get();

        return view('admin.portal.professor.scores', compact(
            'assignments',
            'selectedAssignment',
            'trimester',
            'registrations'
        ));
    }

    public function storeScores(Request $request, TeachingAssignment $teachingAssignment): RedirectResponse
    {
        $this->authorizeAssignment($request, $teachingAssignment);
        $validated = $request->validate([
            'trimester' => ['required', 'integer', Rule::in([1, 2, 3])],
            'scores' => ['nullable', 'array'],
            'scores.*.registration_id' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('registrations', 'id')
                    ->where('schoolClassId', $teachingAssignment->school_class_id),
            ],
            'scores.*.p1' => ['nullable', 'numeric', 'min:0', 'max:20'],
            'scores.*.p2' => ['nullable', 'numeric', 'min:0', 'max:20'],
            'scores.*.mac' => ['nullable', 'numeric', 'min:0', 'max:20'],
        ], [
            'scores.*.p1.min' => 'A P1 não pode ser inferior a 0.',
            'scores.*.p1.max' => 'A P1 não pode ser superior a 20.',
            'scores.*.p2.min' => 'A P2 não pode ser inferior a 0.',
            'scores.*.p2.max' => 'A P2 não pode ser superior a 20.',
            'scores.*.mac.min' => 'A MAC não pode ser inferior a 0.',
            'scores.*.mac.max' => 'A MAC não pode ser superior a 20.',
        ]);

        DB::transaction(function () use ($validated, $teachingAssignment): void {
            foreach ($validated['scores'] ?? [] as $row) {
                $notes = [
                    'p1' => $row['p1'] ?? null,
                    'p2' => $row['p2'] ?? null,
                    'mac' => $row['mac'] ?? null,
                ];

                if (collect($notes)->every(fn ($note): bool => $note === null)) {
                    Score::query()
                        ->where('registration_id', $row['registration_id'])
                        ->where('teaching_assignment_id', $teachingAssignment->id)
                        ->where('trimester', $validated['trimester'])
                        ->update($notes);

                    continue;
                }

                Score::query()->updateOrCreate(
                    [
                        'registration_id' => $row['registration_id'],
                        'teaching_assignment_id' => $teachingAssignment->id,
                        'trimester' => $validated['trimester'],
                    ],
                    $notes
                );
            }
        });

        return redirect()
            ->route('professor.portal.scores', [
                'teaching_assignment_id' => $teachingAssignment->id,
                'trimester' => $validated['trimester'],
            ])
            ->with('status', 'Notas guardadas com sucesso.');
    }

    public function attendance(Request $request): View
    {
        $assignments = $this->assignments($this->professor($request));
        $filters = $request->validate([
            'teaching_assignment_id' => ['nullable', 'integer'],
            'date' => ['nullable', 'date'],
        ]);
        $assignmentId = (int) ($filters['teaching_assignment_id'] ?? 0);
        $selectedDate = $filters['date'] ?? now()->toDateString();
        $selectedAssignment = $assignmentId === 0
            ? null
            : $assignments->firstWhere('id', $assignmentId);
        abort_if($assignmentId !== 0 && $selectedAssignment === null, 404);
        $registrations = $selectedAssignment === null
            ? collect()
            : Registration::query()
                ->where('schoolClassId', $selectedAssignment->school_class_id)
                ->orderBy('fullName')
                ->orderBy('studentId')
                ->get();
        $markedByRegistration = $selectedAssignment === null
            ? collect()
            : Attendance::query()
                ->where('teaching_assignment_id', $selectedAssignment->id)
                ->whereDate('date', $selectedDate)
                ->get()
                ->keyBy('registration_id');
        $attendanceHistory = $selectedAssignment === null
            ? collect()
            : Attendance::query()
                ->with('registration')
                ->where('teaching_assignment_id', $selectedAssignment->id)
                ->orderByDesc('date')
                ->orderByDesc('id')
                ->get();

        return view('admin.portal.professor.attendance', compact(
            'assignments',
            'selectedAssignment',
            'selectedDate',
            'registrations',
            'markedByRegistration',
            'attendanceHistory'
        ));
    }

    public function storeAttendance(Request $request, TeachingAssignment $teachingAssignment): RedirectResponse
    {
        $this->authorizeAssignment($request, $teachingAssignment);
        $validated = $request->validate([
            'date' => ['required', 'date'],
            'absent_registration_ids' => ['nullable', 'array'],
            'absent_registration_ids.*' => [
                'integer',
                'distinct',
                Rule::exists('registrations', 'id')
                    ->where('schoolClassId', $teachingAssignment->school_class_id),
            ],
            'justified' => ['nullable', 'array'],
            'justified.*' => ['boolean'],
        ], [
            'absent_registration_ids.*.exists' => 'Seleccione apenas alunos desta turma.',
        ]);

        DB::transaction(function () use ($validated, $teachingAssignment): void {
            Attendance::query()
                ->where('teaching_assignment_id', $teachingAssignment->id)
                ->whereDate('date', $validated['date'])
                ->delete();

            foreach ($validated['absent_registration_ids'] ?? [] as $registrationId) {
                Attendance::query()->create([
                    'registration_id' => $registrationId,
                    'teaching_assignment_id' => $teachingAssignment->id,
                    'date' => $validated['date'],
                    'justified' => (bool) ($validated['justified'][$registrationId] ?? false),
                ]);
            }
        });

        return redirect()
            ->route('professor.portal.attendance', [
                'teaching_assignment_id' => $teachingAssignment->id,
                'date' => $validated['date'],
            ])
            ->with('status', 'Faltas guardadas com sucesso.');
    }

    public function gradeSheet(Request $request): View
    {
        return view('admin.portal.professor.grade-sheet', $this->gradeSheetData($request));
    }

    public function downloadGradeSheet(Request $request): Response
    {
        $gradeSheetData = $this->gradeSheetData($request, true);

        return Pdf::loadView('admin.portal.professor.grade-sheet-pdf', $gradeSheetData)
            ->setPaper('A4', 'landscape')
            ->download(Str::slug(
                'grade-sheet-'.$gradeSheetData['selectedSchoolClass']->className
                    .'-'.$gradeSheetData['academicYear']->designation
            ).'.pdf');
    }

    private function professor(Request $request): Professor
    {
        return $request->user()->professor()->firstOrFail();
    }

    /**
     * @return EloquentCollection<int, TeachingAssignment>
     */
    private function assignments(Professor $professor): EloquentCollection
    {
        return TeachingAssignment::query()
            ->with([
                'subject',
                'academicYear',
                'schoolClass.course',
                'schoolClass.classLevel',
                'schoolClass.room',
            ])
            ->where('professor_id', $professor->id)
            ->orderBy('academic_year_id')
            ->orderBy('school_class_id')
            ->orderBy('subject_id')
            ->get();
    }

    private function authorizeAssignment(Request $request, TeachingAssignment $assignment): void
    {
        abort_unless(
            (int) $assignment->professor_id === (int) $this->professor($request)->id,
            404
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function gradeSheetData(Request $request, bool $required = false): array
    {
        $assignments = $this->assignments($this->professor($request));
        $requiredOrNullable = $required ? 'required' : 'nullable';
        $filters = $request->validate([
            'academic_year_id' => [$requiredOrNullable, 'integer'],
            'school_class_id' => [$requiredOrNullable, 'integer'],
        ]);
        $academicYearId = (int) ($filters['academic_year_id'] ?? 0);
        $schoolClassId = (int) ($filters['school_class_id'] ?? 0);
        $academicYears = AcademicYear::query()
            ->whereIn('id', $assignments->pluck('academic_year_id')->unique())
            ->orderBy('designation')
            ->get();
        abort_if(
            $academicYearId !== 0 && ! $academicYears->contains('id', $academicYearId),
            404
        );
        $classAssignments = $academicYearId === 0
            ? $assignments
            : $assignments->where('academic_year_id', $academicYearId);
        $classIds = $classAssignments->pluck('school_class_id')->unique();
        $schoolClasses = SchoolClass::query()
            ->with(['course', 'classLevel'])
            ->whereIn('id', $classIds)
            ->orderBy('className')
            ->get();
        abort_if(
            $schoolClassId !== 0 && ! $schoolClasses->contains('id', $schoolClassId),
            404
        );
        $academicYear = $academicYears->firstWhere('id', $academicYearId);
        $selectedSchoolClass = $schoolClasses->firstWhere('id', $schoolClassId);
        $rows = collect();
        $summary = [
            YearResult::APPROVED => 0,
            YearResult::FAILED => 0,
            YearResult::INCOMPLETE => 0,
        ];

        if ($academicYear !== null && $selectedSchoolClass !== null) {
            $classAssignments = $assignments
                ->where('academic_year_id', $academicYear->id)
                ->where('school_class_id', $selectedSchoolClass->id)
                ->values();
            $registrations = Registration::query()
                ->where('schoolClassId', $selectedSchoolClass->id)
                ->orderBy('fullName')
                ->orderBy('studentId')
                ->get();
            $scoresByRegistration = Score::query()
                ->whereIn('registration_id', $registrations->modelKeys())
                ->whereIn('teaching_assignment_id', $classAssignments->modelKeys())
                ->get()
                ->groupBy('registration_id');
            $attendancesByRegistration = Attendance::query()
                ->whereIn('registration_id', $registrations->modelKeys())
                ->whereIn('teaching_assignment_id', $classAssignments->modelKeys())
                ->get()
                ->groupBy('registration_id');

            $rows = $registrations->map(function (Registration $registration) use (
                $classAssignments,
                $scoresByRegistration,
                $attendancesByRegistration
            ): array {
                $scores = $scoresByRegistration->get($registration->id, collect());
                $attendances = $attendancesByRegistration->get($registration->id, collect());
                $allSubjectsComplete = $classAssignments->isNotEmpty();
                $allSubjectsPassed = true;
                $subjects = $classAssignments->map(function (
                    TeachingAssignment $assignment
                ) use ($scores, $attendances, &$allSubjectsComplete, &$allSubjectsPassed): array {
                    $scoresByTrimester = $scores
                        ->where('teaching_assignment_id', $assignment->id)
                        ->keyBy('trimester');
                    $trimesterAverages = [];
                    $isComplete = true;

                    foreach ([1, 2, 3] as $trimester) {
                        $score = $scoresByTrimester->get($trimester);
                        $trimesterAverages[$trimester] = $score?->trimesterAverage() ?? 0.0;
                        $isComplete = $isComplete
                            && $score !== null
                            && $score->p1 !== null
                            && $score->p2 !== null
                            && $score->mac !== null;
                    }

                    $finalAverage = round(array_sum($trimesterAverages) / 3, 2);
                    $subjectAttendances = $attendances
                        ->where('teaching_assignment_id', $assignment->id);
                    $unexcusedAttendance = $subjectAttendances
                        ->where('justified', false)
                        ->count();

                    if (! $isComplete) {
                        $allSubjectsComplete = false;
                    } elseif (
                        $finalAverage < 10
                        || $unexcusedAttendance > Attendance::ABSENCE_LIMIT
                    ) {
                        $allSubjectsPassed = false;
                    }

                    return [
                        'subject' => $assignment->subject,
                        'trimester_averages' => $trimesterAverages,
                        'final_average' => $finalAverage,
                    ];
                });
                $result = match (true) {
                    ! $allSubjectsComplete => YearResult::INCOMPLETE,
                    $allSubjectsPassed => YearResult::APPROVED,
                    default => YearResult::FAILED,
                };

                return [
                    'registration' => $registration,
                    'subjects' => $subjects,
                    'result' => $result,
                ];
            });

            foreach ($rows as $row) {
                $summary[$row['result']]++;
            }
        }

        return [
            'academicYears' => $academicYears,
            'academicYear' => $academicYear,
            'schoolClasses' => $schoolClasses,
            'selectedSchoolClass' => $selectedSchoolClass,
            'academicYearId' => $academicYearId,
            'schoolClassId' => $schoolClassId,
            'rows' => $rows,
            'summary' => $summary,
            'resultLabels' => [
                YearResult::APPROVED => 'Aprovado',
                YearResult::FAILED => 'Reprovado',
                YearResult::INCOMPLETE => 'Incompleto',
            ],
        ];
    }
}
