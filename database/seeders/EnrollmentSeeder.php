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
        $course = Course::query()->where('courseCode', 'INF')->firstOrFail();
        $academicYear = AcademicYear::query()->where('designation', '2026/2027')->firstOrFail();

        Enrollment::query()->updateOrCreate(
            ['email' => 'aluno@sgschool.com'],
            Enrollment::factory()->make([
                'fullName' => 'Ana Manuel',
                'dateOfBirth' => '2009-04-12',
                'phone' => '923000001',
                'email' => 'aluno@sgschool.com',
                'gender' => 'Masculino',
                'idCard' => 'BI-ALUNO-001',
                'course_id' => $course->id,
                'courseId2' => null,
                'courseId3' => null,
                'academic_year_id' => $academicYear->id,
                'status' => Enrollment::APPROVED_STATUS,
                'idPath' => null,
                'certificatePath' => null,
            ])->getAttributes()
        );

        $enrollment = Enrollment::query()->where('email', 'aluno@sgschool.com')->firstOrFail();

        if ($enrollment->enrollmentCode === null) {
            $enrollment->enrollmentCode = Enrollment::generateEnrollmentCode((int) $enrollment->id);
            $enrollment->save();
        }
    }
}
