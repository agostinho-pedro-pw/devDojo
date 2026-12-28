<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\ClassLevel;
use App\Models\Course;
use App\Models\Professor;
use App\Models\Registration;
use App\Models\SchoolClass;
use App\Models\Score;
use App\Models\Subject;
use App\Models\TeachingAssignment;
use App\Models\User;
use App\Models\YearResult;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class YearResultModuleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_resultado_incompleto_e_medias_sao_guardados(): void
    {
        $data = $this->createAcademicData();
        $completeStudent = $this->createRegistration($data['classes'][1], 'AL-201');
        $incompleteStudent = $this->createRegistration($data['classes'][1], 'AL-202');
        $this->createScores($completeStudent, $data['assignments'][1], 12, 14, 13);
        $this->createScores($incompleteStudent, $data['assignments'][1], 12, 14, 13, [
            $data['assignments'][1][0]->id => [3],
        ]);

        $this->post(route('yearResults.calculate'), [
            'academic_year_id' => $data['academicYear']->id,
            'school_class_id' => $data['classes'][1]->id,
        ])->assertRedirect(route('yearResults.index', [
            'academic_year_id' => $data['academicYear']->id,
            'school_class_id' => $data['classes'][1]->id,
        ]));

        $this->assertDatabaseHas('year_results', [
            'registration_id' => $completeStudent->id,
            'result' => YearResult::APPROVED,
        ]);
        $this->assertDatabaseHas('year_results', [
            'registration_id' => $incompleteStudent->id,
            'result' => YearResult::INCOMPLETE,
        ]);

        $this->get(route('yearResults.index', [
            'academic_year_id' => $data['academicYear']->id,
            'school_class_id' => $data['classes'][1]->id,
        ]))->assertOk()->assertSee('13,00')->assertSee('Incompleto');
    }

    public function test_faltas_nao_justificadas_acima_do_limite_reprovam(): void
    {
        $data = $this->createAcademicData();
        $failedStudent = $this->createRegistration($data['classes'][1], 'AL-203');
        $passedStudent = $this->createRegistration($data['classes'][1], 'AL-204');
        $this->createScores($failedStudent, $data['assignments'][1]);
        $this->createScores($passedStudent, $data['assignments'][1]);

        foreach (range(1, 16) as $day) {
            Attendance::create([
                'registration_id' => $failedStudent->id,
                'teaching_assignment_id' => $data['assignments'][1][0]->id,
                'date' => sprintf('2026-10-%02d', $day),
                'justified' => false,
            ]);
            Attendance::create([
                'registration_id' => $passedStudent->id,
                'teaching_assignment_id' => $data['assignments'][1][0]->id,
                'date' => sprintf('2026-11-%02d', $day),
                'justified' => true,
            ]);
        }

        $this->post(route('yearResults.calculate'), [
            'academic_year_id' => $data['academicYear']->id,
            'school_class_id' => $data['classes'][1]->id,
        ]);

        $this->assertDatabaseHas('year_results', [
            'registration_id' => $failedStudent->id,
            'result' => YearResult::FAILED,
        ]);
        $this->assertDatabaseHas('year_results', [
            'registration_id' => $passedStudent->id,
            'result' => YearResult::APPROVED,
        ]);
    }

    public function test_confirmacao_actualiza_o_mesmo_aluno_e_promove_para_a_classe_seguinte(): void
    {
        $data = $this->createAcademicData();
        $registration = $this->createRegistration($data['classes'][1], 'AL-205');
        $this->createScores($registration, $data['assignments'][1]);
        $yearResult = $this->calculateForStudent($registration, $data);

        $this->post(route('yearResults.confirmEnrollment', $yearResult))
            ->assertRedirect(route('yearResults.index', [
                'academic_year_id' => $data['academicYear']->id,
                'school_class_id' => $data['classes'][1]->id,
            ]));

        $this->assertDatabaseCount('registrations', 1);
        $this->assertSame($registration->id, $registration->fresh()->id);
        $this->assertSame($data['classes'][2]->id, $registration->fresh()->schoolClassId);
        $this->assertNotNull($yearResult->fresh()->confirmed_at);
    }

    public function test_reprovado_permanece_na_mesma_classe_sem_duplicar_aluno(): void
    {
        $data = $this->createAcademicData();
        $registration = $this->createRegistration($data['classes'][1], 'AL-206');
        $this->createScores($registration, $data['assignments'][1], 8, 8);
        $yearResult = $this->calculateForStudent($registration, $data);

        $this->assertSame(YearResult::FAILED, $yearResult->result);
        $this->post(route('yearResults.confirmEnrollment', $yearResult));

        $this->assertDatabaseCount('registrations', 1);
        $this->assertSame($data['classes'][1]->id, $registration->fresh()->schoolClassId);
        $this->assertNotNull($yearResult->fresh()->confirmed_at);
    }

    public function test_aprovado_na_ultima_classe_conclui_sem_mudar_a_turma(): void
    {
        $data = $this->createAcademicData();
        $registration = $this->createRegistration($data['classes'][3], 'AL-207');
        $this->createScores($registration, $data['assignments'][3]);
        $yearResult = $this->calculateForStudent($registration, $data);

        $this->post(route('yearResults.confirmEnrollment', $yearResult));

        $this->assertSame($data['classes'][3]->id, $registration->fresh()->schoolClassId);
        $this->assertDatabaseCount('registrations', 1);
        $this->assertNotNull($yearResult->fresh()->confirmed_at);
    }

    public function test_boletim_e_devolvido_em_pdf_para_o_ano_escolhido(): void
    {
        $data = $this->createAcademicData();
        $registration = $this->createRegistration($data['classes'][1], 'AL-208');
        $this->createScores($registration, $data['assignments'][1]);

        $this->get(route('registrations.reportCard', [
            'registration' => $registration->id,
            'academic_year_id' => $data['academicYear']->id,
        ]))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    /**
     * @return array{
     *     academicYear: AcademicYear,
     *     nextAcademicYear: AcademicYear,
     *     classes: array<int, SchoolClass>,
     *     assignments: array<int, array<int, TeachingAssignment>>
     * }
     */
    private function createAcademicData(): array
    {
        $course = Course::create(['courseCode' => 'INF', 'courseName' => 'Informática']);
        $academicYear = AcademicYear::query()->firstOrCreate(['designation' => '2026/2027']);
        $nextAcademicYear = AcademicYear::create(['designation' => '2027/2028']);
        $subjects = [
            Subject::create(['name' => 'Matemática', 'code' => 'MAT']),
            Subject::create(['name' => 'Português', 'code' => 'POR']),
        ];
        $professors = [];

        foreach ($subjects as $index => $subject) {
            $professors[$index] = Professor::create([
                'subject_id' => $subject->id,
                'fullName' => 'Professor '.$subject->name,
                'idCard' => 'ID-'.$index,
                'status' => 'active',
            ]);
        }

        $classes = [];
        $assignments = [];

        foreach ([10, 11, 12] as $level) {
            $classLevel = ClassLevel::create(['classLevelName' => $level.'.ª Classe']);
            $schoolClass = SchoolClass::create([
                'className' => $level.'.ª A',
                'course_id' => $course->id,
                'class_level_id' => $classLevel->classLevelId,
                'period' => 'manhã',
            ]);
            $classes[$level - 9] = $schoolClass;
            $assignments[$level - 9] = [];

            foreach ($subjects as $index => $subject) {
                $assignments[$level - 9][] = TeachingAssignment::create([
                    'professor_id' => $professors[$index]->id,
                    'subject_id' => $subject->id,
                    'school_class_id' => $schoolClass->id,
                    'academic_year_id' => $academicYear->id,
                ]);
            }
        }

        return compact('academicYear', 'nextAcademicYear', 'classes', 'assignments');
    }

    private function createRegistration(SchoolClass $schoolClass, string $studentId): Registration
    {
        return Registration::create([
            'fullName' => 'Ana Manuel',
            'studentId' => $studentId,
            'schoolClassId' => $schoolClass->id,
            'courseId' => $schoolClass->course_id,
            'gender' => 'Feminino',
        ]);
    }

    /**
     * @param  array<int, TeachingAssignment>  $assignments
     * @param  array<int, array<int, int>>  $missingTrimesters
     */
    private function createScores(
        Registration $registration,
        array $assignments,
        int $p1 = 12,
        int $p2 = 12,
        int $mac = 12,
        array $missingTrimesters = []
    ): void {
        foreach ($assignments as $assignment) {
            foreach ([1, 2, 3] as $trimester) {
                if (in_array($trimester, $missingTrimesters[$assignment->id] ?? [], true)) {
                    continue;
                }

                Score::create([
                    'registration_id' => $registration->id,
                    'teaching_assignment_id' => $assignment->id,
                    'trimester' => $trimester,
                    'p1' => $p1,
                    'p2' => $p2,
                    'mac' => $mac,
                ]);
            }
        }
    }

    /**
     * @param  array{
     *     academicYear: AcademicYear,
     *     classes: array<int, SchoolClass>,
     *     assignments: array<int, array<int, TeachingAssignment>>
     * }  $data
     */
    private function calculateForStudent(Registration $registration, array $data): YearResult
    {
        $this->post(route('yearResults.calculate'), [
            'academic_year_id' => $data['academicYear']->id,
            'school_class_id' => $registration->schoolClassId,
        ]);

        return YearResult::query()
            ->where('registration_id', $registration->id)
            ->where('academic_year_id', $data['academicYear']->id)
            ->firstOrFail();
    }
}
