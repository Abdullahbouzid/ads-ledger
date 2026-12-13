<?php

namespace Database\Factories;

use App\Models\AdEntry;
use App\Models\Brand;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AdEntry>
 */
class AdEntryFactory extends Factory
{
    protected $model = AdEntry::class;

    public function definition(): array
    {
        $from = now()->subDays(10)->startOfDay();

        return [
            'brand_id' => Brand::factory(),
            'title' => 'اعلان ممول للصفحة',
            'url' => null,
            'budget' => 50,
            'spent' => 50,
            'exchange_rate' => 4.85,
            'status' => AdEntry::STATUS_COMPLETED,
            'period_from' => $from,
            'period_to' => $from->copy()->addDays(5),
            'note' => null,
        ];
    }
}
