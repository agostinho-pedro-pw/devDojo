<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\ClassLevel;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Registration;
use App\Models\SchoolClass;
use Database\Factories\AngolanStudentIdentity;
use Illuminate\Database\Seeder;

class RegistrationSeeder extends Seeder
{
    /**
     * Matricula apenas candidaturas aprovadas e pagas.
     */
    public function run(): void
    {
        $identity = AngolanStudentIdentity::forSequence(1);
        $enrollment = Enrollment::withTrashed()
            ->where('enrollmentCode', Enrollment::generateEnrollmentCode(1))
            ->where('status', Enrollment::APPROVED_STATUS)
            ->whereHas('payment', fn ($query) => $query->where('status', 'pago'))
            ->firstOrFail();

        $registration = Registration::withTrashed()
            ->where('studentId', 'AL-00126')
            ->first()
            ?? new Registration;
        $registration->fill([
            'fullName' => $enrollment->fullName,
            'dateOfBirth' => $enrollment->dateOfBirth,
            'idCard' => $enrollment->idCard,
            'gender' => $enrollment->gender,
            'phone' => $enrollment->phone,
            'email' => $enrollment->email,
            'fatherName' => $identity['fatherName'],
            'motherName' => $identity['motherName'],
            'guardianPhone' => $identity['phone'],
        ]);

        if (! $registration->exists) {
            $course = Course::query()->where('courseCode', 'INF')->firstOrFail();
            $classLevel = ClassLevel::query()->where('classLevelName', '10.ª Classe')->firstOrFail();
            $academicYear = AcademicYear::query()->where('designation', '2026/2027')->firstOrFail();
            $schoolClass = SchoolClass::query()
                ->where('course_id', $course->id)
                ->where('class_level_id', $classLevel->classLevelId)
                ->where('period', 'manha')
                ->where('academic_year_id', $academicYear->id)
                ->orderBy('id')
                ->firstOrFail();

            $registration->fill([
                'studentId' => 'AL-00126',
                'courseId' => $course->id,
                'schoolClassId' => $schoolClass->id,
                'academic_year_id' => $academicYear->id,
                'period' => $schoolClass->period,
                'enrollment_id' => $enrollment->id,
            ]);
        }

        $registration->save();
    }
}
