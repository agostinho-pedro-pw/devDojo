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
        $grade = str_replace(' Classe', '', $classLevel->classLevelName);

        foreach ([
            ['letter' => 'A', 'period' => 'manha', 'turn' => 'M'],
            ['letter' => 'B', 'period' => 'tarde', 'turn' => 'T'],
        ] as $classData) {
            $className = sprintf(
                '%s %s %s %s',
                $course->courseCode,
                $grade,
                $classData['letter'],
                $classData['turn']
            );

            SchoolClass::query()->updateOrCreate(
                [
                    'course_id' => $course->id,
                    'class_level_id' => $classLevel->classLevelId,
                    'academic_year_id' => $academicYear->id,
                    'className' => $className,
                ],
                SchoolClass::factory()->make([
                    'className' => $className,
                    'period' => $classData['period'],
                    'course_id' => $course->id,
                    'room_id' => $room->room_id,
                    'class_level_id' => $classLevel->classLevelId,
                    'academic_year_id' => $academicYear->id,
                ])->getAttributes()
            );
        }
    }
}
