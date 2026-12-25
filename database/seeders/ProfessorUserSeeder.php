<?php

namespace Database\Seeders;

use App\Models\TeachingAssignment;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProfessorUserSeeder extends Seeder
{
    /** Cria a conta do professor e liga-a a uma atribuição existente. */
    public function run(): void
    {
        $assignment = TeachingAssignment::query()
            ->with('professor')
            ->orderBy('id')
            ->firstOrFail();
        $user = User::factory()->create([
            'name' => $assignment->professor->fullName,
            'username' => 'professor@sgschool.com',
            'role' => 'professor',
            'password' => 'Professor@2026',
        ]);

        $assignment->professor->update(['user_id' => $user->id]);
    }
}
