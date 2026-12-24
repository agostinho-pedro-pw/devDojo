<?php

namespace Database\Seeders;

use App\Models\Professor;
use App\Models\Subject;
use Illuminate\Database\Seeder;

class ProfessorSeeder extends Seeder
{
    /**
     * Cria um professor para cada disciplina.
     */
    public function run(): void
    {
        $subjects = Subject::query()->orderBy('id')->get();

        foreach ($subjects as $subject) {
            Professor::factory()->create([
                'subject_id' => $subject->id,
            ]);
        }
    }
}
