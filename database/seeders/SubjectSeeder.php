<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    /**
     * Cria disciplinas técnicas adequadas a cada curso.
     */
    public function run(): void
    {
        $subjects = [
            ['INF-PROG', 'Programação'],
            ['INF-BD', 'Bases de Dados'],
            ['INF-RED', 'Redes de Computadores'],
        ];

        foreach ($subjects as [$code, $name]) {
            Subject::query()->updateOrCreate(
                ['code' => $code],
                Subject::factory()->make([
                    'code' => $code,
                    'name' => $name,
                    'description' => 'Disciplina do curso de Informática.',
                ])->getAttributes()
            );
        }
    }
}
