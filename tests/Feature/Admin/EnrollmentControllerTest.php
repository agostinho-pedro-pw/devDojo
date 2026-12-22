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
    public function unpaidEnrollmentCannotBeAccepted(): void
    {
        $enrollment = Enrollment::factory()->create();

        $response = $this->from(route('enrollments.index'))
            ->post(route('enrollments.accept', $enrollment));

        $response->assertRedirect(route('enrollments.index'));
        $response->assertSessionHas(
            'error',
            'O pagamento deve estar pago antes de aceitar a inscrição.'
        );
    }

    #[Test]
    public function paidEnrollmentShowsTheAcceptAction(): void
    {
        $enrollment = Enrollment::factory()->create();
        $enrollment->payment()->update([
            'status' => 'pago',
            'paidAt' => now(),
        ]);

        $response = $this->get(route('enrollments.index'));

        $response->assertOk();
        $response->assertSee('Aceitar');
    }
}
