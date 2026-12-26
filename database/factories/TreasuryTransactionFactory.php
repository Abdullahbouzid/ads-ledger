<?php

namespace Database\Factories;

use App\Models\Treasury;
use App\Models\TreasuryTransaction;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TreasuryTransaction>
 */
class TreasuryTransactionFactory extends Factory
{
    protected $model = TreasuryTransaction::class;

    public function definition(): array
    {
        return [
            'treasury_id' => Treasury::factory(),
            'type' => TreasuryTransaction::DEPOSIT,
            'amount' => 100,
            'currency' => 'USD',
            'exchange_rate' => 4.85,
            'occurred_at' => now()->toDateString(),
            'note' => null,
        ];
    }
}
