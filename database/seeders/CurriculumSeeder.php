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
        $course = Course::query()->where('courseCode', 'INF')->firstOrFail();
        $classLevel = ClassLevel::query()->where('classLevelName', '10.ª Classe')->firstOrFail();

        foreach (Subject::query()
            ->whereIn('name', ['Programação', 'Bases de Dados', 'Redes de Computadores'])
            ->orderBy('name')
            ->get() as $subject) {
            Curriculum::query()->updateOrCreate(
                [
                    'course_id' => $course->id,
                    'class_level_id' => $classLevel->classLevelId,
                    'subject_id' => $subject->id,
                ],
                Curriculum::factory()->make([
                    'course_id' => $course->id,
                    'class_level_id' => $classLevel->classLevelId,
                    'subject_id' => $subject->id,
                ])->getAttributes()
            );
        }
    }
}
