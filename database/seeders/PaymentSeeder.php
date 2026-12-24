<?php

namespace Database\Seeders;

use App\Models\Enrollment;
use App\Models\Payment;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    /**
     * Confirma os pagamentos das quarenta candidaturas aprovadas.
     */
    public function run(): void
    {
        foreach (Enrollment::query()->orderBy('id')->get() as $index => $enrollment) {
            $payment = Payment::query()->firstOrCreate(
                ['enrollment_id' => $enrollment->id],
                ['status' => 'naoPago']
            );

            $isPaid = $index < 40 && $enrollment->status === Enrollment::APPROVED_STATUS;

            $payment->update([
                'status' => $isPaid ? 'pago' : 'naoPago',
                'paidAt' => $isPaid ? now()->subDays($index + 1) : null,
            ]);
        }
    }
}
