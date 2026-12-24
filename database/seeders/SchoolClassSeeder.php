<?php

namespace Database\Seeders;

use App\Models\ClassLevel;
use App\Models\Course;
use App\Models\Room;
use App\Models\SchoolClass;
use Illuminate\Database\Seeder;

class SchoolClassSeeder extends Seeder
{
    /**
     * Cria uma turma para cada combinação de curso e classe escolar.
     */
    public function run(): void
    {
        $courses = Course::query()->orderBy('id')->get();
        $classLevels = ClassLevel::query()->orderBy('classLevelId')->get();
        $rooms = Room::query()->orderBy('room_id')->get();
        $periods = ['manhã', 'tarde', 'noite'];
        $roomIndex = 0;

        foreach ($courses as $course) {
            foreach ($classLevels as $classLevel) {
                SchoolClass::factory()->create([
                    'className' => str_replace(' Classe', '', $classLevel->classLevelName)
                        .' - '.$course->courseCode,
                    'course_id' => $course->id,
                    'period' => $periods[$roomIndex % count($periods)],
                    'room_id' => $rooms[$roomIndex]->room_id,
                    'class_level_id' => $classLevel->classLevelId,
                ]);

                $roomIndex++;
            }
        }
    }
}
