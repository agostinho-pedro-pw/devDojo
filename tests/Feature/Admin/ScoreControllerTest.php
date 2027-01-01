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
            'p1' => 14,
            'p2' => 10,
            'mac' => 12,
        ]);

        $response->assertRedirect(route('scores.index', [
            'teaching_assignment_id' => $data['teachingAssignment']->id,
            'trimester' => 1,
        ]));
        $this->assertDatabaseHas('scores', [
            'registration_id' => $registration->id,
            'teaching_assignment_id' => $data['teachingAssignment']->id,
            'trimester' => 1,
            'p1' => 14,
            'p2' => 10,
            'mac' => 12,
        ]);

        $score = Score::firstOrFail();
        $this->assertSame(12.0, $score->trimesterAverage());

        $this->patch(route('scores.update', $score), [
            'p1' => 12,
            'p2' => 18,
            'mac' => 15,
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
            'p1' => 20.01,
            'p2' => 10,
            'mac' => 20.01,
        ]);

        $response->assertSessionHasErrors('p1');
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
            'p1' => 10,
            'p2' => 10,
            'mac' => 10,
        ]);

        $response = $this->from(route('scores.index'))->post(route('scores.store'), [
            'registration_id' => $registration->id,
            'teaching_assignment_id' => $data['teachingAssignment']->id,
            'trimester' => 1,
            'p1' => 12,
            'p2' => 12,
            'mac' => 12,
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
            'p1' => 14,
            'p2' => 10,
            'mac' => 12,
        ]);
        Score::create([
            'registration_id' => $otherRegistration->id,
            'teaching_assignment_id' => $data['teachingAssignment']->id,
            'trimester' => 1,
            'p1' => 8,
            'p2' => 10,
            'mac' => 9,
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
            ->assertSee('Eliminar notas');
    }

    public function test_assignment_list_shows_searchable_details_and_selection_shows_students(): void
    {
        $data = $this->createAssignmentData();
        $this->createRegistration($data['schoolClass'], 'AL-008', 'Aluno da turma');

        $this->get(route('scores.index'))
            ->assertOk()
            ->assertSee('10.ª Classe')
            ->assertSee('Matemática')
            ->assertSee('Professor de Matemática')
            ->assertSee('Informática')
            ->assertSee('2026/2027')
            ->assertSee('Pesquisar por turma, disciplina, professor ou curso')
            ->assertSee('data-admin-client-pagination', false)
            ->assertSee('data-search-input="#scoresSearch"', false)
            ->assertSee('Lançar notas');

        $this->get(route('scores.index', [
            'teaching_assignment_id' => $data['teachingAssignment']->id,
        ]))
            ->assertOk()
            ->assertSee('Aluno da turma')
            ->assertSee('Selecione um trimestre para consultar ou lançar notas.')
            ->assertSee('name="trimester"', false);
    }

    public function test_student_search_matches_name_or_student_number_only_within_selected_class(): void
    {
        $data = $this->createAssignmentData();
        $this->createRegistration($data['schoolClass'], 'AL-101', 'Ana Pereira');
        $numberMatch = $this->createRegistration($data['schoolClass'], 'AL-102', 'Bruno Silva');
        $otherClass = SchoolClass::create([
            'className' => '10.ª B',
            'course_id' => $data['schoolClass']->course_id,
            'class_level_id' => $data['schoolClass']->class_level_id,
            'period' => $data['schoolClass']->period,
        ]);
        $this->createRegistration($otherClass, 'OUT-999', 'Aluno externo');
        $assignmentId = $data['teachingAssignment']->id;

        $this->get(route('scores.index', [
            'teaching_assignment_id' => $assignmentId,
            'trimester' => 3,
            'search' => 'Ana',
        ]))
            ->assertOk()
            ->assertSee('Ana Pereira')
            ->assertDontSee('Bruno Silva')
            ->assertDontSee('Aluno externo')
            ->assertSee('value="Ana"', false)
            ->assertSee('name="teaching_assignment_id" value="'.$assignmentId.'"', false)
            ->assertSee('value="3" selected', false)
            ->assertSee(route('scores.index', [
                'teaching_assignment_id' => $assignmentId,
                'trimester' => 3,
            ]))
            ->assertSee('Limpar');

        $this->get(route('scores.index', [
            'teaching_assignment_id' => $assignmentId,
            'trimester' => 3,
            'search' => 'AL-102',
        ]))
            ->assertOk()
            ->assertSee('Bruno Silva')
            ->assertDontSee('Ana Pereira')
            ->assertViewHas('registrations', fn ($registrations): bool => $registrations->contains('id', $numberMatch->id));

        $this->get(route('scores.index', [
            'teaching_assignment_id' => $assignmentId,
            'trimester' => 3,
            'search' => 'OUT-999',
        ]))
            ->assertOk()
            ->assertSee('Nenhum aluno encontrado')
            ->assertDontSee('Aluno externo')
            ->assertViewHas('registrations', fn ($registrations): bool => $registrations->isEmpty());
    }

    public function test_saving_a_filtered_student_does_not_change_scores_of_students_not_shown(): void
    {
        $data = $this->createAssignmentData();
        $visibleRegistration = $this->createRegistration($data['schoolClass'], 'AL-201', 'Ana Pereira');
        $hiddenRegistration = $this->createRegistration($data['schoolClass'], 'AL-202', 'Bruno Silva');
        $hiddenScore = Score::create([
            'registration_id' => $hiddenRegistration->id,
            'teaching_assignment_id' => $data['teachingAssignment']->id,
            'trimester' => 2,
            'p1' => 8,
            'p2' => 9,
            'mac' => 10,
        ]);
        $assignmentId = $data['teachingAssignment']->id;

        $this->get(route('scores.index', [
            'teaching_assignment_id' => $assignmentId,
            'trimester' => 2,
            'search' => 'Ana',
        ]))
            ->assertOk()
            ->assertSee('Ana Pereira')
            ->assertDontSee('Bruno Silva');

        $this->post(route('scores.store'), [
            'registration_id' => $visibleRegistration->id,
            'teaching_assignment_id' => $assignmentId,
            'trimester' => 2,
            'p1' => 15,
        ])->assertRedirect(route('scores.index', [
            'teaching_assignment_id' => $assignmentId,
            'trimester' => 2,
        ]));

        $this->assertDatabaseHas('scores', [
            'registration_id' => $visibleRegistration->id,
            'teaching_assignment_id' => $assignmentId,
            'trimester' => 2,
            'p1' => 15,
        ]);
        $this->assertDatabaseHas('scores', [
            'id' => $hiddenScore->id,
            'registration_id' => $hiddenRegistration->id,
            'teaching_assignment_id' => $assignmentId,
            'trimester' => 2,
            'p1' => 8,
            'p2' => 9,
            'mac' => 10,
        ]);
        $this->assertDatabaseCount('scores', 2);
    }

    public function test_score_pagination_keeps_the_assignment_and_trimester_filters(): void
    {
        $data = $this->createAssignmentData();

        foreach (range(1, 11) as $number) {
            $this->createRegistration(
                $data['schoolClass'],
                sprintf('AL-%03d', $number),
                sprintf('Aluno %02d', $number)
            );
        }

        $response = $this->get(route('scores.index', [
            'teaching_assignment_id' => $data['teachingAssignment']->id,
            'trimester' => 1,
            'page' => 2,
        ]));

        $response->assertOk()
            ->assertSee('Mostrando 11 de 11')
            ->assertSee('AL-011')
            ->assertDontSee('AL-001')
            ->assertViewHas('registrations', fn ($registrations): bool => $registrations->currentPage() === 2
                && $registrations->total() === 11
                && str_contains($registrations->previousPageUrl(), 'teaching_assignment_id='.$data['teachingAssignment']->id)
                && str_contains($registrations->previousPageUrl(), 'trimester=1'));
    }

    public function test_score_can_be_saved_with_a_missing_note_and_calculates_it_as_zero(): void
    {
        $data = $this->createAssignmentData();
        $registration = $this->createRegistration($data['schoolClass'], 'AL-006', 'Aluno');

        $this->post(route('scores.store'), [
            'registration_id' => $registration->id,
            'teaching_assignment_id' => $data['teachingAssignment']->id,
            'trimester' => 1,
            'p1' => 12,
            'p2' => 14,
            'mac' => '',
        ])->assertRedirect();

        $score = Score::firstOrFail();
        $this->assertNull($score->mac);
        $this->assertSame(26 / 3, $score->trimesterAverage());
    }

    public function test_score_requires_at_least_one_note(): void
    {
        $data = $this->createAssignmentData();
        $registration = $this->createRegistration($data['schoolClass'], 'AL-007', 'Aluno');

        $this->from(route('scores.index'))->post(route('scores.store'), [
            'registration_id' => $registration->id,
            'teaching_assignment_id' => $data['teachingAssignment']->id,
            'trimester' => 1,
            'p1' => '',
            'p2' => '',
            'mac' => '',
        ])->assertSessionHasErrors('p1');

        $this->assertDatabaseCount('scores', 0);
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
        $academicYear = AcademicYear::query()->firstOrCreate(['designation' => '2026/2027']);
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
