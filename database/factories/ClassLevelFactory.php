<?php

namespace Database\Factories;

use App\Models\ClassLevel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ClassLevel>
 */
class ClassLevelFactory extends Factory
{
    /**
     * Define os dados de uma classe escolar.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $level = fake()->numberBetween(7, 13);

        return [
            'classLevelName' => $level.'.ª Classe',
            'description' => 'Classe escolar do '.$level.'.º ano.',
        ];
    }
}
