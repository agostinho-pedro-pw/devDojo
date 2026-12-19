<?php

namespace Database\Factories;

use App\Models\Enrollment;
use App\Models\Registration;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Enrollment>
 */
class EnrollmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'fullName' => fake()->name(),
            'dateOfBirth' => fake()->date(),
            'phone' => fake()->phoneNumber(),
            'email' => fake()->safeEmail(),
            'gender' => fake()->randomElement(array_keys(Registration::GENDERS)),
            'idCard' => fake()->bothify('########'),
        ];
    }
}
