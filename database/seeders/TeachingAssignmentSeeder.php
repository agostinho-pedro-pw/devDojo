<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Curriculum;
use App\Models\Professor;
use App\Models\SchoolClass;
use App\Models\TeachingAssignment;
use Illuminate\Database\Seeder;

class TeachingAssignmentSeeder extends Seeder
{
    /**
     * Atribui cada disciplina curricular ao seu professor e à turma correspondente.
     */
    public function run(): void
    {
        $academicYear = AcademicYear::query()
            ->where('designation', '2026/2027')
            ->firstOrFail();

        foreach (Curriculum::query()->orderBy('id')->get() as $curriculum) {
            $schoolClass = SchoolClass::query()
                ->where('course_id', $curriculum->course_id)
                ->where('class_level_id', $curriculum->class_level_id)
                ->firstOrFail();
            $professor = Professor::query()
                ->where('subject_id', $curriculum->subject_id)
                ->firstOrFail();

            TeachingAssignment::factory()->create([
                'professor_id' => $professor->id,
                'subject_id' => $curriculum->subject_id,
                'school_class_id' => $schoolClass->id,
                'academic_year_id' => $academicYear->id,
            ]);
        }
    }
}
