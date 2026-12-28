<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\Registration;
use App\Models\YearResult;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<YearResult>
 */
class YearResultFactory extends Factory
{
    /**
     * Define o resultado anual de uma matrícula.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'registration_id' => Registration::factory(),
            'academic_year_id' => AcademicYear::query()
                ->where('designation', '2026/2027')
                ->value('id') ?? AcademicYear::factory(),
            'school_class_id' => fn (array $attributes): int => Registration::query()
                ->findOrFail($attributes['registration_id'])
                ->schoolClassId,
            'result' => fake()->randomElement([
                YearResult::APPROVED,
                YearResult::FAILED,
                YearResult::INCOMPLETE,
            ]),
            'confirmed_at' => null,
        ];
    }
}
