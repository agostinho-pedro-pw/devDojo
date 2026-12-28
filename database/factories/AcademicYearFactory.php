<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AcademicYear>
 */
class AcademicYearFactory extends Factory
{
    /**
     * Define os dados de um ano lectivo.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'designation' => '2026/2027',
        ];
    }
}
