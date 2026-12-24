<?php

namespace Database\Factories;

use App\Models\Attendance;
use App\Models\Registration;
use App\Models\TeachingAssignment;
use Illuminate\Database\Eloquent\Factories\Factory;
use RuntimeException;

/**
 * @extends Factory<Attendance>
 */
class AttendanceFactory extends Factory
{
    /**
     * Define uma falta de um aluno numa atribuição da sua turma.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $registration = Registration::query()
            ->whereIn('schoolClassId', TeachingAssignment::query()->select('school_class_id'))
            ->inRandomOrder()
            ->first();

        if ($registration === null) {
            throw new RuntimeException('É necessário existir uma matrícula com atribuições.');
        }

        $assignmentId = TeachingAssignment::query()
            ->where('school_class_id', $registration->schoolClassId)
            ->inRandomOrder()
            ->value('id');

        if ($assignmentId === null) {
            throw new RuntimeException('É necessário existir uma atribuição para a turma.');
        }

        return [
            'registration_id' => $registration->id,
            'teaching_assignment_id' => $assignmentId,
            'date' => fake()->dateTimeBetween('-2 months', 'now')->format('Y-m-d'),
            'justified' => fake()->boolean(25),
        ];
    }
}
