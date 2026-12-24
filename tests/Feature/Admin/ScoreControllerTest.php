<?php

namespace Tests\Feature\Admin;

use App\Models\AcademicYear;
use App\Models\ClassLevel;
use App\Models\Course;
use App\Models\Professor;
use App\Models\Registration;
use App\Models\SchoolClass;
use App\Models\Score;
use App\Models\Subject;
use App\Models\TeachingAssignment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScoreControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_score_can_be_created_updated_and_deleted(): void
    {
        $data = $this->createAssignmentData();
        $registration = $this->createRegistration($data['schoolClass'], 'AL-001', 'Aluno');

        $response = $this->post(route('scores.store'), [
            'registration_id' => $registration->id,
            'teaching_assignment_id' => $data['teachingAssignment']->id,
            'trimester' => 1,
            'mac' => 14,
            'npt' => 10,
        ]);

        $response->assertRedirect(route('scores.index', [
            'teaching_assignment_id' => $data['teachingAssignment']->id,
            'trimester' => 1,
        ]));
        $this->assertDatabaseHas('scores', [
            'registration_id' => $registration->id,
            'teaching_assignment_id' => $data['teachingAssignment']->id,
            'trimester' => 1,
            'mac' => 14,
            'npt' => 10,
        ]);

        $score = Score::firstOrFail();
        $this->assertSame(12.0, $score->trimesterAverage());

        $this->patch(route('scores.update', $score), [
            'mac' => 12,
            'npt' => 18,
        ])->assertRedirect(route('scores.index', [
            'teaching_assignment_id' => $data['teachingAssignment']->id,
            'trimester' => 1,
        ]));
        $this->assertSame(15.0, $score->fresh()->trimesterAverage());

        $this->delete(route('scores.destroy', $score))
            ->assertRedirect(route('scores.index', [
                'teaching_assignment_id' => $data['teachingAssignment']->id,
                'trimester' => 1,
            ]));
        $this->assertDatabaseMissing('scores', ['id' => $score->id]);
    }

    public function test_score_rejects_values_above_twenty(): void
    {
        $data = $this->createAssignmentData();
        $registration = $this->createRegistration($data['schoolClass'], 'AL-002', 'Aluno');

        $response = $this->from(route('scores.index'))->post(route('scores.store'), [
            'registration_id' => $registration->id,
            'teaching_assignment_id' => $data['teachingAssignment']->id,
            'trimester' => 1,
            'mac' => 20.01,
            'npt' => 10,
        ]);

        $response->assertSessionHasErrors('mac');
        $this->assertDatabaseCount('scores', 0);
    }

    public function test_score_cannot_be_repeated_for_a_student_assignment_and_trimester(): void
    {
        $data = $this->createAssignmentData();
        $registration = $this->createRegistration($data['schoolClass'], 'AL-003', 'Aluno');
        Score::create([
            'registration_id' => $registration->id,
            'teaching_assignment_id' => $data['teachingAssignment']->id,
            'trimester' => 1,
            'mac' => 10,
            'npt' => 10,
        ]);

        $response = $this->from(route('scores.index'))->post(route('scores.store'), [
            'registration_id' => $registration->id,
            'teaching_assignment_id' => $data['teachingAssignment']->id,
            'trimester' => 1,
            'mac' => 12,
            'npt' => 12,
        ]);

        $response->assertSessionHasErrors('registration_id');
        $this->assertDatabaseCount('scores', 1);
    }

    public function test_score_table_shows_students_and_their_average(): void
    {
        $data = $this->createAssignmentData();
        $registration = $this->createRegistration($data['schoolClass'], 'AL-004', 'Aluno');
        $otherRegistration = $this->createRegistration($data['schoolClass'], 'AL-005', 'Outro aluno');
        Score::create([
            'registration_id' => $registration->id,
            'teaching_assignment_id' => $data['teachingAssignment']->id,
            'trimester' => 1,
            'mac' => 14,
            'npt' => 10,
        ]);
        Score::create([
            'registration_id' => $otherRegistration->id,
            'teaching_assignment_id' => $data['teachingAssignment']->id,
            'trimester' => 1,
            'mac' => 8,
            'npt' => 10,
        ]);

        $response = $this->get(route('scores.index', [
            'teaching_assignment_id' => $data['teachingAssignment']->id,
            'trimester' => 1,
        ]));

        $response->assertOk()
            ->assertSee('Aluno')
            ->assertSee('Outro aluno')
            ->assertSee('12,00')
            ->assertSee('9,00')
            ->assertSee('text-success', false)
            ->assertSee('text-danger', false)
            ->assertSee('Guardar')
            ->assertSee('Apagar');
    }

    /**
     * @return array{schoolClass: SchoolClass, teachingAssignment: TeachingAssignment}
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
        $academicYear = AcademicYear::create(['designation' => '2026/2027']);
        $teachingAssignment = TeachingAssignment::create([
            'professor_id' => $professor->id,
            'subject_id' => $subject->id,
            'school_class_id' => $schoolClass->id,
            'academic_year_id' => $academicYear->id,
        ]);

        return compact('schoolClass', 'teachingAssignment');
    }

    private function createRegistration(SchoolClass $schoolClass, string $studentId, string $fullName): Registration
    {
        return Registration::create([
            'fullName' => $fullName,
            'studentId' => $studentId,
            'schoolClassId' => $schoolClass->id,
            'gender' => 'Feminino',
        ]);
    }
}
