<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\Registration;
use App\Models\SchoolClass;
use Illuminate\Database\Eloquent\Factories\Factory;
use RuntimeException;

/**
 * @extends Factory<Registration>
 */
class RegistrationFactory extends Factory
{
    /**
     * Define uma matrícula numa turma existente e do curso correspondente.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $academicYearId = AcademicYear::query()
            ->where('designation', '2026/2027')
            ->value('id');
        $schoolClass = $academicYearId === null
            ? null
            : SchoolClass::query()
                ->where('academic_year_id', $academicYearId)
                ->inRandomOrder()
                ->first();

        if ($academicYearId === null || $schoolClass === null) {
            throw new RuntimeException('É necessário existir uma turma de 2026/2027 para criar matrículas.');
        }

        return [
            'fullName' => fake()->randomElement([
                'Ana Manuel',
                'João Domingos',
                'Maria Afonso',
                'Pedro António',
                'Rosa Joaquim',
                'Luís Baptista',
                'Teresa Mateus',
                'Paulo Manuel',
            ]),
            'studentId' => fake()->unique()->numerify('AL-###'.now()->format('y')),
            'courseId' => $schoolClass->course_id,
            'schoolClassId' => $schoolClass->id,
            'academic_year_id' => $academicYearId,
            'dateOfBirth' => fake()->dateTimeBetween('-22 years', '-14 years')->format('Y-m-d'),
            'idCard' => fake()->unique()->numerify('#########LA###'),
            'gender' => fake()->randomElement(array_keys(Registration::GENDERS)),
            'phone' => fake()->numerify('9########'),
            'email' => fake()->unique()->safeEmail(),
            'observation' => null,
            'photoPath' => null,
            'fatherName' => fake()->randomElement(['Manuel António', 'João Domingos', 'Pedro Afonso']),
            'motherName' => fake()->randomElement(['Maria Manuel', 'Ana Domingos', 'Rosa Afonso']),
            'guardianPhone' => fake()->numerify('9########'),
            'period' => $schoolClass->period,
        ];
    }
}
