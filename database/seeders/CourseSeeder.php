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
        Course::query()->updateOrCreate(
            ['courseCode' => 'INF'],
            Course::factory()->make([
                'courseCode' => 'INF',
                'courseName' => 'Informática',
                'courseDescription' => 'Curso técnico-profissional leccionado em Angola.',
            ])->getAttributes()
        );
    }
}
