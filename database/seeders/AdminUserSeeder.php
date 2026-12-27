<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Cria a conta administrativa de demonstração.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['username' => 'admin@sgschool.com'],
            [
                'name' => 'Administrador',
                'role' => 'admin',
                'password' => 'Admin@2026',
            ]
        );
    }
}
