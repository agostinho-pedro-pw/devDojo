<?php

namespace Database\Seeders;

use App\Models\Registration;
use App\Models\Score;
use App\Models\User;
use Illuminate\Database\Seeder;

class StudentUserSeeder extends Seeder
{
    public function run(): void
    {
        $registrationId = Score::query()
            ->orderBy('registration_id')
            ->value('registration_id');
        $registration = Registration::query()->findOrFail($registrationId);
        $user = User::factory()->create([
            'name' => $registration->fullName,
            'username' => 'aluno@sgschool.com',
            'role' => 'aluno',
            'password' => 'Aluno@2026',
        ]);

        $registration->update([
            'email' => $user->username,
            'user_id' => $user->id,
        ]);
    }
}
