<?php

namespace Database\Seeders;

use App\Models\Enrollment;
use App\Models\Payment;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    /**
     * Confirma o pagamento da inscrição de demonstração.
     */
    public function run(): void
    {
        $enrollment = Enrollment::query()->where('email', 'aluno@sgschool.com')->firstOrFail();

        Payment::query()->updateOrCreate(
            ['enrollment_id' => $enrollment->id],
            ['status' => 'pago', 'paidAt' => now()->startOfDay()]
        );
    }
}
