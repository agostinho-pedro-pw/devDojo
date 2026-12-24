<?php

namespace Database\Seeders;

use App\Models\Enrollment;
use App\Models\Registration;
use App\Models\SchoolClass;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Seeder;
use RuntimeException;

class RegistrationSeeder extends Seeder
{
    /**
     * Matricula apenas candidaturas aprovadas e pagas.
     */
    public function run(): void
    {
        $approvedEnrollments = Enrollment::query()
            ->where('status', Enrollment::APPROVED_STATUS)
            ->whereHas('payment', fn (Builder $query): Builder => $query->where('status', 'pago'))
            ->orderBy('id')
            ->get();
        $classesByCourse = [];
        $classIndexByCourse = [];
        $periods = [
            'manhã' => 'manha',
            'tarde' => 'tarde',
            'noite' => 'noite',
        ];

        foreach ($approvedEnrollments as $index => $enrollment) {
            $courseId = $enrollment->course_id;

            if (! isset($classesByCourse[$courseId])) {
                $classesByCourse[$courseId] = SchoolClass::query()
                    ->where('course_id', $courseId)
                    ->orderBy('class_level_id')
                    ->get();
            }

            $classes = $classesByCourse[$courseId];

            if ($classes->isEmpty()) {
                throw new RuntimeException('É necessário existir uma turma para cada curso aprovado.');
            }

            $classIndex = $classIndexByCourse[$courseId] ?? 0;
            $schoolClass = $classes[$classIndex % $classes->count()];
            $classIndexByCourse[$courseId] = $classIndex + 1;

            Registration::factory()->create([
                'fullName' => $enrollment->fullName,
                'studentId' => sprintf('AL-%03d%s', 111 + $index, now()->format('y')),
                'courseId' => $courseId,
                'schoolClassId' => $schoolClass->id,
                'dateOfBirth' => $enrollment->dateOfBirth,
                'idCard' => $enrollment->idCard,
                'gender' => $enrollment->gender,
                'phone' => $enrollment->phone,
                'email' => $enrollment->email,
                'fatherName' => fake()->randomElement([
                    'Manuel António',
                    'João Domingos',
                    'Pedro Afonso',
                    'José Joaquim',
                ]),
                'motherName' => fake()->randomElement([
                    'Maria Manuel',
                    'Ana Domingos',
                    'Rosa Afonso',
                    'Teresa Joaquim',
                ]),
                'guardianPhone' => fake()->numerify('9########'),
                'period' => $periods[$schoolClass->period],
            ]);
        }
    }
}
