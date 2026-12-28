<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Registration;
use App\Models\TeachingAssignment;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    /**
     * Cria algumas faltas fictícias para as matrículas do ano lectivo actual.
     */
    public function run(): void
    {
        $registration = Registration::query()
            ->where('email', 'aluno@sgschool.com')
            ->first()
            ?? Registration::query()->where('studentId', 'AL-00126')->firstOrFail();
        $assignments = TeachingAssignment::query()
            ->where('school_class_id', $registration->schoolClassId)
            ->where('academic_year_id', $registration->academic_year_id)
            ->orderBy('subject_id')
            ->limit(2)
            ->get();

        foreach ($assignments as $index => $assignment) {
            $date = sprintf('2026-10-%02d', 12 + $index);
            $attendanceQuery = Attendance::query()
                ->where('registration_id', $registration->id)
                ->where('teaching_assignment_id', $assignment->id)
                ->whereDate('date', $date);

            if (! $attendanceQuery->exists()) {
                Attendance::create([
                    'registration_id' => $registration->id,
                    'teaching_assignment_id' => $assignment->id,
                    'date' => $date,
                    'justified' => $index === 0,
                ]);
            }
        }
    }
}
