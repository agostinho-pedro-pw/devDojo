<?php

namespace Tests\Feature\Admin;

use App\Models\AcademicYear;
use App\Models\ClassLevel;
use App\Models\Course;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchoolClassControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_generates_names_on_the_server_and_assigns_letters_across_periods(): void
    {
        $this->actingAs(User::factory()->create());
        $data = $this->classFormData();

        $this->get(route('schoolClasses.create'))
            ->assertOk()
            ->assertSee('Nome da turma')
            ->assertSee('readonly', false);

        $this->post(route('schoolClasses.store'), [
            ...$data,
            'period' => 'manha',
            'className' => 'Nome fornecido pelo navegador',
        ])->assertRedirect(route('schoolClasses.index'));

        $this->post(route('schoolClasses.store'), [
            ...$data,
            'period' => 'tarde',
            'className' => 'Outro nome fornecido pelo navegador',
        ])->assertRedirect(route('schoolClasses.index'));

        $this->assertDatabaseHas('school_classes', [
            'className' => 'EIE 10.ª A M',
            'course_id' => $data['course_id'],
            'class_level_id' => $data['class_level_id'],
            'academic_year_id' => $data['academic_year_id'],
            'period' => 'manha',
        ]);
        $this->assertDatabaseHas('school_classes', [
            'className' => 'EIE 10.ª B T',
            'course_id' => $data['course_id'],
            'class_level_id' => $data['class_level_id'],
            'academic_year_id' => $data['academic_year_id'],
            'period' => 'tarde',
        ]);
    }

    public function test_preview_and_update_reuse_the_current_class_letter(): void
    {
        $this->actingAs(User::factory()->create());
        $data = $this->classFormData();
        $schoolClass = SchoolClass::query()->create([
            ...$data,
            'className' => 'EIE 10.ª A M',
            'period' => 'manha',
        ]);
        SchoolClass::query()->create([
            ...$data,
            'className' => 'EIE 10.ª B T',
            'period' => 'tarde',
        ]);

        $this->get(route('schoolClasses.edit', $schoolClass))
            ->assertOk()
            ->assertSee('Nome da turma')
            ->assertSee('readonly', false);

        $this->get(route('schoolClasses.previewName', [
            ...$data,
            'period' => 'tarde',
            'school_class_id' => $schoolClass->id,
        ]))->assertOk()->assertJson(['className' => 'EIE 10.ª A T']);

        $this->put(route('schoolClasses.update', $schoolClass), [
            ...$data,
            'period' => 'tarde',
            'className' => 'Nome adulterado',
        ])->assertRedirect(route('schoolClasses.index'));

        $this->assertDatabaseHas('school_classes', [
            'id' => $schoolClass->id,
            'className' => 'EIE 10.ª A T',
            'period' => 'tarde',
        ]);
    }

    /**
     * @return array{course_id: int, class_level_id: int, academic_year_id: int}
     */
    private function classFormData(): array
    {
        return [
            'course_id' => Course::query()->create([
                'courseCode' => 'EIE',
                'courseName' => 'Electrotecnia',
            ])->id,
            'class_level_id' => ClassLevel::query()->create([
                'classLevelName' => '10.ª Classe',
            ])->classLevelId,
            'academic_year_id' => AcademicYear::query()->create([
                'designation' => '2026/2027',
            ])->id,
        ];
    }
}
