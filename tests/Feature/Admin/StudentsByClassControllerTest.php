<?php

namespace Tests\Feature\Admin;

use App\Models\AcademicYear;
use App\Models\ClassLevel;
use App\Models\Course;
use App\Models\Professor;
use App\Models\Registration;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\TeachingAssignment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentsByClassControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_students_are_listed_alphabetically_for_the_selected_class_and_year(): void
    {
        $data = $this->createAssignmentData();
        Registration::create([
            'fullName' => 'Zélia',
            'studentId' => 'AL-002',
            'schoolClassId' => $data['schoolClass']->id,
            'gender' => 'Feminino',
            'guardianPhone' => '923000002',
        ]);
        Registration::create([
            'fullName' => 'Ana',
            'studentId' => 'AL-001',
            'schoolClassId' => $data['schoolClass']->id,
            'gender' => 'Feminino',
            'guardianPhone' => '923000001',
        ]);

        $response = $this->get(route('studentsByClass.index', [
            'academic_year_id' => $data['academicYear']->id,
            'school_class_id' => $data['schoolClass']->id,
        ]));

        $response->assertOk()->assertSeeInOrder([
            '<td>1</td>',
            '<td>AL-001</td>',
            '<td>Ana</td>',
            '<td>2</td>',
            '<td>AL-002</td>',
            '<td>Zélia</td>',
        ], false);
        $response->assertSee('923000001')->assertSee('923000002');
        $response->assertSee('Ver aluno')->assertSee('Imprimir lista');
    }

    public function test_class_is_not_listed_for_a_year_without_an_assignment(): void
    {
        $data = $this->createAssignmentData();
        $otherAcademicYear = AcademicYear::create(['designation' => '2027/2028']);
        Registration::create([
            'fullName' => 'Ana',
            'studentId' => 'AL-003',
            'schoolClassId' => $data['schoolClass']->id,
            'gender' => 'Feminino',
        ]);

        $response = $this->get(route('studentsByClass.index', [
            'academic_year_id' => $otherAcademicYear->id,
            'school_class_id' => $data['schoolClass']->id,
        ]));

        $response->assertOk()
            ->assertSee('Esta turma não tem atribuições no ano letivo escolhido.')
            ->assertDontSee('Ana');
    }

    /**
     * @return array{schoolClass: SchoolClass, academicYear: AcademicYear}
     */
    private function createAssignmentData(): array
    {
        $course = Course::create(['courseCode' => 'INF', 'courseName' => 'Informática']);
        $classLevel = ClassLevel::create(['classLevelName' => '10.ª Classe']);
        $subject = Subject::create(['name' => 'Matemática', 'code' => 'MAT']);
        $professor = Professor::create([
            'subject_id' => $subject->id,
            'fullName' => 'Professor de Matemática',
            'idCard' => 'ID-1',
            'status' => 'active',
        ]);
        $schoolClass = SchoolClass::create([
            'className' => '10.ª A',
            'course_id' => $course->id,
            'class_level_id' => $classLevel->classLevelId,
            'period' => 'manhã',
        ]);
        $academicYear = AcademicYear::query()->firstOrCreate(['designation' => '2026/2027']);
        TeachingAssignment::create([
            'professor_id' => $professor->id,
            'subject_id' => $subject->id,
            'school_class_id' => $schoolClass->id,
            'academic_year_id' => $academicYear->id,
        ]);

        return compact('schoolClass', 'academicYear');
    }
}
