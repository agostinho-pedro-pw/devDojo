<?php

namespace Tests\Feature\Admin;

use App\Models\Enrollment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class EnrollmentControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function pendingEnrollmentCannotBeAccepted(): void
    {
        $enrollment = Enrollment::factory()->create();

        $response = $this->from(route('enrollments.index'))
            ->post(route('enrollments.accept', $enrollment));

        $response->assertNotFound();
    }

    #[Test]
    public function verifyingPaymentApprovesTheEnrollmentAndCreatesPaymentWhenMissing(): void
    {
        $enrollment = Enrollment::factory()->create();
        Enrollment::factory()->create();
        $enrollment->payment()->delete();

        $response = $this->from(route('enrollments.index'))
            ->post(route('enrollments.verifyPayment', $enrollment));

        $response->assertRedirect(route('enrollments.index'));
        $response->assertSessionHas('success', 'Pagamento verificado com sucesso.');
        $this->assertDatabaseHas('enrollments', [
            'id' => $enrollment->id,
            'status' => 'aprovado',
        ]);
        $this->assertDatabaseHas('payments', [
            'enrollment_id' => $enrollment->id,
            'status' => 'pago',
        ]);
        $this->assertNotNull($enrollment->payment()->firstOrFail()->paidAt);

        $response = $this->get(route('enrollments.index', [
            'status' => 'aprovado',
        ]));

        $response->assertOk();
        $response->assertSee('Pagamento verificado com sucesso.');
        $response->assertSee('Aceitar');
        $response->assertDontSee('Verificar pagamento');
    }

    #[Test]
    public function approvedEnrollmentWithoutPaidPaymentCannotBeAccepted(): void
    {
        $enrollment = Enrollment::factory()->create([
            'status' => 'aprovado',
        ]);

        $response = $this->from(route('enrollments.index'))
            ->post(route('enrollments.accept', $enrollment));

        $response->assertRedirect(route('enrollments.index'));
        $response->assertSessionHas(
            'error',
            'O pagamento deve estar pago antes de aceitar a inscrição.'
        );
    }

    #[Test]
    public function onlyApprovedPaidEnrollmentsCanBeAccepted(): void
    {
        $enrollment = Enrollment::factory()->create([
            'status' => 'aprovado',
        ]);
        $enrollment->enrollmentCode = 'INS-00126';
        $enrollment->save();
        $enrollment->payment()->update([
            'status' => 'pago',
            'paidAt' => now(),
        ]);

        $response = $this->post(route('enrollments.accept', $enrollment));

        $response->assertRedirect(route('registrations.create', [
            'enrollmentCode' => 'INS-00126',
        ]));

        $this->get(route('registrations.create', [
            'enrollmentCode' => 'INS-00126',
        ]))
            ->assertOk()
            ->assertSee($enrollment->fullName);
    }
}
