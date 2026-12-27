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
        ClassLevel::query()->updateOrCreate(
            ['classLevelName' => '10.ª Classe'],
            ClassLevel::factory()->make([
                'classLevelName' => '10.ª Classe',
                'description' => 'Classe escolar do ensino médio.',
            ])->getAttributes()
        );
    }
}
