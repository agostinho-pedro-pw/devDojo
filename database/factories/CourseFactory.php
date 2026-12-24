<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    /**
     * Define os dados de um curso.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'courseCode' => 'CURS-'.fake()->unique()->numerify('###'),
            'courseName' => fake()->randomElement([
                'Informática',
                'Contabilidade e Gestão',
                'Enfermagem',
                'Análises Clínicas',
                'Electricidade',
            ]),
            'courseDescription' => 'Curso técnico-profissional.',
        ];
    }
}
