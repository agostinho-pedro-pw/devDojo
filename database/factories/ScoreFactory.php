<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\Registration;
use App\Models\Score;
use App\Models\TeachingAssignment;
use Illuminate\Database\Eloquent\Factories\Factory;
use RuntimeException;

/**
 * @extends Factory<Score>
 */
class ScoreFactory extends Factory
{
    /**
     * Define uma nota de um aluno na turma da atribuição escolhida.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $academicYearId = AcademicYear::query()
            ->where('designation', '2026/2027')
            ->value('id');

        if ($academicYearId === null) {
            throw new RuntimeException('É necessário existir o ano letivo 2026/2027 para criar notas.');
        }

        $registration = Registration::query()
            ->where('academic_year_id', $academicYearId)
            ->whereIn(
                'schoolClassId',
                TeachingAssignment::query()
                    ->where('academic_year_id', $academicYearId)
                    ->select('school_class_id')
            )
            ->inRandomOrder()
            ->first();

        if ($registration === null) {
            throw new RuntimeException('É necessário existir uma matrícula de 2026/2027 com atribuições.');
        }

        $assignmentId = TeachingAssignment::query()
            ->where('school_class_id', $registration->schoolClassId)
            ->where('academic_year_id', $academicYearId)
            ->inRandomOrder()
            ->value('id');

        if ($assignmentId === null) {
            throw new RuntimeException('É necessário existir uma atribuição para a turma.');
        }

        return [
            'registration_id' => $registration->id,
            'teaching_assignment_id' => $assignmentId,
            'trimester' => fake()->numberBetween(1, 3),
            'p1' => fake()->numberBetween(5, 20),
            'p2' => fake()->numberBetween(5, 20),
            'mac' => fake()->numberBetween(5, 20),
        ];
    }
}
