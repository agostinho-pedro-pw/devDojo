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
        $course = Course::query()->where('courseCode', 'INF')->firstOrFail();
        $classLevel = ClassLevel::query()->where('classLevelName', '10.ª Classe')->firstOrFail();
        $room = Room::query()->where('designation', 'Sala 01')->firstOrFail();

        SchoolClass::query()->updateOrCreate(
            ['className' => '10.ª A'],
            SchoolClass::factory()->make([
                'className' => '10.ª A',
                'course_id' => $course->id,
                'period' => 'manha',
                'room_id' => $room->room_id,
                'class_level_id' => $classLevel->classLevelId,
            ])->getAttributes()
        );
    }
}
