<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Registration;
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
        $yearResult = YearResult::query()
            ->with('schoolClass.classLevel', 'schoolClass.course')
            ->where('registration_id', $registration->id)
            ->where('academic_year_id', $academicYear->id)
            ->first();
        $schoolClass = $yearResult?->schoolClass
            ?? $registration->schoolClass()->with(['classLevel', 'course'])->first();

        if ($schoolClass === null) {
            abort(404, 'O aluno não tem turma associada.');
        }

        $calculation = $calculator->calculateForClass(
            new EloquentCollection([$registration]),
            $academicYear->id,
            $schoolClass
        )->first();

        $pdf = Pdf::loadView('admin.students.reportCard.index', [
            'registration' => $registration,
            'schoolClass' => $schoolClass,
            'academicYear' => $academicYear,
            'calculation' => $calculation,
            'result' => $yearResult?->result ?? $calculation['result'],
            'issuedAt' => now(),
        ])->setPaper('A4', 'portrait');

        return $pdf->download(
            'boletim-'.$registration->studentId.'-'.str_replace('/', '-', $academicYear->designation).'.pdf'
        );
    }
}
