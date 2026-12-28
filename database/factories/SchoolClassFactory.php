<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\ClassLevel;
use App\Models\Course;
use App\Models\Room;
use App\Models\SchoolClass;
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
            'className' => fake()->randomElement(['10.ª A', '11.ª A', '12.ª A']),
            'course_id' => Course::factory(),
            'period' => fake()->randomElement(['manhã', 'tarde', 'noite']),
            'room_id' => Room::factory(),
            'class_level_id' => ClassLevel::factory(),
            'academic_year_id' => AcademicYear::query()
                ->where('designation', '2026/2027')
                ->value('id') ?? AcademicYear::factory(),
        ];
    }
}
