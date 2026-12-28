<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnrollmentCodeGenerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_panel_and_online_enrollments_share_the_same_sequential_code_format(): void
    {
        $this->travelTo('2026-06-01 12:00:00');

        $course = Course::factory()->create();
        $academicYear = AcademicYear::query()->create([
            'designation' => '2026/2027',
        ]);

        $this->actingAs(User::factory()->create(['role' => 'secretaria']))
            ->post(route('enrollments.store'), $this->enrollmentData($course, $academicYear, 'panel'))
            ->assertRedirect(route('enrollments.create'));

        $panelEnrollment = Enrollment::query()->where('email', 'panel@example.test')->firstOrFail();

        $this->assertModelExists($panelEnrollment);
        $this->assertSame('CAND-00126', $panelEnrollment->enrollmentCode);

        $this->post(route('enrollmentsWeb.store'), $this->enrollmentData($course, $academicYear, 'online'))
            ->assertRedirect(route('enrollmentsWeb.success'));

        $onlineEnrollment = Enrollment::query()->where('email', 'online@example.test')->firstOrFail();

        $this->assertModelExists($onlineEnrollment);
        $this->assertSame('CAND-00226', $onlineEnrollment->enrollmentCode);

        $this->get(route('enrollments.index'))
            ->assertOk()
            ->assertSee($panelEnrollment->enrollmentCode);

        $this->get(route('enrollments.show', $panelEnrollment))
            ->assertOk()
            ->assertSee($panelEnrollment->enrollmentCode);

        $panelEnrollment->update(['status' => Enrollment::APPROVED_STATUS]);
        $panelEnrollment->payment()->update(['status' => 'pago']);

        $this->get(route('registrations.create', ['enrollmentCode' => $panelEnrollment->enrollmentCode]))
            ->assertOk()
            ->assertSee($panelEnrollment->enrollmentCode);

        $this->get(route('enrollmentsWeb.success'))
            ->assertOk()
            ->assertSee($onlineEnrollment->enrollmentCode);

        $this->get(route('checkEnrollment', ['name' => $onlineEnrollment->enrollmentCode]))
            ->assertOk()
            ->assertSee($onlineEnrollment->enrollmentCode);
    }

    private function enrollmentData(Course $course, AcademicYear $academicYear, string $identifier): array
    {
        return [
            'fullName' => 'Candidato '.ucfirst($identifier),
            'dateOfBirth' => '2009-01-02',
            'phone' => '923000001',
            'email' => $identifier.'@example.test',
            'gender' => 'Masculino',
            'idCard' => 'BI-TEST-'.strtoupper($identifier),
            'course_id' => $course->id,
            'academic_year_id' => $academicYear->id,
        ];
    }
}
