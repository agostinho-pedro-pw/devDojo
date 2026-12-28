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

class CurriculumControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_multiple_disciplines_are_added_to_the_selected_course_and_class(): void
    {
        $course = Course::create(['courseCode' => 'INF', 'courseName' => 'Informática']);
        $classLevel = ClassLevel::create(['classLevelName' => '10.ª Classe']);
        $firstSubject = Subject::create(['name' => 'Matemática', 'code' => 'MAT']);
        $secondSubject = Subject::create(['name' => 'Física', 'code' => 'FIS']);

        $response = $this->post(route('curriculums.store'), [
            'course_id' => $course->id,
            'class_level_id' => $classLevel->classLevelId,
            'subject_ids' => [$firstSubject->id, $secondSubject->id],
        ]);

        $response->assertRedirectToRoute('curriculums.index');
        $this->assertDatabaseCount('curriculums', 2);
        $this->assertDatabaseHas('curriculums', [
            'course_id' => $course->id,
            'class_level_id' => $classLevel->classLevelId,
            'subject_id' => $firstSubject->id,
        ]);
        $this->assertDatabaseHas('curriculums', [
            'course_id' => $course->id,
            'class_level_id' => $classLevel->classLevelId,
            'subject_id' => $secondSubject->id,
        ]);
    }

    public function test_a_discipline_already_in_the_same_course_and_class_is_rejected(): void
    {
        $course = Course::create(['courseCode' => 'INF', 'courseName' => 'Informática']);
        $classLevel = ClassLevel::create(['classLevelName' => '10.ª Classe']);
        $subject = Subject::create(['name' => 'Matemática', 'code' => 'MAT']);
        Curriculum::create([
            'course_id' => $course->id,
            'class_level_id' => $classLevel->classLevelId,
            'subject_id' => $subject->id,
        ]);

        $response = $this->from(route('curriculums.create'))->post(route('curriculums.store'), [
            'course_id' => $course->id,
            'class_level_id' => $classLevel->classLevelId,
            'subject_ids' => [$subject->id],
        ]);

        $response->assertSessionHasErrors('subject_ids.0');
        $this->assertDatabaseCount('curriculums', 1);
    }

    public function test_curriculum_pages_render_for_an_existing_record(): void
    {
        $course = Course::create(['courseCode' => 'INF', 'courseName' => 'Informática']);
        $classLevel = ClassLevel::create(['classLevelName' => '10.ª Classe']);
        $subject = Subject::create(['name' => 'Matemática', 'code' => 'MAT']);
        $curriculum = Curriculum::create([
            'course_id' => $course->id,
            'class_level_id' => $classLevel->classLevelId,
            'subject_id' => $subject->id,
        ]);

        $this->get(route('curriculums.index'))
            ->assertOk()
            ->assertSee('Informática')
            ->assertSee('10.ª Classe')
            ->assertSee('1');
        $this->get(route('curriculums.create'))->assertOk()->assertSee('Adicionar ao Plano Curricular');
        $this->get(route('curriculums.show', $curriculum))->assertOk()->assertSee('Matemática');
        $this->get(route('curriculums.edit', $curriculum))->assertOk()->assertSee('Matemática');
    }

    public function test_curriculum_list_groups_disciplines_and_searches_by_subject(): void
    {
        $course = Course::create(['courseCode' => 'INF', 'courseName' => 'Informática']);
        $classLevel = ClassLevel::create(['classLevelName' => '10.ª Classe']);
        $mathematics = Subject::create(['name' => 'Matemática', 'code' => 'MAT']);
        $physics = Subject::create(['name' => 'Física', 'code' => 'FIS']);
        $otherCourse = Course::create(['courseCode' => 'GES', 'courseName' => 'Gestão']);
        $otherClassLevel = ClassLevel::create(['classLevelName' => '11.ª Classe']);
        $biology = Subject::create(['name' => 'Biologia', 'code' => 'BIO']);

        foreach ([$mathematics, $physics] as $subject) {
            Curriculum::create([
                'course_id' => $course->id,
                'class_level_id' => $classLevel->classLevelId,
                'subject_id' => $subject->id,
            ]);
        }
        Curriculum::create([
            'course_id' => $otherCourse->id,
            'class_level_id' => $otherClassLevel->classLevelId,
            'subject_id' => $mathematics->id,
        ]);
        Curriculum::create([
            'course_id' => $otherCourse->id,
            'class_level_id' => $otherClassLevel->classLevelId,
            'subject_id' => $biology->id,
        ]);

        $response = $this->get(route('curriculums.index', [
            'course_id' => $course->id,
            'class_level_id' => $classLevel->classLevelId,
            'search' => 'Matemática',
        ]));

        $response->assertOk()
            ->assertSee('Informática')
            ->assertSee('10.ª Classe')
            ->assertSee('2')
            ->assertDontSee('Física')
            ->assertDontSee('Biologia');
    }

    public function test_curriculum_list_is_sorted_by_course_then_class(): void
    {
        $arts = Course::create(['courseCode' => 'ART', 'courseName' => 'Artes']);
        $informatics = Course::create(['courseCode' => 'INF', 'courseName' => 'Informática']);
        $firstClass = ClassLevel::create(['classLevelName' => 'A Classe']);
        $secondClass = ClassLevel::create(['classLevelName' => 'B Classe']);
        $curriculumData = [
            [$informatics, $firstClass, 'Física', 'FIS'],
            [$arts, $secondClass, 'Química', 'QUI'],
            [$arts, $firstClass, 'Matemática', 'MAT'],
        ];

        foreach ($curriculumData as [$course, $classLevel, $subjectName, $subjectCode]) {
            $subject = Subject::create(['name' => $subjectName, 'code' => $subjectCode]);
            Curriculum::create([
                'course_id' => $course->id,
                'class_level_id' => $classLevel->classLevelId,
                'subject_id' => $subject->id,
            ]);
        }

        $this->get(route('curriculums.index'))
            ->assertOk()
            ->assertViewHas('curriculums', fn ($curriculums): bool => $curriculums
                ->map(fn (Curriculum $curriculum): string => $curriculum->course->courseName.'|'.$curriculum->classLevel->classLevelName)
                ->all() === [
                    'Artes|A Classe',
                    'Artes|B Classe',
                    'Informática|A Classe',
                ]);
    }

    public function test_plan_details_show_all_subjects_and_prefill_the_add_form(): void
    {
        $course = Course::create(['courseCode' => 'INF', 'courseName' => 'Informática']);
        $classLevel = ClassLevel::create(['classLevelName' => '10.ª Classe']);
        $mathematics = Subject::create(['name' => 'Matemática', 'code' => 'MAT']);
        $physics = Subject::create(['name' => 'Física', 'code' => 'FIS']);
        $curriculum = Curriculum::create([
            'course_id' => $course->id,
            'class_level_id' => $classLevel->classLevelId,
            'subject_id' => $mathematics->id,
        ]);
        Curriculum::create([
            'course_id' => $course->id,
            'class_level_id' => $classLevel->classLevelId,
            'subject_id' => $physics->id,
        ]);

        $this->get(route('curriculums.show', $curriculum))
            ->assertOk()
            ->assertSee('Matemática')
            ->assertSee('Física')
            ->assertSee('Adicionar disciplina');

        $response = $this->get(route('curriculums.create', [
            'course_id' => $course->id,
            'class_level_id' => $classLevel->classLevelId,
        ]));

        $response->assertOk()
            ->assertSee('value="'.$course->id.'"', false)
            ->assertSee('value="'.$classLevel->classLevelId.'"', false);
        $this->assertMatchesRegularExpression(
            "/value=\"{$course->id}\"\\s+selected/",
            $response->getContent()
        );
        $this->assertMatchesRegularExpression(
            "/value=\"{$classLevel->classLevelId}\"\\s+selected/",
            $response->getContent()
        );
    }

    public function test_curriculum_entry_can_be_updated_and_deleted(): void
    {
        $course = Course::create(['courseCode' => 'INF', 'courseName' => 'Informática']);
        $classLevel = ClassLevel::create(['classLevelName' => '10.ª Classe']);
        $subject = Subject::create(['name' => 'Matemática', 'code' => 'MAT']);
        $updatedSubject = Subject::create(['name' => 'Física', 'code' => 'FIS']);
        $curriculum = Curriculum::create([
            'course_id' => $course->id,
            'class_level_id' => $classLevel->classLevelId,
            'subject_id' => $subject->id,
        ]);

        $response = $this->put(route('curriculums.update', $curriculum), [
            'course_id' => $course->id,
            'class_level_id' => $classLevel->classLevelId,
            'subject_id' => $updatedSubject->id,
        ]);

        $response->assertRedirectToRoute('curriculums.index');
        $this->assertDatabaseHas('curriculums', [
            'id' => $curriculum->id,
            'subject_id' => $updatedSubject->id,
        ]);

        $this->delete(route('curriculums.destroy', $curriculum))
            ->assertRedirectToRoute('curriculums.index');
        $this->assertDatabaseMissing('curriculums', ['id' => $curriculum->id]);
    }

    public function test_deleting_a_plan_removes_all_its_disciplines(): void
    {
        $course = Course::create(['courseCode' => 'INF', 'courseName' => 'Informática']);
        $classLevel = ClassLevel::create(['classLevelName' => '10.ª Classe']);
        $mathematics = Subject::create(['name' => 'Matemática', 'code' => 'MAT']);
        $physics = Subject::create(['name' => 'Física', 'code' => 'FIS']);
        $curriculum = Curriculum::create([
            'course_id' => $course->id,
            'class_level_id' => $classLevel->classLevelId,
            'subject_id' => $mathematics->id,
        ]);
        Curriculum::create([
            'course_id' => $course->id,
            'class_level_id' => $classLevel->classLevelId,
            'subject_id' => $physics->id,
        ]);

        $this->delete(route('curriculums.destroy', $curriculum))
            ->assertRedirectToRoute('curriculums.index');

        $this->assertDatabaseCount('curriculums', 0);
    }

    public function test_plan_and_discipline_cannot_be_deleted_when_assignments_exist(): void
    {
        $data = $this->createCurriculumWithAssignment();
        $otherSubject = Subject::create(['name' => 'Física', 'code' => 'FIS']);
        Curriculum::create([
            'course_id' => $data['course']->id,
            'class_level_id' => $data['classLevel']->classLevelId,
            'subject_id' => $otherSubject->id,
        ]);

        $this->from(route('curriculums.show', $data['curriculum']))
            ->delete(route('curriculums.destroySubject', $data['curriculum']))
            ->assertRedirectToRoute('curriculums.show', $data['curriculum'])
            ->assertSessionHas('error', 'Não é possível remover esta disciplina porque existem notas ou atribuições associadas.');

        $this->assertDatabaseHas('curriculums', ['id' => $data['curriculum']->id]);

        $this->from(route('curriculums.index'))
            ->delete(route('curriculums.destroy', $data['curriculum']))
            ->assertRedirectToRoute('curriculums.index')
            ->assertSessionHas('error', 'Não é possível eliminar este plano curricular porque existem notas ou atribuições associadas.');

        $this->assertDatabaseCount('curriculums', 2);
    }

    public function test_removing_a_discipline_keeps_the_other_disciplines_in_its_plan(): void
    {
        $course = Course::create(['courseCode' => 'INF', 'courseName' => 'Informática']);
        $classLevel = ClassLevel::create(['classLevelName' => '10.ª Classe']);
        $mathematics = Subject::create(['name' => 'Matemática', 'code' => 'MAT']);
        $physics = Subject::create(['name' => 'Física', 'code' => 'FIS']);
        $curriculum = Curriculum::create([
            'course_id' => $course->id,
            'class_level_id' => $classLevel->classLevelId,
            'subject_id' => $mathematics->id,
        ]);
        $otherCurriculum = Curriculum::create([
            'course_id' => $course->id,
            'class_level_id' => $classLevel->classLevelId,
            'subject_id' => $physics->id,
        ]);

        $this->delete(route('curriculums.destroySubject', $curriculum))
            ->assertRedirectToRoute('curriculums.index');

        $this->assertDatabaseMissing('curriculums', ['id' => $curriculum->id]);
        $this->assertDatabaseHas('curriculums', ['id' => $otherCurriculum->id]);
    }

    /**
     * @return array{
     *     course: Course,
     *     classLevel: ClassLevel,
     *     curriculum: Curriculum,
     *     teachingAssignment: TeachingAssignment
     * }
     */
    private function createCurriculumWithAssignment(): array
    {
        $course = Course::create(['courseCode' => 'INF', 'courseName' => 'Informática']);
        $classLevel = ClassLevel::create(['classLevelName' => '10.ª Classe']);
        $subject = Subject::create(['name' => 'Matemática', 'code' => 'MAT']);
        $curriculum = Curriculum::create([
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
        $schoolClass = SchoolClass::create([
            'className' => '10.ª A',
            'course_id' => $course->id,
            'class_level_id' => $classLevel->classLevelId,
            'period' => 'manhã',
        ]);
        $academicYear = AcademicYear::firstOrCreate(['designation' => '2026/2027']);
        $teachingAssignment = TeachingAssignment::create([
            'professor_id' => $professor->id,
            'subject_id' => $subject->id,
            'school_class_id' => $schoolClass->id,
            'academic_year_id' => $academicYear->id,
        ]);

        return compact('course', 'classLevel', 'curriculum', 'teachingAssignment');
    }
}
