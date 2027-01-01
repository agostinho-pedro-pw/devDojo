<?php

namespace Tests\Feature\Admin;

use App\Http\Controllers\Admin\StudentsByClassController;
use App\Models\AcademicYear;
use App\Models\ClassLevel;
use App\Models\Course;
use App\Models\Professor;
use App\Models\Registration;
use App\Models\Room;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\TeachingAssignment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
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
            'academic_year_id' => $data['academicYear']->id,
            'gender' => 'Feminino',
            'guardianPhone' => '923000002',
        ]);
        Registration::create([
            'fullName' => 'Ana',
            'studentId' => 'AL-001',
            'schoolClassId' => $data['schoolClass']->id,
            'academic_year_id' => $data['academicYear']->id,
            'gender' => 'Feminino',
            'guardianPhone' => '923000001',
        ]);

        $response = $this->get(route('studentsByClass.index', [
            'academic_year_id' => $data['academicYear']->id,
            'school_class_id' => $data['schoolClass']->id,
        ]));

        $response->assertOk()->assertSeeInOrder([
            '<td>AL-001</td>',
            '<td>Ana</td>',
            '<td>AL-002</td>',
            '<td>Zélia</td>',
        ], false);
        $response->assertSee('923000001')->assertSee('923000002');
        $response->assertSee('Detalhes')->assertSee('Imprimir lista');
    }

    public function test_default_list_includes_current_year_students_without_a_class(): void
    {
        $data = $this->createAssignmentData();
        $otherAcademicYear = AcademicYear::create(['designation' => '2027/2028']);

        Registration::create([
            'fullName' => 'Ana',
            'studentId' => 'AL-00126',
            'academic_year_id' => $data['academicYear']->id,
        ]);
        Registration::create([
            'fullName' => 'Beatriz',
            'studentId' => 'AL-00226',
            'schoolClassId' => $data['schoolClass']->id,
            'academic_year_id' => $data['academicYear']->id,
        ]);
        Registration::create([
            'fullName' => 'Zélia de outro ano',
            'studentId' => 'AL-00326',
            'schoolClassId' => $data['schoolClass']->id,
            'academic_year_id' => $otherAcademicYear->id,
        ]);

        $response = $this->get(route('studentsByClass.index'));

        $response->assertOk()
            ->assertSeeInOrder([
                '<td>AL-00126</td>',
                '<td>Ana</td>',
                '<td>Sem turma</td>',
                '<td>AL-00226</td>',
                '<td>Beatriz</td>',
            ], false)
            ->assertSee('Mostrando 2 de 2')
            ->assertDontSee('Zélia de outro ano')
            ->assertDontSee('Limpar')
            ->assertViewHas('registrations', fn ($registrations) => $registrations->total() === 2);
    }

    public function test_search_and_filters_apply_before_pagination_and_remain_on_the_next_page(): void
    {
        $data = $this->createAssignmentData();
        $otherAcademicYear = AcademicYear::create(['designation' => '2027/2028']);

        for ($number = 1; $number <= 12; $number++) {
            Registration::create([
                'fullName' => sprintf('Aluno %02d', $number),
                'studentId' => sprintf('AL-%03d26', $number),
                'schoolClassId' => $data['schoolClass']->id,
                'academic_year_id' => $data['academicYear']->id,
            ]);
        }

        Registration::create([
            'fullName' => 'Aluno sem turma',
            'studentId' => 'AL-01326',
            'academic_year_id' => $data['academicYear']->id,
        ]);
        Registration::create([
            'fullName' => 'Aluno de outro ano',
            'studentId' => 'AL-01426',
            'schoolClassId' => $data['schoolClass']->id,
            'academic_year_id' => $otherAcademicYear->id,
        ]);

        $filters = [
            'academic_year_id' => $data['academicYear']->id,
            'school_class_id' => $data['schoolClass']->id,
            'search' => 'Aluno',
        ];
        $firstPage = $this->get(route('studentsByClass.index', $filters));

        $firstPage->assertOk()
            ->assertSee('Aluno 01')
            ->assertSee('Aluno 10')
            ->assertDontSee('Aluno 11')
            ->assertSeeInOrder([
                '<td>1</td>',
                '<td>',
                '<td>AL-00126</td>',
            ], false)
            ->assertSee('Mostrando 10 de 12')
            ->assertSee('Anterior')
            ->assertSee('Seguinte')
            ->assertSee('search=Aluno')
            ->assertSee('Limpar')
            ->assertViewHas('registrations', fn ($registrations) => $registrations->total() === 12);

        $secondPage = $this->get(route('studentsByClass.index', $filters + ['page' => 2]));

        $secondPage->assertOk()
            ->assertSee('Aluno 11')
            ->assertSee('Aluno 12')
            ->assertDontSee('Aluno 01')
            ->assertSeeInOrder([
                '<td>11</td>',
                '<td>',
                '<td>AL-01126</td>',
            ], false)
            ->assertSee('value="Aluno"', false)
            ->assertSee('action="'.route('studentsByClass.index').'" method="GET"', false)
            ->assertViewHas('registrations', fn ($registrations) => $registrations->currentPage() === 2
                && $registrations->total() === 12);
    }

    public function test_search_matches_the_student_number(): void
    {
        $data = $this->createAssignmentData();
        Registration::create([
            'fullName' => 'Estudante encontrado',
            'studentId' => 'AL-04226',
            'schoolClassId' => $data['schoolClass']->id,
            'academic_year_id' => $data['academicYear']->id,
        ]);
        Registration::create([
            'fullName' => 'Outro estudante',
            'studentId' => 'AL-04326',
            'schoolClassId' => $data['schoolClass']->id,
            'academic_year_id' => $data['academicYear']->id,
        ]);

        $response = $this->get(route('studentsByClass.index', ['search' => '04226']));

        $response->assertOk()
            ->assertSee('Estudante encontrado')
            ->assertDontSee('Outro estudante');
    }

    public function test_student_pdf_contains_all_results_matching_the_filters(): void
    {
        $data = $this->createAssignmentData();
        for ($number = 1; $number <= 12; $number++) {
            Registration::create([
                'fullName' => sprintf('Matriculado %02d', $number),
                'studentId' => sprintf('AL-%03d26', $number),
                'schoolClassId' => $data['schoolClass']->id,
                'academic_year_id' => $data['academicYear']->id,
            ]);
        }

        $response = $this->get(route('studentsByClass.pdf', [
            'academic_year_id' => $data['academicYear']->id,
            'school_class_id' => $data['schoolClass']->id,
            'search' => 'Matriculado',
            'page' => 2,
        ]));

        $response->assertOk()->assertHeader('content-type', 'application/pdf');

        $request = Request::create('/students-by-class/pdf', 'GET', [
            'academic_year_id' => $data['academicYear']->id,
            'school_class_id' => $data['schoolClass']->id,
            'search' => 'Matriculado',
            'page' => 2,
        ]);
        $request->setUserResolver(fn () => auth()->user());
        $exportData = app(StudentsByClassController::class)->pageData($request, false);

        $this->assertCount(12, $exportData['registrations']);
        $this->assertSame(
            ['Matriculado 01', 'Matriculado 02', 'Matriculado 03', 'Matriculado 04',
                'Matriculado 05', 'Matriculado 06', 'Matriculado 07', 'Matriculado 08',
                'Matriculado 09', 'Matriculado 10', 'Matriculado 11', 'Matriculado 12'],
            $exportData['registrations']->pluck('fullName')->all()
        );
    }

    public function test_class_is_not_listed_for_a_year_without_an_assignment(): void
    {
        $data = $this->createAssignmentData();
        $otherAcademicYear = AcademicYear::create(['designation' => '2027/2028']);
        Registration::create([
            'fullName' => 'Ana',
            'studentId' => 'AL-003',
            'schoolClassId' => $data['schoolClass']->id,
            'academic_year_id' => $data['academicYear']->id,
            'gender' => 'Feminino',
        ]);

        $response = $this->get(route('studentsByClass.index', [
            'academic_year_id' => $otherAcademicYear->id,
            'school_class_id' => $data['schoolClass']->id,
        ]));

        $response->assertOk()
            ->assertSee('Nenhum aluno encontrado')
            ->assertDontSee('<td>Ana</td>', false);
    }

    public function test_default_year_lists_classes_without_assignments_with_vacancies(): void
    {
        $data = $this->createAssignmentData();
        $schoolClass = SchoolClass::create([
            'className' => '10.ª B',
            'course_id' => $data['schoolClass']->course_id,
            'class_level_id' => $data['schoolClass']->class_level_id,
            'room_id' => $data['schoolClass']->room_id,
            'period' => 'tarde',
            'academic_year_id' => $data['academicYear']->id,
        ]);

        $response = $this->get(route('studentsByClass.index'));

        $response->assertOk()
            ->assertSee('10.ª A')
            ->assertSee('10.ª B')
            ->assertSee('35 vagas')
            ->assertViewHas('academicYearId', (string) $data['academicYear']->id)
            ->assertViewHas('schoolClasses', fn ($classes) => $classes->contains('id', $schoolClass->id));
    }

    public function test_course_and_class_are_not_filters_and_turmas_show_course_shift_and_vacancies(): void
    {
        $data = $this->createAssignmentData();
        $otherCourse = Course::create(['courseCode' => 'CG', 'courseName' => 'Contabilidade']);
        $otherClassLevel = ClassLevel::create(['classLevelName' => '11.ª Classe']);
        $otherSchoolClass = SchoolClass::create([
            'className' => '11.ª A',
            'course_id' => $otherCourse->id,
            'class_level_id' => $otherClassLevel->classLevelId,
            'room_id' => $data['schoolClass']->room_id,
            'period' => 'tarde',
            'academic_year_id' => $data['academicYear']->id,
        ]);

        $this->get(route('studentsByClass.index', [
            'course_id' => $data['schoolClass']->course_id,
            'class_level_id' => $data['schoolClass']->class_level_id,
        ]))
            ->assertOk()
            ->assertSee($data['schoolClass']->className)
            ->assertSee($otherSchoolClass->className)
            ->assertSee('Contabilidade')
            ->assertSee('Tarde')
            ->assertSee('35 vagas')
            ->assertDontSee('name="course_id"')
            ->assertDontSee('name="class_level_id"')
            ->assertDontSee('Adicionar ou mudar aluno');
    }

    /**
     * @return array{schoolClass: SchoolClass, academicYear: AcademicYear}
     */
    private function createAssignmentData(): array
    {
        $academicYear = AcademicYear::query()->firstOrCreate(['designation' => '2026/2027']);
        $course = Course::create(['courseCode' => 'INF', 'courseName' => 'Informática']);
        $classLevel = ClassLevel::create(['classLevelName' => '10.ª Classe']);
        $room = Room::create(['designation' => 'Sala Teste', 'capacity' => 35]);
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
            'room_id' => $room->room_id,
            'period' => 'manhã',
            'academic_year_id' => $academicYear->id,
        ]);
        TeachingAssignment::create([
            'professor_id' => $professor->id,
            'subject_id' => $subject->id,
            'school_class_id' => $schoolClass->id,
            'academic_year_id' => $academicYear->id,
        ]);

        return compact('schoolClass', 'academicYear');
    }
}
