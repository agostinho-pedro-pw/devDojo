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
        User::factory()->create([
            'name' => 'Secretaria',
            'username' => 'secretaria@sgschool.com',
            'role' => 'secretaria',
            'password' => 'Secretaria@2026',
        ]);
    }
}
