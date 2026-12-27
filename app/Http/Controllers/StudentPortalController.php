<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\Score;
use App\Models\TeachingAssignment;
use App\Models\YearResult;
use App\Services\YearResultCalculator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentPortalController extends Controller
{
    public function index(Request $request, YearResultCalculator $calculator): View
    {
        return $this->renderPortalPage($request, $calculator, 'index');
    }

    public function personalData(Request $request, YearResultCalculator $calculator): View
    {
        return $this->renderPortalPage($request, $calculator, 'personal-data');
    }

    public function scores(Request $request, YearResultCalculator $calculator): View
    {
        return $this->renderPortalPage($request, $calculator, 'scores');
    }

    public function pauta(Request $request, YearResultCalculator $calculator): View
    {
        return $this->renderPortalPage($request, $calculator, 'pauta');
    }

    public function reportCards(Request $request, YearResultCalculator $calculator): View
    {
        return $this->renderPortalPage($request, $calculator, 'report-cards');
    }

    public function absences(Request $request, YearResultCalculator $calculator): View
    {
        return $this->renderPortalPage($request, $calculator, 'absences');
    }

    private function renderPortalPage(
        Request $request,
        YearResultCalculator $calculator,
        string $page
    ): View {
        // A matrícula vem da conta autenticada, não de um ID enviado no URL.
        $registration = $request->user()->registration()
            ->with(['course', 'schoolClass.classLevel', 'schoolClass.room'])
            ->firstOrFail();
        abort_if($registration->schoolClass === null, 404, 'O aluno não tem turma associada.');

        $scores = Score::query()
            ->with(['teachingAssignment.subject', 'teachingAssignment.academicYear'])
            ->where('registration_id', $registration->id)
            ->orderBy('trimester')
            ->orderBy('teaching_assignment_id')
            ->get();

        $completeScores = $scores
            ->map(fn (Score $score): ?float => $score->trimesterAverage())
            ->filter(fn (?float $average): bool => $average !== null);
        $average = $completeScores->isEmpty()
            ? null
            : round($completeScores->avg(), 2);

        $scoreCardsByTrimester = collect();

        if ($page === 'scores') {
            $teachingAssignments = TeachingAssignment::query()
                ->with(['subject', 'academicYear'])
                ->where(function (Builder $query) use ($registration, $scores): void {
                    $query->where('school_class_id', $registration->schoolClassId)
                        ->orWhereIn('id', $scores->pluck('teaching_assignment_id'));
                })
                ->orderBy('academic_year_id')
                ->orderBy('subject_id')
                ->get();
            $scoresByAssignmentAndTrimester = $scores->keyBy(
                fn (Score $score): string => $score->teaching_assignment_id.'-'.$score->trimester
            );
            $scoreCardsByTrimester = collect([1, 2, 3])->mapWithKeys(
                fn (int $trimester): array => [
                    $trimester => $teachingAssignments->map(
                        fn (TeachingAssignment $assignment): array => [
                            'assignment' => $assignment,
                            'score' => $scoresByAssignmentAndTrimester->get(
                                $assignment->id.'-'.$trimester
                            ),
                        ]
                    ),
                ]
            );
        }

        $attendances = Attendance::query()
            ->with('teachingAssignment.subject')
            ->where('registration_id', $registration->id)
            ->orderByDesc('date')
            ->get();
        $attendancesBySubject = $attendances->groupBy(
            fn (Attendance $attendance): string => $attendance->teachingAssignment?->subject?->name
                ?? 'Sem disciplina'
        );

        $academicYearIds = TeachingAssignment::query()
            ->where('school_class_id', $registration->schoolClassId)
            ->pluck('academic_year_id')
            ->merge($registration->yearResults()->pluck('academic_year_id'))
            ->unique()
            ->values();
        $academicYears = AcademicYear::query()
            ->whereIn('id', $academicYearIds)
            ->orderBy('designation')
            ->get();
        $yearResults = $registration->yearResults()
            ->with('schoolClass')
            ->get()
            ->keyBy('academic_year_id');
        $pautas = [];

        foreach ($academicYears as $academicYear) {
            $yearResult = $yearResults->get($academicYear->id);
            $schoolClass = $yearResult?->schoolClass ?? $registration->schoolClass;
            $calculation = $calculator->calculateForClass(
                new EloquentCollection([$registration]),
                $academicYear->id,
                $schoolClass
            )->first();

            $pautas[$academicYear->id] = [
                'subjects' => $calculation['subjects'] ?? [],
                'result' => $yearResult?->result ?? $calculation['result'] ?? YearResult::INCOMPLETE,
            ];
        }

        return view('student.portal.'.$page, compact(
            'registration',
            'scores',
            'attendances',
            'academicYears',
            'pautas',
            'average',
            'attendancesBySubject',
            'scoreCardsByTrimester'
        ));
    }
}
