<?php

namespace Tests\Feature\Admin;

use App\Models\Enrollment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PaymentControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function newEnrollmentStartsUnpaidAndConfirmationRecordsPayment(): void
    {
        $enrollment = Enrollment::factory()->create();

        $this->assertSame('naoPago', $enrollment->payment->status);

        $response = $this->from(route('payments.index'))
            ->patch(route('payments.confirm', $enrollment));

        $response->assertRedirect(route('payments.index'));
        $response->assertSessionHas('success', 'Pagamento aceite com sucesso.');

        $payment = $enrollment->payment()->firstOrFail();

        $this->assertSame('pago', $payment->status);
        $this->assertNotNull($payment->paidAt);
    }

    #[Test]
    public function paymentListShowsOnlyPaidEnrollmentsAndDisplaysReceiptNumber(): void
    {
        $paidEnrollment = Enrollment::factory()->create([
            'fullName' => 'Candidato pago',
        ]);
        $paidEnrollment->payment()->update([
            'status' => 'pago',
            'paidAt' => Carbon::parse('2026-04-15 10:00:00'),
        ]);
        Enrollment::factory()->create([
            'fullName' => 'Candidato pendente',
        ]);

        $response = $this->get(route('payments.index'));

        $response->assertOk();
        $response->assertSee('Candidato pago');
        $response->assertSee('REC-001-26');
        $response->assertDontSee('Candidato pendente');
        $response->assertDontSee('Confirmar pagamento');
    }

    #[Test]
    public function legacyUnpaidPaymentStatesAreNormalized(): void
    {
        $pendingEnrollment = Enrollment::factory()->create();
        $legacyEnrollment = Enrollment::factory()->create();

        DB::table('payments')
            ->where('enrollment_id', $pendingEnrollment->id)
            ->update(['status' => 'pendente']);
        DB::table('payments')
            ->where('enrollment_id', $legacyEnrollment->id)
            ->update(['status' => 'nao_pago']);

        $migration = require base_path(
            'database/migrations/2026_12_22_085010_update_payment_status_default_and_normalize_values.php'
        );
        $migration->up();

        $this->assertDatabaseHas('payments', [
            'enrollment_id' => $pendingEnrollment->id,
            'status' => 'naoPago',
        ]);
        $this->assertDatabaseHas('payments', [
            'enrollment_id' => $legacyEnrollment->id,
            'status' => 'naoPago',
        ]);
    }

    #[Test]
    public function paymentDatabaseDefaultIsNaoPago(): void
    {
        $enrollment = Enrollment::factory()->create();
        DB::table('payments')->where('enrollment_id', $enrollment->id)->delete();

        DB::table('payments')->insert(['enrollment_id' => $enrollment->id]);

        $this->assertDatabaseHas('payments', [
            'enrollment_id' => $enrollment->id,
            'status' => 'naoPago',
        ]);
    }
}
