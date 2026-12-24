<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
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
        $academicYear = AcademicYear::query()
            ->where('designation', '2026/2027')
            ->firstOrFail();
        $assignments = TeachingAssignment::query()
            ->where('academic_year_id', $academicYear->id)
            ->orderBy('id')
            ->get();
        $registrationsByClass = Registration::query()
            ->whereIn('schoolClassId', $assignments->pluck('school_class_id'))
            ->get()
            ->groupBy('schoolClassId');

        foreach ($assignments as $assignment) {
            $registrations = $registrationsByClass->get($assignment->school_class_id, collect());

            foreach ($registrations as $registration) {
                $absenceCount = ($registration->id + $assignment->id) % 3;

                for ($index = 0; $index < $absenceCount; $index++) {
                    $day = 1 + (($registration->id + $assignment->id + $index) % 28);
                    $date = sprintf('2026-10-%02d', $day);

                    Attendance::query()->firstOrCreate(
                        [
                            'registration_id' => $registration->id,
                            'teaching_assignment_id' => $assignment->id,
                            'date' => $date,
                        ],
                        [
                            'justified' => ($registration->id + $assignment->id + $index) % 2 === 0,
                        ]
                    );
                }
            }
        }
    }
}
