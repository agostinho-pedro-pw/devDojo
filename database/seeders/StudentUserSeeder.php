<?php

namespace Database\Seeders;

use App\Models\Registration;
use App\Models\User;
use Illuminate\Database\Seeder;

class StudentUserSeeder extends Seeder
{
    public function run(): void
    {
        $registration = Registration::withTrashed()
            ->where('email', 'aluno@sgschool.com')
            ->first()
            ?? Registration::withTrashed()
                ->where('studentId', 'AL-00126')
                ->firstOrFail();
        $user = User::query()->updateOrCreate(
            ['username' => 'aluno@sgschool.com'],
            [
                'name' => $registration->fullName,
                'role' => 'aluno',
                'password' => 'Aluno@2026',
            ]
        );

        $registration->email = $user->username;
        $registration->user_id = $user->id;

        if ($registration->trashed()) {
            $registration->restore();
        } else {
            $registration->save();
        }
    }
}
