<?php

namespace Database\Seeders;

use App\Models\ClassLevel;
use Illuminate\Database\Seeder;

class ClassLevelSeeder extends Seeder
{
    /**
     * Cria as classes escolares do ensino médio.
     */
    public function run(): void
    {
        foreach ([10, 11, 12] as $level) {
            ClassLevel::factory()->create([
                'classLevelName' => $level.'.ª Classe',
                'description' => 'Classe escolar do ensino médio.',
            ]);
        }
    }
}
