<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Attendance;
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

class AttendanceModuleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_faltas_podem_ser_registadas_e_substituidas_para_a_data(): void
    {
        $data = $this->createAssignmentData();
        $registration = $this->createRegistration($data['schoolClass'], 'AL-101');
        $date = '2026-10-01';

        $this->post(route('attendances.store'), [
            'teaching_assignment_id' => $data['assignment']->id,
            'date' => $date,
            'absent_registration_ids' => [$registration->id],
            'justified' => [$registration->id => '1'],
        ])->assertRedirect(route('attendances.index', [
            'teaching_assignment_id' => $data['assignment']->id,
            'date' => $date,
        ]));

        $this->assertDatabaseHas('attendances', [
            'registration_id' => $registration->id,
            'teaching_assignment_id' => $data['assignment']->id,
            'justified' => true,
        ]);
        $this->assertTrue(
            Attendance::query()
                ->where('registration_id', $registration->id)
                ->whereDate('date', $date)
                ->exists()
        );

        $this->post(route('attendances.store'), [
            'teaching_assignment_id' => $data['assignment']->id,
            'date' => $date,
            'absent_registration_ids' => [],
        ])->assertRedirect();

        $this->assertDatabaseCount('attendances', 0);
    }

    public function test_aluno_de_outra_turma_nao_pode_receber_falta_na_atribuicao(): void
    {
        $data = $this->createAssignmentData();
        $otherClass = SchoolClass::create([
            'className' => '10.ª B',
            'course_id' => $data['course']->id,
            'class_level_id' => $data['classLevel']->classLevelId,
            'period' => 'tarde',
        ]);
        $otherRegistration = $this->createRegistration($otherClass, 'AL-102');

        $response = $this->from(route('attendances.index'))->post(route('attendances.store'), [
            'teaching_assignment_id' => $data['assignment']->id,
            'date' => '2026-10-01',
            'absent_registration_ids' => [$otherRegistration->id],
        ]);

        $response->assertSessionHasErrors('absent_registration_ids');
        $this->assertDatabaseCount('attendances', 0);
    }

    public function test_lista_mostra_totais_de_faltas_por_aluno_e_disciplina(): void
    {
        $data = $this->createAssignmentData();
        $registration = $this->createRegistration($data['schoolClass'], 'AL-103');
        Attendance::create([
            'registration_id' => $registration->id,
            'teaching_assignment_id' => $data['assignment']->id,
            'date' => '2026-10-01',
            'justified' => false,
        ]);
        Attendance::create([
            'registration_id' => $registration->id,
            'teaching_assignment_id' => $data['assignment']->id,
            'date' => '2026-10-02',
            'justified' => true,
        ]);

        $response = $this->get(route('attendances.index', [
            'teaching_assignment_id' => $data['assignment']->id,
            'date' => '2026-10-01',
        ]));

        $response->assertOk()
            ->assertSee('Matemática')
            ->assertSee('Ana Manuel')
            ->assertSee('Faltas na disciplina')
            ->assertSee('Não justificadas');
        $this->assertSame(2, $response->viewData('totalsByRegistration')->get($registration->id)->total_absences);
        $this->assertSame(1, $response->viewData('totalsByRegistration')->get($registration->id)->unexcused_absences);
        $this->assertFalse((bool) $response->viewData('attendanceByRegistration')->get($registration->id)->justified);
    }

    public function test_lista_de_faltas_mostra_atribuicoes_e_data_atual_por_defeito(): void
    {
        $this->createAssignmentData();

        $response = $this->get(route('attendances.index'));

        $response->assertOk()
            ->assertSee('10.ª A')
            ->assertSee('Matemática')
            ->assertSee('Informática')
            ->assertSee('Professor de Matemática')
            ->assertSee('Manhã')
            ->assertSee('data-admin-client-pagination', false);

        $this->assertSame(now()->toDateString(), $response->viewData('date'));
    }

    /**
     * @return array{course: Course, classLevel: ClassLevel, schoolClass: SchoolClass, assignment: TeachingAssignment}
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
        $assignment = TeachingAssignment::create([
            'professor_id' => $professor->id,
            'subject_id' => $subject->id,
            'school_class_id' => $schoolClass->id,
            'academic_year_id' => $academicYear->id,
        ]);

        return compact('course', 'classLevel', 'schoolClass', 'assignment');
    }

    private function createRegistration(SchoolClass $schoolClass, string $studentId): Registration
    {
        return Registration::create([
            'fullName' => 'Ana Manuel',
            'studentId' => $studentId,
            'schoolClassId' => $schoolClass->id,
            'gender' => 'Feminino',
        ]);
    }
}
