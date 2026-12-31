<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\Professor;
use App\Models\Registration;
use App\Models\SchoolClass;
use App\Models\Score;
use App\Models\Subject;
use App\Models\TeachingAssignment;
use Illuminate\Database\Seeder;

class ProfessorPortalDemoSeeder extends Seeder
{
    /**
     * Cria alunos, algumas notas e faltas para testar o portal do professor.
     */
    public function run(): void
    {
        $academicYear = AcademicYear::query()->where('designation', '2026/2027')->firstOrFail();
        $schoolClasses = SchoolClass::query()
            ->where('academic_year_id', $academicYear->id)
            ->whereHas('course', fn ($query) => $query->where('courseCode', 'INF'))
            ->with('course')
            ->get()
            ->keyBy('period');
        $names = [
            'Ana Manuel',
            'João Domingos',
            'Maria Afonso',
            'Pedro António',
            'Rosa Joaquim',
            'Luís Baptista',
            'Teresa Mateus',
            'Paulo Manuel',
            'Carla Domingos',
            'José Afonso',
            'Madalena Joaquim',
            'Carlos Mateus',
            'Isabel António',
            'Miguel Baptista',
            'Catarina Manuel',
            'Daniel Domingos',
            'Helena Afonso',
            'Fernando Joaquim',
            'Lúcia Mateus',
        ];

        foreach ($names as $index => $name) {
            $schoolClass = $schoolClasses->get($index < 9 ? 'manha' : 'tarde');
            $email = sprintf('pd%06d@demo.sgschool.test', $index + 1);

            Registration::query()->firstOrCreate(
                ['email' => $email],
                Registration::factory()->make([
                    'fullName' => $name,
                    'studentId' => Registration::nextStudentId(),
                    'courseId' => $schoolClass->course_id,
                    'schoolClassId' => $schoolClass->id,
                    'period' => $schoolClass->period,
                    'email' => $email,
                    'photoPath' => null,
                ])->getAttributes()
            );
        }

        $professor = Professor::query()->where('idCard', 'PROF-TESTE-001')->firstOrFail();
        $programming = Subject::query()->where('code', 'INF-PROG')->firstOrFail();
        $databases = Subject::query()->where('code', 'INF-BD')->firstOrFail();

        $scoreExamples = [
            ['pd000001@demo.sgschool.test', 'manha', $programming, 1, 16, 14, 17],
            ['pd000010@demo.sgschool.test', 'tarde', $databases, 1, 12, null, 15],
        ];

        foreach ($scoreExamples as [
            $email,
            $period,
            $subject,
            $trimester,
            $p1,
            $p2,
            $mac,
        ]) {
            $registration = Registration::query()->where('email', $email)->firstOrFail();
            $schoolClass = $schoolClasses->get($period);
            $assignment = TeachingAssignment::query()
                ->where('professor_id', $professor->id)
                ->where('school_class_id', $schoolClass->id)
                ->where('subject_id', $subject->id)
                ->where('academic_year_id', $academicYear->id)
                ->firstOrFail();

            Score::query()->firstOrCreate(
                [
                    'registration_id' => $registration->id,
                    'teaching_assignment_id' => $assignment->id,
                    'trimester' => $trimester,
                ],
                ['p1' => $p1, 'p2' => $p2, 'mac' => $mac]
            );
        }

        $registration = Registration::query()
            ->where('email', 'pd000010@demo.sgschool.test')
            ->firstOrFail();
        $assignment = TeachingAssignment::query()
            ->where('professor_id', $professor->id)
            ->where('school_class_id', $registration->schoolClassId)
            ->where('subject_id', $programming->id)
            ->where('academic_year_id', $academicYear->id)
            ->firstOrFail();

        $attendanceQuery = Attendance::query()
            ->where('registration_id', $registration->id)
            ->where('teaching_assignment_id', $assignment->id)
            ->whereDate('date', '2026-10-15');

        if (! $attendanceQuery->exists()) {
            Attendance::query()->create([
                'registration_id' => $registration->id,
                'teaching_assignment_id' => $assignment->id,
                'date' => '2026-10-15',
                'justified' => false,
            ]);
        }
    }
}
