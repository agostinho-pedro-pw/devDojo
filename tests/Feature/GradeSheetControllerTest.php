<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\ClassLevel;
use App\Models\Course;
use App\Models\Curriculum;
use App\Models\Professor;
use App\Models\Registration;
use App\Models\SchoolClass;
use App\Models\Score;
use App\Models\Subject;
use App\Models\TeachingAssignment;
use App\Models\User;
use App\Models\YearResult;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GradeSheetControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_grade_sheet_shows_scores_created_by_seeders(): void
    {
        $this->seed(DatabaseSeeder::class);
        $assignment = TeachingAssignment::query()
            ->with('schoolClass')
            ->whereHas('academicYear', fn (Builder $query) => $query
                ->where('designation', '2026/2027'))
            ->firstOrFail();
        $registration = Registration::query()
            ->where('schoolClassId', $assignment->school_class_id)
            ->orderBy('fullName')
            ->firstOrFail();
        $score = Score::query()
            ->where('registration_id', $registration->id)
            ->where('teaching_assignment_id', $assignment->id)
            ->where('trimester', 1)
            ->firstOrFail();

        $this->get(route('gradeSheet.index', [
            'academic_year_id' => $assignment->academic_year_id,
            'school_class_id' => $assignment->school_class_id,
            'period' => 1,
        ]))
            ->assertOk()
            ->assertSee($registration->studentId)
            ->assertSee($registration->fullName)
            ->assertSee('NNL')
            ->assertSee(number_format((float) $score->p2, 2, ',', '.'))
            ->assertSee(number_format((float) $score->mac, 2, ',', '.'))
            ->assertSee('sgSchool')
            ->assertSee('MAC')
            ->assertSee('P1')
            ->assertSee('P2')
            ->assertSee('Média');
    }

    public function test_grade_sheet_lists_all_classes_for_the_selected_academic_year(): void
    {
        $data = $this->createGradeSheetData();
        $classWithoutAssignments = SchoolClass::create([
            'className' => '10.ª B',
            'course_id' => $data['schoolClass']->course_id,
            'class_level_id' => $data['schoolClass']->class_level_id,
            'period' => 'tarde',
            'academic_year_id' => $data['academicYear']->id,
        ]);
        $otherCourse = Course::create(['courseCode' => 'SCI', 'courseName' => 'Ciências']);
        $anotherClass = SchoolClass::create([
            'className' => '10.ª C',
            'course_id' => $otherCourse->id,
            'class_level_id' => $data['schoolClass']->class_level_id,
            'period' => 'noite',
            'academic_year_id' => $data['academicYear']->id,
        ]);
        $otherAcademicYear = AcademicYear::create(['designation' => '2025/2026']);
        $otherYearClass = SchoolClass::create([
            'className' => '9.ª A',
            'course_id' => $data['schoolClass']->course_id,
            'class_level_id' => $data['schoolClass']->class_level_id,
            'period' => 'manha',
            'academic_year_id' => $otherAcademicYear->id,
        ]);

        $this->get(route('gradeSheet.index'))
            ->assertOk()
            ->assertViewHas('academicYearId', (string) $data['academicYear']->id)
            ->assertViewHas(
                'schoolClasses',
                fn ($classes) => $classes->modelKeys() === [
                    $data['schoolClass']->id,
                    $classWithoutAssignments->id,
                    $anotherClass->id,
                    $data['nextClass']->id,
                ]
            )
            ->assertSee('10.ª A - Informática - Manhã')
            ->assertSee('10.ª B - Informática - Tarde')
            ->assertSee('10.ª C - Ciências - Noite')
            ->assertSee('11.ª A - Informática - Manhã')
            ->assertSee('9.ª A - Informática - Manhã')
            ->assertSee('data-academic-year-id="'.$otherAcademicYear->id.'"', false);
    }

    public function test_grade_sheet_keeps_searched_values_and_shows_clear_button(): void
    {
        $data = $this->createGradeSheetData();

        $this->get(route('gradeSheet.index', [
            'academic_year_id' => $data['academicYear']->id,
            'school_class_id' => $data['schoolClass']->id,
            'period' => '2',
        ]))
            ->assertOk()
            ->assertViewHas('academicYearId', (string) $data['academicYear']->id)
            ->assertViewHas('schoolClassId', (string) $data['schoolClass']->id)
            ->assertViewHas('period', '2')
            ->assertSee('href="'.route('gradeSheet.index').'"', false)
            ->assertSee('Listar');
    }

    public function test_grade_sheet_initial_page_has_final_period_and_no_list_button(): void
    {
        $data = $this->createGradeSheetData();
        $registration = $this->createRegistration($data['schoolClass'], 'AL-010', 'Ana');

        $this->get(route('gradeSheet.index'))
            ->assertOk()
            ->assertViewHas('period', 'final')
            ->assertDontSee('Listar')
            ->assertSee($registration->fullName);
    }

    public function test_grade_sheet_explains_when_no_classes_match_the_filters(): void
    {
        $otherAcademicYear = AcademicYear::create(['designation' => '2024/2025']);

        $this->get(route('gradeSheet.index', [
            'academic_year_id' => $otherAcademicYear->id,
        ]))
            ->assertOk()
            ->assertSee('Não existem turmas para o ano lectivo seleccionado.');
    }

    public function test_selecting_a_class_without_a_period_shows_its_final_averages(): void
    {
        $data = $this->createGradeSheetData();
        $registration = $this->createRegistration($data['schoolClass'], 'AL-009', 'Ana');
        $this->createScores($registration, $data['assignment'], 12, 14, 13);

        $this->get(route('gradeSheet.index', [
            'academic_year_id' => $data['academicYear']->id,
            'school_class_id' => $data['schoolClass']->id,
        ]))
            ->assertOk()
            ->assertSee('Pauta final')
            ->assertSee('Matemática')
            ->assertSee('13,00')
            ->assertSee('Aprovado');
    }

    public function test_final_grade_sheet_uses_historical_results_for_promoted_students(): void
    {
        $data = $this->createGradeSheetData();
        $approved = $this->createRegistration($data['schoolClass'], 'AL-001', 'Ana');
        $failed = $this->createRegistration($data['schoolClass'], 'AL-002', 'Bento');
        $incomplete = $this->createRegistration($data['schoolClass'], 'AL-003', 'Carlos');
        $approved->update(['schoolClassId' => $data['nextClass']->id]);

        $this->createScores($approved, $data['assignment'], 12, 14, 13);
        $this->createScores($failed, $data['assignment'], 12, 14, 13);
        $this->createScores($incomplete, $data['assignment'], 12, 14, 13, [3]);

        foreach (range(1, 16) as $day) {
            Attendance::create([
                'registration_id' => $failed->id,
                'teaching_assignment_id' => $data['assignment']->id,
                'date' => sprintf('2026-10-%02d', $day),
                'justified' => false,
            ]);
        }

        foreach ([
            [$approved, YearResult::APPROVED],
            [$failed, YearResult::FAILED],
            [$incomplete, YearResult::INCOMPLETE],
        ] as [$registration, $result]) {
            YearResult::create([
                'registration_id' => $registration->id,
                'academic_year_id' => $data['academicYear']->id,
                'school_class_id' => $data['schoolClass']->id,
                'result' => $result,
                'confirmed_at' => now(),
            ]);
        }

        $this->get(route('gradeSheet.index', [
            'academic_year_id' => $data['academicYear']->id,
            'school_class_id' => $data['schoolClass']->id,
            'period' => 'final',
        ]))
            ->assertOk()
            ->assertSeeInOrder(['Ana', 'Bento', 'Carlos'])
            ->assertSee('13,00')
            ->assertSee('Aprovado')
            ->assertSee('Reprovado')
            ->assertSee('Em curso')
            ->assertSee('Total de aprovados: 1')
            ->assertSee('Total de reprovados: 1')
            ->assertSee('Total de alunos em curso: 1');
    }

    public function test_grade_sheet_shows_missing_scores_and_highlights_scores_below_ten(): void
    {
        $data = $this->createGradeSheetData();
        $studentWithScore = $this->createRegistration($data['schoolClass'], 'AL-004', 'Ana');
        $studentWithoutScore = $this->createRegistration($data['schoolClass'], 'AL-005', 'Bento');
        Score::create([
            'registration_id' => $studentWithScore->id,
            'teaching_assignment_id' => $data['assignment']->id,
            'trimester' => 1,
            'p1' => 8,
            'p2' => 10,
            'mac' => 9,
        ]);

        $this->get(route('gradeSheet.index', [
            'academic_year_id' => $data['academicYear']->id,
            'school_class_id' => $data['schoolClass']->id,
            'period' => 1,
        ]))
            ->assertOk()
            ->assertSee('9,00')
            ->assertSee('8,00')
            ->assertSee('NNL')
            ->assertSee('text-danger', false);
    }

    public function test_grade_sheet_can_be_downloaded_as_pdf(): void
    {
        $data = $this->createGradeSheetData();
        $this->createRegistration($data['schoolClass'], 'AL-006', 'Ana');

        $this->get(route('gradeSheet.pdf', [
            'academic_year_id' => $data['academicYear']->id,
            'school_class_id' => $data['schoolClass']->id,
            'period' => 'final',
        ]))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_grade_sheet_and_pdf_support_every_period(): void
    {
        $data = $this->createGradeSheetData();
        $registration = $this->createRegistration($data['schoolClass'], 'AL-011', 'Bento');
        $this->createScores($registration, $data['assignment'], 12, 14, 13);

        foreach (['1', '2', '3', 'final'] as $period) {
            $filters = [
                'academic_year_id' => $data['academicYear']->id,
                'school_class_id' => $data['schoolClass']->id,
                'period' => $period,
            ];

            $this->get(route('gradeSheet.index', $filters))
                ->assertOk()
                ->assertViewHas('period', $period)
                ->assertSee($registration->fullName);

            $this->get(route('gradeSheet.pdf', $filters))
                ->assertOk()
                ->assertHeader('content-type', 'application/pdf');
        }
    }

    /**
     * @return array{
     *     academicYear: AcademicYear,
     *     schoolClass: SchoolClass,
     *     nextClass: SchoolClass,
     *     assignment: TeachingAssignment
     * }
     */
    private function createGradeSheetData(): array
    {
        $course = Course::create(['courseCode' => 'INF', 'courseName' => 'Informática']);
        $academicYear = AcademicYear::query()->firstOrCreate(['designation' => '2026/2027']);
        $classLevel = ClassLevel::create(['classLevelName' => '10.ª Classe']);
        $nextClassLevel = ClassLevel::create(['classLevelName' => '11.ª Classe']);
        $schoolClass = SchoolClass::create([
            'className' => '10.ª A',
            'course_id' => $course->id,
            'class_level_id' => $classLevel->classLevelId,
            'period' => 'manhã',
            'academic_year_id' => $academicYear->id,
        ]);
        $nextClass = SchoolClass::create([
            'className' => '11.ª A',
            'course_id' => $course->id,
            'class_level_id' => $nextClassLevel->classLevelId,
            'period' => 'manhã',
            'academic_year_id' => $academicYear->id,
        ]);
        $subject = Subject::create(['name' => 'Matemática', 'code' => 'MAT']);
        Curriculum::create([
            'course_id' => $course->id,
            'class_level_id' => $classLevel->classLevelId,
            'subject_id' => $subject->id,
        ]);
        $professor = Professor::create([
            'subject_id' => $subject->id,
            'fullName' => 'Professor de Matemática',
            'idCard' => 'ID-1',
            'status' => 'active',
        ]);
        $assignment = TeachingAssignment::create([
            'professor_id' => $professor->id,
            'subject_id' => $subject->id,
            'school_class_id' => $schoolClass->id,
            'academic_year_id' => $academicYear->id,
        ]);

        return compact('academicYear', 'schoolClass', 'nextClass', 'assignment');
    }

    private function createRegistration(
        SchoolClass $schoolClass,
        string $studentId,
        string $fullName
    ): Registration {
        return Registration::create([
            'fullName' => $fullName,
            'studentId' => $studentId,
            'courseId' => $schoolClass->course_id,
            'schoolClassId' => $schoolClass->id,
            'academic_year_id' => $schoolClass->academic_year_id,
            'gender' => 'Feminino',
        ]);
    }

    private function createScores(
        Registration $registration,
        TeachingAssignment $assignment,
        int $p1,
        int $p2,
        int $mac,
        array $missingTrimesters = []
    ): void {
        foreach ([1, 2, 3] as $trimester) {
            if (in_array($trimester, $missingTrimesters, true)) {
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
