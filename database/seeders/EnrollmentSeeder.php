<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Database\Seeder;

class EnrollmentSeeder extends Seeder
{
    /**
     * Cria as inscrições de teste.
     */
    public function run(): void
    {
        $courses = Course::query()->orderBy('id')->get();
        $academicYear = AcademicYear::query()
            ->where('designation', '2026/2027')
            ->firstOrFail();

        // As primeiras quarenta candidaturas serão aprovadas e as restantes ficam pendentes.
        for ($index = 0; $index < 60; $index++) {
            $course = $courses[$index % $courses->count()];

            Enrollment::factory()->create([
                'course_id' => $course->id,
                'courseId2' => null,
                'courseId3' => null,
                'academic_year_id' => $academicYear->id,
                'status' => $index < 40 ? Enrollment::APPROVED_STATUS : 'pendente',
            ]);
        }
    }
}
