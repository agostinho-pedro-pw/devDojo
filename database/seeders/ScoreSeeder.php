<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Registration;
use App\Models\Score;
use App\Models\TeachingAssignment;
use Illuminate\Database\Seeder;

class ScoreSeeder extends Seeder
{
    /**
     * Cria notas dos três trimestres para cada disciplina de cada aluno matriculado.
     */
    public function run(): void
    {
        $registration = Registration::query()
            ->where('email', 'aluno@sgschool.com')
            ->first()
            ?? Registration::query()->where('studentId', 'AL-00126')->firstOrFail();
        $assignments = TeachingAssignment::query()
            ->where('school_class_id', $registration->schoolClassId)
            ->where('academic_year_id', AcademicYear::query()
                ->where('designation', '2026/2027')
                ->value('id'))
            ->orderBy('subject_id')
            ->get();

        foreach ($assignments as $assignmentIndex => $assignment) {
            foreach ([1, 2, 3] as $trimester) {
                $score = Score::query()->firstOrNew(
                    [
                        'registration_id' => $registration->id,
                        'teaching_assignment_id' => $assignment->id,
                        'trimester' => $trimester,
                    ]
                );
                $attributes = Score::factory()->make([
                    'registration_id' => $registration->id,
                    'teaching_assignment_id' => $assignment->id,
                    'trimester' => $trimester,
                    'p1' => $assignmentIndex === 0 && $trimester === 1
                        ? null
                        : 14 + (($assignmentIndex + $trimester) % 4),
                    'p2' => $assignmentIndex === 0 && $trimester === 2
                        ? null
                        : 15 + (($assignmentIndex + $trimester) % 4),
                    'mac' => 14 + (($assignmentIndex + $trimester) % 4),
                ])->getAttributes();

                // Completa apenas as colunas novas, sem substituir MAC ou NPT já existentes.
                foreach (['p1', 'p2', 'mac'] as $field) {
                    if (! $score->exists || $score->{$field} === null) {
                        $score->{$field} = $attributes[$field];
                    }
                }

                $score->save();
            }
        }
    }
}
