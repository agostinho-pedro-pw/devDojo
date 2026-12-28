<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\Curriculum;
use App\Models\Professor;
use App\Models\SchoolClass;
use App\Models\TeachingAssignment;
use Illuminate\Database\Eloquent\Factories\Factory;
use RuntimeException;

/**
 * @extends Factory<TeachingAssignment>
 */
class TeachingAssignmentFactory extends Factory
{
    /**
     * Define uma atribuição prevista no plano curricular da turma.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $academicYearId = AcademicYear::query()
            ->where('designation', '2026/2027')
            ->value('id')
            ?? AcademicYear::factory()->create()->id;
        $schoolClass = SchoolClass::query()
            ->where('academic_year_id', $academicYearId)
            ->inRandomOrder()
            ->first();

        if ($schoolClass === null) {
            throw new RuntimeException('É necessário existir uma turma de 2026/2027 para criar atribuições.');
        }

        $curriculum = Curriculum::query()
            ->where('course_id', $schoolClass->course_id)
            ->where('class_level_id', $schoolClass->class_level_id)
            ->inRandomOrder()
            ->first();

        if ($curriculum === null) {
            throw new RuntimeException('A turma precisa de disciplinas no plano curricular.');
        }

        $professorId = Professor::query()
            ->where('subject_id', $curriculum->subject_id)
            ->inRandomOrder()
            ->value('id');
        if ($professorId === null) {
            throw new RuntimeException('É necessário existir professor e ano lectivo para criar atribuições.');
        }

        return [
            'professor_id' => $professorId,
            'subject_id' => $curriculum->subject_id,
            'school_class_id' => $schoolClass->id,
            'academic_year_id' => $academicYearId,
        ];
    }
}
