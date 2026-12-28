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
        $academicYear = AcademicYear::query()->where('designation', '2026/2027')->firstOrFail();
        $schoolClasses = SchoolClass::query()
            ->whereIn('className', ['10.ª A', '10.ª B'])
            ->where('academic_year_id', $academicYear->id)
            ->orderBy('className')
            ->get();
        $professor = Professor::query()->where('idCard', 'PROF-TESTE-001')->firstOrFail();

        foreach ($schoolClasses as $schoolClass) {
            foreach (Curriculum::query()
                ->where('course_id', $schoolClass->course_id)
                ->where('class_level_id', $schoolClass->class_level_id)
                ->orderBy('subject_id')
                ->get() as $curriculum) {
                TeachingAssignment::query()->firstOrCreate(
                    [
                        'subject_id' => $curriculum->subject_id,
                        'school_class_id' => $schoolClass->id,
                        'academic_year_id' => $academicYear->id,
                    ],
                    ['professor_id' => $professor->id]
                );
            }
        }
    }
}
