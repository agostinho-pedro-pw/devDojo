<?php

namespace Database\Seeders;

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
        foreach (Registration::query()->orderBy('id')->get() as $registration) {
            $assignments = TeachingAssignment::query()
                ->where('school_class_id', $registration->schoolClassId)
                ->orderBy('id')
                ->get();

            foreach ($assignments as $assignment) {
                foreach ([1, 2, 3] as $trimester) {
                    Score::factory()->create([
                        'registration_id' => $registration->id,
                        'teaching_assignment_id' => $assignment->id,
                        'trimester' => $trimester,
                        'mac' => fake()->numberBetween(5, 20),
                        'npt' => fake()->numberBetween(5, 20),
                    ]);
                }
            }
        }
    }
}
