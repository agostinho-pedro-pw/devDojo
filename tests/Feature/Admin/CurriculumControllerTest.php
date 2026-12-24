<?php

namespace Tests\Feature\Admin;

use App\Models\ClassLevel;
use App\Models\Course;
use App\Models\Curriculum;
use App\Models\Subject;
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

        $this->get(route('curriculums.index'))->assertOk()->assertSee('Matemática');
        $this->get(route('curriculums.create'))->assertOk()->assertSee('Adicionar ao Plano Curricular');
        $this->get(route('curriculums.show', $curriculum))->assertOk()->assertSee('Matemática');
        $this->get(route('curriculums.edit', $curriculum))->assertOk()->assertSee('Matemática');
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
}
