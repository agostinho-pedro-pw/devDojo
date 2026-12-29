<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Enrollment;
use Database\Factories\AngolanStudentIdentity;
use Illuminate\Database\Seeder;

class EnrollmentSeeder extends Seeder
{
    /**
     * Cria as inscrições de teste.
     */
    public function run(): void
    {
        $identity = AngolanStudentIdentity::forSequence(1);
        $enrollmentCode = Enrollment::generateEnrollmentCode(1);
        $enrollment = Enrollment::withTrashed()
            ->where('enrollmentCode', $enrollmentCode)
            ->first()
            ?? Enrollment::withTrashed()->where('email', 'aluno@sgschool.com')->first()
            ?? Enrollment::withTrashed()->where('email', $identity['email'])->first();

        if ($enrollment === null) {
            $course = Course::query()->where('courseCode', 'INF')->firstOrFail();
            $academicYear = AcademicYear::query()->where('designation', '2026/2027')->firstOrFail();

            $enrollment = new Enrollment;
            $enrollment->enrollmentCode = $enrollmentCode;
            $enrollment->fill([
                'dateOfBirth' => '2009-04-12',
                'course_id' => $course->id,
                'courseId2' => null,
                'courseId3' => null,
                'academic_year_id' => $academicYear->id,
                'status' => Enrollment::APPROVED_STATUS,
                'idPath' => null,
                'certificatePath' => null,
            ]);
        }

        $enrollment->fill([
            'fullName' => $identity['fullName'],
            'phone' => $identity['phone'],
            'email' => $identity['email'],
            'gender' => $identity['gender'],
            'idCard' => $identity['idCard'],
        ]);
        $enrollment->save();
    }
}
