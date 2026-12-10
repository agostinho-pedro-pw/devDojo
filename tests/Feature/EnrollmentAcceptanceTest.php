<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Registration;
use App\Models\SchoolClass;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class EnrollmentAcceptanceTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_accepting_an_enrollment_opens_prefilled_form_and_confirms_it_once(): void
    {
        $course = Course::create([
            'courseCode' => 'INF',
            'courseName' => 'Informática',
        ]);
        $secondCourse = Course::create([
            'courseCode' => 'ADM',
            'courseName' => 'Administração',
        ]);
        $schoolClass = SchoolClass::create([
            'className' => '10A',
            'course_id' => $course->id,
            'period' => 'manha',
        ]);
        $enrollment = Enrollment::create([
            'fullName' => 'Ana Lopes',
            'dateOfBirth' => '2008-05-03',
            'phone' => '923456789',
            'email' => 'ana@example.test',
            'gender' => 'Feminino',
            'idCard' => 'BI12345',
            'course_id' => $course->id,
            'courseId2' => $secondCourse->id,
            'status' => 'pendente',
        ]);

        $acceptResponse = $this->post(route('enrollments.accept', $enrollment));

        $acceptResponse->assertRedirectToRoute('registrations.create', [
            'enrollment' => $enrollment->id,
        ]);
        $this->assertDatabaseHas('enrollments', [
            'id' => $enrollment->id,
            'status' => 'pendente',
        ]);

        $formResponse = $this->get(route('registrations.create', [
            'enrollment' => $enrollment->id,
        ]));

        $formResponse->assertOk()
            ->assertViewIs('admin.students.create.index')
            ->assertSee('value="Ana Lopes"', false)
            ->assertSeeText('Informática')
            ->assertSeeText('Administração');

        $storeResponse = $this->post(route('registrations.store'), [
            'enrollment' => $enrollment->id,
            'courseId' => $course->id,
            'schoolClassId' => $schoolClass->id,
            'period' => 'manha',
        ]);

        $storeResponse->assertRedirectToRoute('enrollments.index')
            ->assertSessionHas('success', 'Estudante criado com sucesso. Candidatura aceite.');
        $this->assertDatabaseHas('registrations', [
            'fullName' => 'Ana Lopes',
            'courseId' => $course->id,
            'schoolClassId' => $schoolClass->id,
        ]);
        $this->assertDatabaseHas('enrollments', [
            'id' => $enrollment->id,
            'status' => Enrollment::ACCEPTED_STATUS,
        ]);

        $duplicateResponse = $this->post(route('registrations.store'), [
            'enrollment' => $enrollment->id,
            'courseId' => $course->id,
            'schoolClassId' => $schoolClass->id,
            'period' => 'manha',
        ]);

        $duplicateResponse->assertInvalid(['enrollment']);
        $this->assertSame(1, Registration::count());

        $this->get(route('enrollments.index'))
            ->assertOk()
            ->assertSeeText('ACEITE')
            ->assertSee('status-badge aceite', false);
    }

    public function test_invalid_registration_keeps_enrollment_pending(): void
    {
        $course = Course::create([
            'courseCode' => 'INF',
            'courseName' => 'Informática',
        ]);
        $enrollment = Enrollment::create([
            'fullName' => 'Ana Lopes',
            'dateOfBirth' => '2008-05-03',
            'phone' => '923456789',
            'email' => 'ana@example.test',
            'gender' => 'Feminino',
            'idCard' => 'BI12345',
            'course_id' => $course->id,
            'status' => 'pendente',
        ]);

        $response = $this->post(route('registrations.store'), [
            'enrollment' => $enrollment->id,
            'courseId' => $course->id,
        ]);

        $response->assertInvalid(['schoolClassId', 'period']);
        $this->assertDatabaseHas('enrollments', [
            'id' => $enrollment->id,
            'status' => 'pendente',
        ]);
        $this->assertDatabaseCount('registrations', 0);
    }

    public function test_failed_enrollment_status_update_rolls_back_the_student_creation(): void
    {
        $course = Course::create([
            'courseCode' => 'INF',
            'courseName' => 'Informática',
        ]);
        $schoolClass = SchoolClass::create([
            'className' => '10A',
            'course_id' => $course->id,
            'period' => 'manha',
        ]);
        $enrollment = Enrollment::create([
            'fullName' => 'Ana Lopes',
            'dateOfBirth' => '2008-05-03',
            'phone' => '923456789',
            'email' => 'ana@example.test',
            'gender' => 'Feminino',
            'idCard' => 'BI12345',
            'course_id' => $course->id,
            'status' => 'pendente',
        ]);

        Event::listen('eloquent.updating: '.Enrollment::class, function (Enrollment $updatedEnrollment): void {
            if ($updatedEnrollment->isDirty('status')) {
                throw new \RuntimeException('Simulated enrollment update failure.');
            }
        });

        $response = $this->post(route('registrations.store'), [
            'enrollment' => $enrollment->id,
            'courseId' => $course->id,
            'schoolClassId' => $schoolClass->id,
            'period' => 'manha',
        ]);

        $response->assertServerError();
        $this->assertDatabaseCount('registrations', 0);
        $this->assertDatabaseHas('enrollments', [
            'id' => $enrollment->id,
            'status' => 'pendente',
        ]);
    }
}
