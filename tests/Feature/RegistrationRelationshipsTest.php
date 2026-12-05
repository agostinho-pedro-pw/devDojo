<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Department;
use App\Models\Registration;
use App\Models\Room;
use App\Models\SchoolClass;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationRelationshipsTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_stores_and_resolves_related_entity_ids(): void
    {
        $department = Department::create([
            'department_name' => 'Tecnologia',
            'department_code' => 'TEC',
        ]);
        $room = Room::create([
            'designation' => 'Sala A',
            'capacity' => 30,
        ]);
        $course = Course::create([
            'courseCode' => 'INF',
            'courseName' => 'Informática',
            'department_id' => $department->department_id,
        ]);
        $schoolClass = SchoolClass::create([
            'className' => '10A',
            'course_id' => $course->id,
            'period' => 'manha',
            'room_id' => $room->room_id,
        ]);
        $academicYear = AcademicYear::create([
            'designation' => '2026/2027',
            'start_date' => '2026-09-01',
            'end_date' => '2027-07-31',
        ]);

        $formResponse = $this->get(route('add-students'));

        $formResponse->assertOk()
            ->assertSee('<option value="'.$department->department_id.'"', false)
            ->assertSee('<option value="'.$course->id.'"', false)
            ->assertSee('<option value="'.$schoolClass->id.'"', false)
            ->assertSee('<option value="'.$room->room_id.'"', false)
            ->assertSee('<option value="'.$academicYear->id.'"', false);

        $storeResponse = $this->post(route('registrations.store'), [
            'fullName' => 'Estudante Teste',
            'departmentId' => $department->department_id,
            'courseId' => $course->id,
            'schoolClassId' => $schoolClass->id,
            'roomId' => $room->room_id,
            'academicYearId' => $academicYear->id,
            'period' => 'manha',
        ]);

        $storeResponse->assertRedirect(route('all-students'));

        $registration = Registration::firstOrFail();

        $this->assertTrue($registration->department->is($department));
        $this->assertTrue($registration->course->is($course));
        $this->assertTrue($registration->schoolClass->is($schoolClass));
        $this->assertTrue($registration->room->is($room));
        $this->assertTrue($registration->academicYear->is($academicYear));
        $this->assertTrue($department->registrations->contains($registration));
        $this->assertTrue($course->registrations->contains($registration));
        $this->assertTrue($schoolClass->registrations->contains($registration));
        $this->assertTrue($room->registrations->contains($registration));
        $this->assertTrue($academicYear->registrations->contains($registration));

        $this->get(route('registrations.show', $registration))
            ->assertOk()
            ->assertSee('Informática')
            ->assertSee('10A')
            ->assertSee('2026/2027')
            ->assertSee('Sala A');

        $this->get(route('all-students'))
            ->assertOk()
            ->assertSee('Informática')
            ->assertSee('10A')
            ->assertSee('2026/2027')
            ->assertSee('Sala A')
            ->assertSee('Manhã');
    }
}
