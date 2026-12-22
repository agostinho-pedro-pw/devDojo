<?php

namespace Tests\Feature\Admin;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\SchoolClass;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class RegistrationControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function unpaidEnrollmentCannotCreateARegistration(): void
    {
        $course = Course::factory()->create();
        $schoolClass = SchoolClass::create([
            'course_id' => $course->id,
            'period' => 'manha',
        ]);
        $enrollment = Enrollment::factory()->create();

        $response = $this->from(route('registrations.create'))
            ->post(route('registrations.store'), [
                'courseId' => $course->id,
                'schoolClassId' => $schoolClass->id,
                'enrollment' => $enrollment->id,
            ]);

        $response->assertRedirect(route('registrations.create'));
        $response->assertSessionHasErrors([
            'enrollment' => 'O pagamento deve estar pago antes de aceitar a inscrição.',
        ]);
        $this->assertDatabaseCount('registrations', 0);
    }
}
