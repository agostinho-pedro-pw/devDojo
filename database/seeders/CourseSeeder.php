<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Cria os cursos disponibilizados pela escola.
     */
    public function run(): void
    {
        $courses = [
            'INF' => 'Informática',
            'CG' => 'Contabilidade e Gestão',
            'ENF' => 'Enfermagem',
            'AC' => 'Análises Clínicas',
            'ELE' => 'Electricidade',
        ];

        foreach ($courses as $courseCode => $courseName) {
            Course::factory()->create([
                'courseCode' => $courseCode,
                'courseName' => $courseName,
                'courseDescription' => 'Curso técnico-profissional leccionado em Angola.',
            ]);
        }
    }
}
