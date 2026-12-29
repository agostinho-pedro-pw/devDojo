<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Database\Eloquent\Factories\Factory;
use RuntimeException;

/**
 * @extends Factory<Enrollment>
 */
class EnrollmentFactory extends Factory
{
    /**
     * Define os dados padrão da inscrição.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $identity = AngolanStudentIdentity::random();

        // Escolhe cursos já existentes, sem repetir IDs.
        $courseIds = Course::query()
            ->inRandomOrder()
            ->limit(fake()->numberBetween(1, 3))
            ->pluck('id')
            ->all();

        if ($courseIds === []) {
            throw new RuntimeException('É necessário existir pelo menos um curso para criar inscrições.');
        }

        $academicYearId = AcademicYear::query()
            ->where('designation', '2026/2027')
            ->value('id');

        if ($academicYearId === null) {
            throw new RuntimeException('É necessário existir um ano lectivo para criar inscrições.');
        }

        return [
            'fullName' => $identity['fullName'],
            'dateOfBirth' => fake()->dateTimeBetween('-20 years', '-14 years')->format('Y-m-d'),
            'phone' => $identity['phone'],
            'email' => $identity['email'],
            'gender' => $identity['gender'],
            'idCard' => $identity['idCard'],
            'course_id' => $courseIds[0] ?? null,
            'courseId2' => $courseIds[1] ?? null,
            'courseId3' => $courseIds[2] ?? null,
            'academic_year_id' => $academicYearId,
            'status' => Enrollment::PENDING_STATUS,
        ];
    }
}
