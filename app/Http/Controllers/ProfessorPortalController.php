<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\TeachingAssignment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfessorPortalController extends Controller
{
    public function index(Request $request): View
    {
        $professor = $request->user()->professor()
            ->with('subject')
            ->firstOrFail();
        $assignments = TeachingAssignment::query()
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
        $assignmentIds = $assignments->modelKeys();
        $schoolClassIds = $assignments->pluck('school_class_id')->unique();
        $registrations = Registration::query()
            ->whereIn('schoolClassId', $schoolClassIds)
            ->with([
                'scores' => fn ($query) => $query
                    ->whereIn('teaching_assignment_id', $assignmentIds)
                    ->orderBy('trimester'),
                'scores.teachingAssignment.subject',
                'attendances' => fn ($query) => $query
                    ->whereIn('teaching_assignment_id', $assignmentIds)
                    ->orderByDesc('date'),
                'attendances.teachingAssignment.subject',
            ])
            ->orderBy('fullName')
            ->orderBy('studentId')
            ->get();

        return view('professor.portal.index', compact(
            'professor',
            'assignments',
            'registrations'
        ));
    }
}
