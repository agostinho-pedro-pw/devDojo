<?php

namespace Tests\Feature;

use App\Models\ClassLevel;
use App\Models\Course;
use App\Models\Room;
use App\Models\SchoolClass;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class RoomAndSchoolClassCrudTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_room_form_persists_schema_fields_and_can_be_updated(): void
    {
        $this->get(route('rooms.create'))
            ->assertOk()
            ->assertSee('name="designation"', false)
            ->assertSee('name="capacity"', false);

        $this->post(route('rooms.store'), [
            'designation' => 'Sala 12',
            'capacity' => 30,
        ])->assertRedirect(route('rooms.index'));

        $room = Room::query()->firstOrFail();

        $this->assertDatabaseHas('rooms', [
            'room_id' => $room->room_id,
            'designation' => 'Sala 12',
            'capacity' => 30,
        ]);

        $this->get(route('rooms.edit', $room))
            ->assertOk()
            ->assertSee('name="designation"', false)
            ->assertSee('name="capacity"', false);

        $this->put(route('rooms.update', $room), [
            'designation' => 'Sala 13',
            'capacity' => 35,
        ])->assertRedirect(route('rooms.index'));

        $this->assertDatabaseHas('rooms', [
            'room_id' => $room->room_id,
            'designation' => 'Sala 13',
            'capacity' => 35,
        ]);
    }

    public function test_school_class_crud_uses_schema_fields_and_room_and_class_level_relations(): void
    {
        $course = Course::query()->create([
            'courseCode' => 'MAT-01',
            'courseName' => 'Matemática',
            'courseDescription' => 'Curso de matemática',
        ]);
        $room = Room::query()->create([
            'designation' => 'Sala 1',
            'capacity' => 25,
        ]);
        $classLevel = ClassLevel::query()->create([
            'classLevelName' => '10.ª classe',
            'description' => 'Ensino secundário',
        ]);

        $this->get(route('schoolClasses.create'))
            ->assertOk()
            ->assertSee('name="className"', false)
            ->assertSee('name="course_id"', false)
            ->assertSee('name="period"', false)
            ->assertSee('name="room_id"', false)
            ->assertSee('name="class_level_id"', false);

        $this->post(route('schoolClasses.store'), [
            'className' => '10.ª A',
            'course_id' => $course->id,
            'period' => 'manhã',
            'room_id' => $room->room_id,
            'class_level_id' => $classLevel->classLevelId,
        ])->assertRedirect(route('schoolClasses.index'));

        $schoolClass = SchoolClass::query()->firstOrFail();
        $schoolClass->load(['room', 'classLevel']);

        $this->assertDatabaseHas('school_classes', [
            'id' => $schoolClass->id,
            'className' => '10.ª A',
            'course_id' => $course->id,
            'period' => 'manhã',
            'room_id' => $room->room_id,
            'class_level_id' => $classLevel->classLevelId,
        ]);
        $this->assertSame($room->room_id, $schoolClass->room->room_id);
        $this->assertSame($classLevel->classLevelId, $schoolClass->classLevel->classLevelId);
        $this->assertTrue($room->schoolClasses()->whereKey($schoolClass->id)->exists());

        $this->get(route('schoolClasses.show', $schoolClass))
            ->assertOk()
            ->assertSee('10.ª A');

        $this->get(route('schoolClasses.edit', $schoolClass))
            ->assertOk()
            ->assertSee('name="className"', false)
            ->assertSee('name="course_id"', false)
            ->assertSee('name="period"', false)
            ->assertSee('name="room_id"', false)
            ->assertSee('name="class_level_id"', false);

        $this->put(route('schoolClasses.update', $schoolClass), [
            'className' => '10.ª B',
            'course_id' => $course->id,
            'period' => 'tarde',
            'room_id' => $room->room_id,
            'class_level_id' => $classLevel->classLevelId,
        ])->assertRedirect(route('schoolClasses.index'));

        $this->assertDatabaseHas('school_classes', [
            'id' => $schoolClass->id,
            'className' => '10.ª B',
            'period' => 'tarde',
            'room_id' => $room->room_id,
            'class_level_id' => $classLevel->classLevelId,
        ]);

        $this->delete(route('schoolClasses.destroy', $schoolClass))
            ->assertRedirect(route('schoolClasses.index'));

        $this->assertDatabaseMissing('school_classes', [
            'id' => $schoolClass->id,
        ]);
    }
}
