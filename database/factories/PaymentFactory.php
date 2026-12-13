<?php

namespace Database\Factories;

use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        return [
            'brand_id' => null,
            'treasury_id' => null,
            'label' => 'دفعة أولى',
            'amount' => 100,
            'currency' => 'USD',
            'exchange_rate' => 4.85,
            'paid_at' => now()->toDateString(),
            'note' => null,
        ];
    }
}
