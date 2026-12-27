<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\Score;
use App\Models\TeachingAssignment;
use App\Models\YearResult;
use App\Services\YearResultCalculator;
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

        $average = $scores->isEmpty()
            ? null
            : round($scores->avg(fn (Score $score): float => $score->trimesterAverage()), 2);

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
            'attendancesBySubject'
        ));
    }
}
