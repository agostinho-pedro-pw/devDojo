<?php

namespace Database\Factories;

use App\Models\Professor;
use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Professor>
 */
class ProfessorFactory extends Factory
{
    /**
     * Define os dados de um professor angolano.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'subject_id' => Subject::factory(),
            'fullName' => fake()->randomElement([
                'António Manuel',
                'Maria Domingos',
                'João Afonso',
                'Rosa Joaquim',
                'Paulo Baptista',
                'Teresa Mateus',
            ]),
            'employeeNumber' => null,
            'idCard' => fake()->unique()->numerify('#########LA###'),
            'phone' => fake()->numerify('9########'),
            'email' => fake()->unique()->safeEmail(),
            'address' => fake()->randomElement(['Luanda', 'Benguela', 'Huambo', 'Lubango']),
            'status' => 'active',
            'observation' => null,
            'photoPath' => null,
        ];
    }

    /**
     * Gera o número de funcionário no formato usado pelo sistema.
     */
    public function configure(): static
    {
        return $this->afterCreating(function (Professor $professor): void {
            $professor->employeeNumber = sprintf(
                'PROF-%04d%s',
                $professor->id,
                now()->format('y')
            );
            $professor->save();
        });
    }
}
