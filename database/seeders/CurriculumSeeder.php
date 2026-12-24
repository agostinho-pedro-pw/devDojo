<?php

namespace Database\Seeders;

use App\Models\ClassLevel;
use App\Models\Course;
use App\Models\Curriculum;
use App\Models\Subject;
use Illuminate\Database\Seeder;

class CurriculumSeeder extends Seeder
{
    /**
     * Acrescenta ao plano apenas disciplinas próprias de cada curso.
     */
    public function run(): void
    {
        $classLevels = ClassLevel::query()->orderBy('classLevelId')->get();

        foreach (Course::query()->orderBy('id')->get() as $course) {
            $subjects = Subject::query()
                ->where('code', 'like', $course->courseCode.'-%')
                ->orderBy('id')
                ->get();

            foreach ($classLevels as $classLevel) {
                foreach ($subjects as $subject) {
                    Curriculum::factory()->create([
                        'course_id' => $course->id,
                        'class_level_id' => $classLevel->classLevelId,
                        'subject_id' => $subject->id,
                    ]);
                }
            }
        }
    }
}
