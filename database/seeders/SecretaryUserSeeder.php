<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class SecretaryUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['username' => 'secretaria@sgschool.com'],
            [
                'name' => 'Secretaria',
                'role' => 'secretaria',
                'password' => 'Secretaria@2026',
            ]
        );
    }
}
