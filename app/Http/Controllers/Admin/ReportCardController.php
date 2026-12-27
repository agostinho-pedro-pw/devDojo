<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Registration;
use App\Models\TeachingAssignment;
use App\Models\YearResult;
use App\Services\YearResultCalculator;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class ReportCardController extends Controller
{
    public function show(
        Request $request,
        Registration $registration,
        YearResultCalculator $calculator
    ): Response {
        $validated = $request->validate([
            'academic_year_id' => ['required', 'integer', Rule::exists('academic_years', 'id')],
        ]);
        $academicYear = AcademicYear::query()->findOrFail($validated['academic_year_id']);
        $yearResult = $this->yearResultFor($registration, $academicYear);

        return $this->download($registration, $academicYear, $yearResult, $calculator);
    }

    public function showMine(Request $request, YearResultCalculator $calculator): Response
    {
        // A matrícula é resolvida pela sessão, nunca por um ID fornecido no URL.
        $registration = $request->user()->registration()->firstOrFail();
        $validated = $request->validate([
            'academic_year_id' => ['required', 'integer', Rule::exists('academic_years', 'id')],
        ]);
        $academicYear = AcademicYear::query()->findOrFail($validated['academic_year_id']);
        $yearResult = $this->yearResultFor($registration, $academicYear);
        $schoolClass = $yearResult?->schoolClass
            ?? $registration->schoolClass()->with(['classLevel', 'course'])->first();

        abort_if($schoolClass === null, 404, 'O aluno não tem turma associada.');
        $hasClassAssignments = TeachingAssignment::query()
            ->where('academic_year_id', $academicYear->id)
            ->where('school_class_id', $schoolClass->id)
            ->exists();
        abort_unless($yearResult !== null || $hasClassAssignments, 403);

        return $this->download($registration, $academicYear, $yearResult, $calculator, true);
    }

    private function download(
        Registration $registration,
        AcademicYear $academicYear,
        ?YearResult $yearResult,
        YearResultCalculator $calculator,
        bool $studentPortal = false
    ): Response {
        $schoolClass = $yearResult?->schoolClass
            ?? $registration->schoolClass()->with(['classLevel', 'course'])->first();

        abort_if($schoolClass === null, 404, 'O aluno não tem turma associada.');

        $calculation = $calculator->calculateForClass(
            new EloquentCollection([$registration]),
            $academicYear->id,
            $schoolClass
        )->first();
        $result = $studentPortal && $calculation['result'] === YearResult::INCOMPLETE
            ? YearResult::INCOMPLETE
            : ($yearResult?->result ?? $calculation['result']);

        $pdf = Pdf::loadView('admin.students.reportCard.index', [
            'registration' => $registration,
            'schoolClass' => $schoolClass,
            'academicYear' => $academicYear,
            'calculation' => $calculation,
            'result' => $result,
            'studentPortal' => $studentPortal,
            'issuedAt' => now(),
        ])->setPaper('A4', 'portrait');

        return $pdf->download(
            'boletim-'.$registration->studentId.'-'.str_replace('/', '-', $academicYear->designation).'.pdf'
        );
    }

    private function yearResultFor(Registration $registration, AcademicYear $academicYear): ?YearResult
    {
        return YearResult::query()
            ->with('schoolClass.classLevel', 'schoolClass.course')
            ->where('registration_id', $registration->id)
            ->where('academic_year_id', $academicYear->id)
            ->first();
    }
}
