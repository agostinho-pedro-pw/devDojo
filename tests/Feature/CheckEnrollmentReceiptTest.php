<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckEnrollmentReceiptTest extends TestCase
{
    use RefreshDatabase;

    public function test_searching_with_the_single_field_authorizes_a_receipt_for_that_enrollment_only(): void
    {
        $enrollment = $this->createEnrollment();
        $otherEnrollment = $this->createEnrollment();

        $this->get(route('checkEnrollment', ['name' => $enrollment->idCard]))
            ->assertOk()
            ->assertSee('Imprimir Comprovativo')
            ->assertSessionHas('enrollment_check_id', $enrollment->id);

        $this->get(route('enrollmentsWeb.receipt', ['enrollmentCode' => $enrollment->enrollmentCode]))
            ->assertHeader('content-disposition', 'inline; filename=comprovativo-inscricao.pdf');

        $this->get(route('enrollmentsWeb.receipt', ['enrollmentCode' => $otherEnrollment->enrollmentCode]))
            ->assertForbidden();
    }

    public function test_separate_id_card_query_parameter_does_not_replace_the_single_search_field(): void
    {
        $enrollment = $this->createEnrollment();

        $this->get(route('checkEnrollment', ['idCard' => $enrollment->idCard]))
            ->assertOk()
            ->assertSessionMissing('enrollment_check_id')
            ->assertDontSee('Imprimir Comprovativo');
    }

    public function test_success_receipt_streams_for_the_enrollment_created_in_session(): void
    {
        $enrollment = $this->createEnrollment();

        $this->withSession([
            'enrollment_success_id' => $enrollment->id,
            'enrollmentReceipts.'.$enrollment->enrollmentCode => [
                'candidate' => $enrollment->fullName,
                'id_card' => $enrollment->idCard,
                'email' => $enrollment->email,
                'phone' => $enrollment->phone,
                'status' => $enrollment->status,
                'paymentStatus' => 'naoPago',
                'enrollment_date' => $enrollment->created_at->format('d/m/Y H:i'),
                'enrollment_code' => $enrollment->enrollmentCode,
                'courses' => [],
            ],
        ])->get(route('enrollmentsWeb.receipt', ['enrollmentCode' => $enrollment->enrollmentCode]))
            ->assertHeader('content-disposition', 'inline; filename=comprovativo-inscricao.pdf');
    }

    private function createEnrollment(): Enrollment
    {
        $course = Course::factory()->create();
        $academicYear = AcademicYear::query()->firstOrCreate(['designation' => '2026/2027']);

        $enrollment = Enrollment::factory()->create([
            'course_id' => $course->id,
            'academic_year_id' => $academicYear->id,
        ]);
        $enrollment->enrollmentCode = sprintf('CAND-%03d-26', $enrollment->id);
        $enrollment->save();

        return $enrollment->fresh();
    }
}
