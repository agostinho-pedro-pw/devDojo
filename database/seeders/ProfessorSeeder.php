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
        $subject = Subject::query()->where('code', 'INF-PROG')->firstOrFail();

        Professor::query()->firstOrCreate(
            ['idCard' => 'PROF-TESTE-001'],
            Professor::factory()->make([
                'subject_id' => $subject->id,
                'fullName' => 'Professor de Informática',
                'employeeNumber' => 'PROF-TESTE-001',
                'idCard' => 'PROF-TESTE-001',
                'email' => 'professor@sgschool.com',
            ])->getAttributes()
        );
    }
}
