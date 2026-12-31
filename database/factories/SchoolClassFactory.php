<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\ClassLevel;
use App\Models\Course;
use App\Models\Room;
use App\Models\SchoolClass;
use App\Services\SchoolClassNameGenerator;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SchoolClass>
 */
class SchoolClassFactory extends Factory
{
    /**
     * Define os dados de uma turma e cria as suas dependências.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'className' => null,
            'course_id' => Course::factory(),
            'period' => fake()->randomElement(['manha', 'tarde', 'noite']),
            'room_id' => Room::factory(),
            'class_level_id' => ClassLevel::factory(),
            'academic_year_id' => AcademicYear::query()
                ->where('designation', '2026/2027')
                ->value('id') ?? AcademicYear::factory(),
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (SchoolClass $schoolClass): void {
            if ($schoolClass->className !== null) {
                return;
            }

            $schoolClass->className = app(SchoolClassNameGenerator::class)->generate(
                Course::query()->findOrFail($schoolClass->course_id),
                ClassLevel::query()->findOrFail($schoolClass->class_level_id),
                (int) $schoolClass->academic_year_id,
                $schoolClass->period
            );
        });
    }
}
