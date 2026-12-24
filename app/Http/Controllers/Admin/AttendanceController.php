<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Registration;
use App\Models\TeachingAssignment;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'teaching_assignment_id' => [
                'nullable',
                'integer',
                Rule::exists('teaching_assignments', 'id'),
            ],
            'date' => ['nullable', 'date'],
        ]);

        $assignmentId = (string) ($filters['teaching_assignment_id'] ?? '');
        $date = (string) ($filters['date'] ?? '');
        $assignments = TeachingAssignment::query()
            ->with(['subject', 'schoolClass.classLevel', 'academicYear'])
            ->orderBy('academic_year_id')
            ->orderBy('school_class_id')
            ->get();
        $selectedAssignment = $assignmentId === ''
            ? null
            : $assignments->firstWhere('id', (int) $assignmentId);
        $registrations = collect();
        $attendanceByRegistration = collect();
        $totalsByRegistration = collect();

        if ($selectedAssignment !== null && $date !== '') {
            $registrations = Registration::query()
                ->where('schoolClassId', $selectedAssignment->school_class_id)
                ->orderBy('fullName')
                ->orderBy('studentId')
                ->get();

            $attendanceByRegistration = Attendance::query()
                ->where('teaching_assignment_id', $selectedAssignment->id)
                ->whereDate('date', $date)
                ->get()
                ->keyBy('registration_id');

            $totalsByRegistration = Attendance::query()
                ->selectRaw(
                    'registration_id, COUNT(*) AS total_absences, '.
                    'SUM(CASE WHEN justified = 0 THEN 1 ELSE 0 END) AS unexcused_absences'
                )
                ->where('teaching_assignment_id', $selectedAssignment->id)
                ->groupBy('registration_id')
                ->get()
                ->keyBy('registration_id');
        }

        return view('admin.attendances.list.index', [
            'assignments' => $assignments,
            'selectedAssignment' => $selectedAssignment,
            'registrations' => $registrations,
            'attendanceByRegistration' => $attendanceByRegistration,
            'totalsByRegistration' => $totalsByRegistration,
            'assignmentId' => $assignmentId,
            'date' => $date,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'teaching_assignment_id' => ['required', 'integer', 'exists:teaching_assignments,id'],
            'date' => ['required', 'date'],
            'absent_registration_ids' => ['nullable', 'array'],
            'absent_registration_ids.*' => [
                'integer',
                'distinct',
                Rule::exists('registrations', 'id'),
            ],
            'justified' => ['nullable', 'array'],
            'justified.*' => ['boolean'],
        ]);

        $assignmentId = (int) $validated['teaching_assignment_id'];
        $date = $validated['date'];
        $absentIds = array_map(
            'intval',
            $validated['absent_registration_ids'] ?? []
        );
        $justifiedByRegistration = $validated['justified'] ?? [];

        DB::transaction(function () use (
            $assignmentId,
            $date,
            $absentIds,
            $justifiedByRegistration
        ): void {
            $assignment = TeachingAssignment::query()
                ->whereKey($assignmentId)
                ->lockForUpdate()
                ->firstOrFail();
            $registeredIds = Registration::query()
                ->where('schoolClassId', $assignment->school_class_id)
                ->whereIn('id', $absentIds)
                ->lockForUpdate()
                ->pluck('id')
                ->map(fn (int|string $id): int => (int) $id)
                ->all();

            if (count($registeredIds) !== count($absentIds)) {
                throw ValidationException::withMessages([
                    'absent_registration_ids' => 'Seleccione apenas alunos desta turma.',
                ]);
            }

            Attendance::query()
                ->where('teaching_assignment_id', $assignment->id)
                ->whereDate('date', $date)
                ->delete();

            foreach ($absentIds as $registrationId) {
                Attendance::create([
                    'registration_id' => $registrationId,
                    'teaching_assignment_id' => $assignment->id,
                    'date' => $date,
                    'justified' => (bool) ($justifiedByRegistration[$registrationId] ?? false),
                ]);
            }
        });

        return redirect()
            ->route('attendances.index', [
                'teaching_assignment_id' => $assignmentId,
                'date' => $date,
            ])
            ->with('success', 'Faltas guardadas com sucesso.');
    }
}
