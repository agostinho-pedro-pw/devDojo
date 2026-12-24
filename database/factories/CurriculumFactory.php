<?php

namespace Database\Factories;

use App\Models\ClassLevel;
use App\Models\Course;
use App\Models\Curriculum;
use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Curriculum>
 */
class CurriculumFactory extends Factory
{
    /**
     * Define uma combinação válida para o plano curricular.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'class_level_id' => ClassLevel::factory(),
            'subject_id' => Subject::factory(),
        ];
    }
}
