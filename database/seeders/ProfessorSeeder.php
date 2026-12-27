<?php

namespace Database\Seeders;

use App\Models\Professor;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProfessorSeeder extends Seeder
{
    /**
     * Cria um professor para cada disciplina.
     */
    public function run(): void
    {
        $subject = Subject::query()->where('code', 'INF-PROG')->firstOrFail();

        $user = User::query()->where('username', 'professor@sgschool.com')->first();
        $professor = Professor::query()->where('idCard', 'PROF-TESTE-001')->first()
            ?? $user?->professor
            ?? new Professor;

        $professor->fill([
            'subject_id' => $subject->id,
            'fullName' => 'António Manuel',
            'employeeNumber' => 'PROF-TESTE-001',
            'idCard' => 'PROF-TESTE-001',
            'email' => 'professor@sgschool.com',
            'phone' => '923100001',
            'address' => 'Luanda, Angola',
            'status' => 'active',
            'photoPath' => null,
        ])->save();
    }
}
