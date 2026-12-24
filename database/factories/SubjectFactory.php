<?php

namespace Database\Factories;

use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Subject>
 */
class SubjectFactory extends Factory
{
    /**
     * Define uma disciplina.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                'Matemática',
                'Língua Portuguesa',
                'Física',
                'Química',
                'Informática',
            ]),
            'description' => 'Disciplina do plano curricular.',
            'code' => 'DISC-'.fake()->unique()->numerify('####'),
        ];
    }
}
