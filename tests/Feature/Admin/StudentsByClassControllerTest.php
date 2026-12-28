<?php

namespace Tests\Feature\Admin;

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
            '<td>1</td>',
            '<td>AL-001</td>',
            '<td>Ana</td>',
            '<td>2</td>',
            '<td>AL-002</td>',
            '<td>Zélia</td>',
        ], false);
        $response->assertSee('923000001')->assertSee('923000002');
        $response->assertSee('Detalhes')->assertSee('Imprimir lista');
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
            ->assertSee('Esta turma não corresponde aos filtros selecionados.')
            ->assertDontSee('Ana');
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
