<?php

namespace Tests\Feature;

use App\Models\Course;
<<<<<<< HEAD
use App\Models\Department;
=======
>>>>>>> 5cdc36a (Agent host session 147126e1-d90a-430b-986f-5da98dcceffe - baseline checkpoint)
use App\Models\Enrollment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnrollmentControllerTest extends TestCase
{
    use RefreshDatabase;

<<<<<<< HEAD
    public function test_accepting_an_enrollment_opens_a_prefilled_registration_form(): void
    {
        $department = Department::create([
            'department_name' => 'Tecnologia',
            'department_code' => 'TEC',
        ]);
        $course = Course::create([
            'courseCode' => 'INF',
            'courseName' => 'Informática',
            'department_id' => $department->department_id,
=======
    public function test_list_shows_actions_for_pending_and_accepted_enrollments_only(): void
    {
        $pendingEnrollment = Enrollment::create([
            'fullName' => 'Candidato Pendente',
            'gender' => 'Masculino',
        ]);
        $acceptedEnrollment = Enrollment::create([
            'fullName' => 'Candidato Aceite',
            'gender' => 'Masculino',
            'status' => 'aceite',
        ]);
        $registeredEnrollment = Enrollment::create([
            'fullName' => 'Candidato Matriculado',
            'gender' => 'Masculino',
            'status' => 'matriculado',
        ]);

        $this->get(route('enrollments.index'))
            ->assertOk()
            ->assertSee('aria-label="Aceitar"', false)
            ->assertSee('Matricular')
            ->assertSee(route('registrations.create', [
                'enrollment' => $acceptedEnrollment->id,
            ]))
            ->assertDontSee(route('registrations.create', [
                'enrollment' => $registeredEnrollment->id,
            ]));

        $this->assertSame('pedente', $pendingEnrollment->fresh()->status);
    }

    public function test_accepting_an_enrollment_opens_a_prefilled_registration_form(): void
    {
        $course = Course::create([
            'courseCode' => 'INF',
            'courseName' => 'Informática',
>>>>>>> 5cdc36a (Agent host session 147126e1-d90a-430b-986f-5da98dcceffe - baseline checkpoint)
        ]);
        $enrollment = Enrollment::create([
            'fullName' => 'Estudante Candidato',
            'dateOfBirth' => '2010-04-15',
            'phone' => '923000111',
            'email' => 'candidato@example.test',
            'gender' => 'Masculino',
<<<<<<< HEAD
=======
            'idCard' => 'BI123456',
>>>>>>> 5cdc36a (Agent host session 147126e1-d90a-430b-986f-5da98dcceffe - baseline checkpoint)
            'course_id' => (string) $course->id,
        ]);

        $acceptResponse = $this->post(route('enrollments.accept', $enrollment));

<<<<<<< HEAD
        $acceptResponse->assertRedirect(route('add-students', $enrollment))
            ->assertSessionHas('success', 'Candidatura aceite com sucesso.');
        $this->assertSame('accepted', $enrollment->fresh()->status);

        $this->get(route('add-students', $enrollment))
            ->assertOk()
            ->assertSee('value="Estudante Candidato"', false)
            ->assertSee('value="2010-04-15"', false)
            ->assertSee('value="923000111"', false)
            ->assertSee('value="candidato@example.test"', false)
            ->assertSee('value="Masculino" checked', false)
            ->assertSee('value="'.$course->id.'" selected', false);
=======
        $acceptResponse->assertRedirect(route('registrations.create', [
            'enrollment' => $enrollment->id,
        ]))
            ->assertSessionHas('success', 'Candidatura aceite com sucesso.');
        $this->assertSame('aceite', $enrollment->fresh()->status);

        $this->get(route('registrations.create', [
            'enrollment' => $enrollment->id,
        ]))
            ->assertOk()
            ->assertSee('value="Estudante Candidato"', false)
            ->assertSee('value="15/04/2010"', false)
            ->assertSee('value="BI123456"', false)
            ->assertSee('value="Masculino"', false)
            ->assertSee('value="Informática"', false)
            ->assertSee('name="enrollment" value="'.$enrollment->id.'"', false)
            ->assertDontSee('name="courseId"', false);
>>>>>>> 5cdc36a (Agent host session 147126e1-d90a-430b-986f-5da98dcceffe - baseline checkpoint)
    }
}
