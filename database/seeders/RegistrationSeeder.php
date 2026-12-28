<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Registration;
use App\Models\SchoolClass;
use Illuminate\Database\Seeder;

class RegistrationSeeder extends Seeder
{
    /**
     * Matricula apenas candidaturas aprovadas e pagas.
     */
    public function run(): void
    {
        $enrollment = Enrollment::query()
            ->where('email', 'aluno@sgschool.com')
            ->where('status', Enrollment::APPROVED_STATUS)
            ->whereHas('payment', fn ($query) => $query->where('status', 'pago'))
            ->firstOrFail();
        $course = Course::query()->where('courseCode', 'INF')->firstOrFail();
        $academicYear = AcademicYear::query()->where('designation', '2026/2027')->firstOrFail();
        $schoolClass = SchoolClass::query()
            ->where('className', '10.ª A')
            ->where('academic_year_id', $academicYear->id)
            ->firstOrFail();
        $registration = Registration::withTrashed()
            ->where('email', $enrollment->email)
            ->first()
            ?? Registration::withTrashed()->firstOrNew(['studentId' => 'AL-00126']);
        $registration->fill([
            'fullName' => $enrollment->fullName,
            'dateOfBirth' => $enrollment->dateOfBirth,
            'idCard' => $enrollment->idCard,
            'gender' => $enrollment->gender,
            'phone' => $enrollment->phone,
            'email' => $enrollment->email,
            'courseId' => $course->id,
            'schoolClassId' => $schoolClass->id,
            'academic_year_id' => $academicYear->id,
            'period' => $schoolClass->period,
            'fatherName' => 'Manuel António',
            'motherName' => 'Maria Manuel',
            'guardianPhone' => '923000002',
        ]);

        if ($registration->trashed()) {
            $registration->restore();
        } else {
            $registration->save();
        }
    }
}
