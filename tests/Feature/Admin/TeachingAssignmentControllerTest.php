<?php

namespace Tests\Feature\Admin;

use App\Models\AcademicYear;
use App\Models\ClassLevel;
use App\Models\Course;
use App\Models\Curriculum;
use App\Models\Professor;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\TeachingAssignment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeachingAssignmentControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_assignment_uses_the_selected_professors_discipline(): void
    {
        $data = $this->createAssignmentData();
        $otherSubject = Subject::create(['name' => 'Física', 'code' => 'FIS']);

        $response = $this->post(route('teachingAssignments.store'), [
            'professor_id' => $data['professor']->id,
            'subject_id' => $otherSubject->id,
            'school_class_id' => $data['schoolClass']->id,
            'academic_year_id' => $data['academicYear']->id,
        ]);

        $response->assertRedirectToRoute('teachingAssignments.index');
        $this->assertDatabaseHas('teaching_assignments', [
            'professor_id' => $data['professor']->id,
            'subject_id' => $data['subject']->id,
            'school_class_id' => $data['schoolClass']->id,
            'academic_year_id' => $data['academicYear']->id,
        ]);
    }

    public function test_professor_is_rejected_when_the_discipline_is_not_in_the_classes_curriculum(): void
    {
        $data = $this->createAssignmentData();
        $otherSubject = Subject::create(['name' => 'Física', 'code' => 'FIS']);
        $professor = Professor::create([
            'subject_id' => $otherSubject->id,
            'fullName' => 'Professor de Física',
            'idCard' => 'ID-2',
            'status' => 'active',
        ]);

        $response = $this->from(route('teachingAssignments.create'))->post(route('teachingAssignments.store'), [
            'professor_id' => $professor->id,
            'school_class_id' => $data['schoolClass']->id,
            'academic_year_id' => $data['academicYear']->id,
        ]);

        $response->assertSessionHasErrors('professor_id');
        $this->assertDatabaseCount('teaching_assignments', 0);
    }

    public function test_inactive_professor_cannot_be_assigned(): void
    {
        $data = $this->createAssignmentData();
        $professor = Professor::create([
            'subject_id' => $data['subject']->id,
            'fullName' => 'Professor Inativo',
            'idCard' => 'ID-2',
            'status' => 'inactive',
        ]);

        $response = $this->from(route('teachingAssignments.create'))->post(route('teachingAssignments.store'), [
            'professor_id' => $professor->id,
            'school_class_id' => $data['schoolClass']->id,
            'academic_year_id' => $data['academicYear']->id,
        ]);

        $response->assertSessionHasErrors('professor_id');
        $this->assertDatabaseCount('teaching_assignments', 0);
    }

    public function test_only_one_professor_can_teach_a_discipline_in_a_class_and_year(): void
    {
        $data = $this->createAssignmentData();
        $secondProfessor = Professor::create([
            'subject_id' => $data['subject']->id,
            'fullName' => 'Segundo Professor',
            'idCard' => 'ID-2',
            'status' => 'active',
        ]);
        TeachingAssignment::create([
            'professor_id' => $data['professor']->id,
            'subject_id' => $data['subject']->id,
            'school_class_id' => $data['schoolClass']->id,
            'academic_year_id' => $data['academicYear']->id,
        ]);

        $response = $this->from(route('teachingAssignments.create'))->post(route('teachingAssignments.store'), [
            'professor_id' => $secondProfessor->id,
            'school_class_id' => $data['schoolClass']->id,
            'academic_year_id' => $data['academicYear']->id,
        ]);

        $response->assertSessionHasErrors('professor_id');
        $this->assertDatabaseCount('teaching_assignments', 1);
    }

    public function test_assignment_pages_render_for_an_existing_record(): void
    {
        $data = $this->createAssignmentData();
        $teachingAssignment = TeachingAssignment::create([
            'professor_id' => $data['professor']->id,
            'subject_id' => $data['subject']->id,
            'school_class_id' => $data['schoolClass']->id,
            'academic_year_id' => $data['academicYear']->id,
        ]);

        $this->get(route('teachingAssignments.index'))->assertOk()->assertSee('Professor de Matemática');
        $this->get(route('teachingAssignments.create'))->assertOk()->assertSee('Adicionar Atribuição');
        $this->get(route('teachingAssignments.show', $teachingAssignment))
            ->assertOk()
            ->assertSee('Professor de Matemática');
        $this->get(route('teachingAssignments.edit', $teachingAssignment))
            ->assertOk()
            ->assertSee('Professor de Matemática');
    }

    public function test_assignment_can_be_updated_and_deleted(): void
    {
        $data = $this->createAssignmentData();
        $updatedProfessor = Professor::create([
            'subject_id' => $data['subject']->id,
            'fullName' => 'Professor Atualizado',
            'idCard' => 'ID-2',
            'status' => 'active',
        ]);
        $updatedAcademicYear = AcademicYear::create(['designation' => '2027/2028']);
        $teachingAssignment = TeachingAssignment::create([
            'professor_id' => $data['professor']->id,
            'subject_id' => $data['subject']->id,
            'school_class_id' => $data['schoolClass']->id,
            'academic_year_id' => $data['academicYear']->id,
        ]);

        $response = $this->put(route('teachingAssignments.update', $teachingAssignment), [
            'professor_id' => $updatedProfessor->id,
            'school_class_id' => $data['schoolClass']->id,
            'academic_year_id' => $updatedAcademicYear->id,
        ]);

        $response->assertRedirectToRoute('teachingAssignments.index');
        $this->assertDatabaseHas('teaching_assignments', [
            'id' => $teachingAssignment->id,
            'professor_id' => $updatedProfessor->id,
            'academic_year_id' => $updatedAcademicYear->id,
        ]);

        $this->delete(route('teachingAssignments.destroy', $teachingAssignment))
            ->assertRedirectToRoute('teachingAssignments.index');
        $this->assertDatabaseMissing('teaching_assignments', ['id' => $teachingAssignment->id]);
    }

    /**
     * @return array{
     *     subject: Subject,
     *     professor: Professor,
     *     schoolClass: SchoolClass,
     *     academicYear: AcademicYear
     * }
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

        Curriculum::create([
            'course_id' => $course->id,
            'class_level_id' => $classLevel->classLevelId,
            'subject_id' => $subject->id,
        ]);

        return compact('subject', 'professor', 'schoolClass', 'academicYear');
    }
}
