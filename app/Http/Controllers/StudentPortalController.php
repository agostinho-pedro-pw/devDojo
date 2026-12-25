<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\Score;
use App\Models\TeachingAssignment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentPortalController extends Controller
{
    public function index(Request $request): View
    {
        // A matrícula vem da conta autenticada, não de um ID enviado no URL.
        $registration = $request->user()->registration()
            ->with(['course', 'schoolClass.classLevel'])
            ->firstOrFail();

        $scores = Score::query()
            ->with(['teachingAssignment.subject', 'teachingAssignment.academicYear'])
            ->where('registration_id', $registration->id)
            ->orderBy('trimester')
            ->orderBy('teaching_assignment_id')
            ->get();

        $attendances = Attendance::query()
            ->with('teachingAssignment.subject')
            ->where('registration_id', $registration->id)
            ->orderByDesc('date')
            ->get();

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

        return view('student.portal.index', compact(
            'registration',
            'scores',
            'attendances',
            'academicYears'
        ));
    }
}
