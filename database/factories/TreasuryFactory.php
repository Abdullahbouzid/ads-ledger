<?php

namespace Database\Factories;

use App\Models\Treasury;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Treasury>
 */
class TreasuryFactory extends Factory
{
    protected $model = Treasury::class;

    public function definition(): array
    {
        return [
            'name' => 'خزينة '.fake()->unique()->word(),
            'type' => 'cash',
            'opening_balance' => 0,
            'is_active' => true,
            'sort_order' => 0,
            'notes' => null,
        ];
    }
}
