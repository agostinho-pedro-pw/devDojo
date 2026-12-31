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
        $name = fake()->randomElement(array_keys(Subject::CATALOG));

        return [
            'name' => $name,
            'description' => 'Disciplina do plano curricular.',
            'code' => Subject::CATALOG[$name],
        ];
    }
}
