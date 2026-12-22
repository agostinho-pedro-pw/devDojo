<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Cria o utilizador de teste para entrar no sistema.

        User::factory()->create([
            'username' => 'test@example.com',
            'password' => 'password',
        ]);
    }
}
