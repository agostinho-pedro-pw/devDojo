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
            ->where('studentId', 'AL-00126')
            ->firstOrFail();
        $user = User::query()->firstOrNew(['username' => 'aluno@sgschool.com']);
        $isNewUser = ! $user->exists;

        if ($isNewUser) {
            $user->role = 'aluno';
            $user->password = 'Aluno@2026';
        }

        if (
            $isNewUser
            || ! in_array(mb_strtolower(trim((string) $user->name)), ['luís afonso', 'luis afonso'], true)
        ) {
            $user->name = $registration->fullName;
        }

        $user->save();

        if ($registration->user_id === null) {
            $registration->user_id = $user->id;
            $registration->save();
        }
    }
}
