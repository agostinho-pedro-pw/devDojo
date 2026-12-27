<?php

namespace Database\Seeders;

use App\Models\Professor;
use App\Models\TeachingAssignment;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProfessorUserSeeder extends Seeder
{
    /** Cria a conta do professor e liga-a a uma atribuição existente. */
    public function run(): void
    {
        $professor = Professor::query()
            ->where('idCard', 'PROF-TESTE-001')
            ->first();
        $professor ??= User::query()
            ->where('username', 'professor@sgschool.com')
            ->first()
            ?->professor;
        $professor ??= TeachingAssignment::query()
            ->with('professor')
            ->orderBy('id')
            ->firstOrFail()
            ->professor;

        $user = User::query()->updateOrCreate(
            ['username' => 'professor@sgschool.com'],
            [
                'name' => $professor->fullName,
                'role' => 'professor',
                'password' => 'Professor@2026',
            ]
        );

        $professor->update(['user_id' => $user->id]);
    }
}
