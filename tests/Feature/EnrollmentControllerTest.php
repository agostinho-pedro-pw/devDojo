<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Department;
use App\Models\Enrollment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnrollmentControllerTest extends TestCase
{
    use RefreshDatabase;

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
        ]);
        $enrollment = Enrollment::create([
            'fullName' => 'Estudante Candidato',
            'dateOfBirth' => '2010-04-15',
            'phone' => '923000111',
            'email' => 'candidato@example.test',
            'gender' => 'Masculino',
            'course_id' => (string) $course->id,
        ]);

        $acceptResponse = $this->post(route('enrollments.accept', $enrollment));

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
    }
}
