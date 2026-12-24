<?php

namespace Database\Factories;

use App\Models\Enrollment;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;
use RuntimeException;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define o pagamento de uma inscrição existente sem duplicar pagamentos.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $enrollmentId = Enrollment::query()
            ->whereDoesntHave('payment')
            ->inRandomOrder()
            ->value('id');

        if ($enrollmentId === null) {
            throw new RuntimeException('É necessário existir uma inscrição sem pagamento.');
        }

        return [
            'enrollment_id' => $enrollmentId,
            'status' => 'naoPago',
            'paidAt' => null,
        ];
    }

    /**
     * Marca o pagamento como liquidado.
     */
    public function paid(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pago',
            'paidAt' => now(),
        ]);
    }
}
