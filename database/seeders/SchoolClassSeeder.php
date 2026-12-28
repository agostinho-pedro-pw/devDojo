<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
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
        $academicYear = AcademicYear::query()->where('designation', '2026/2027')->firstOrFail();

        foreach ([
            ['className' => '10.ª A', 'period' => 'manha'],
            ['className' => '10.ª B', 'period' => 'tarde'],
        ] as $classData) {
            SchoolClass::query()->updateOrCreate(
                ['className' => $classData['className']],
                SchoolClass::factory()->make([
                    ...$classData,
                    'course_id' => $course->id,
                    'room_id' => $room->room_id,
                    'class_level_id' => $classLevel->classLevelId,
                    'academic_year_id' => $academicYear->id,
                ])->getAttributes()
            );
        }
    }
}
