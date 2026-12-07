<?php

namespace App\Services;

use App\Models\AdEntry;
use App\Models\Payment;
use App\Models\Setting;
use App\Support\Format;
use App\Support\Totals;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class Ledger
{
    public function rate(): int
    {
        return Setting::exchangeRate();
    }

    /**
     * Totals for a single brand (or the whole company when $brandId is null).
     */
    public function totals(?int $brandId = null, ?string $from = null, ?string $to = null): Totals
    {
        $entry = AdEntry::query()
            ->when($brandId, fn ($query) => $query->where('brand_id', $brandId))
            ->between($from, $to)
            ->selectRaw('COALESCE(SUM(budget), 0) as budget, COALESCE(SUM(spent), 0) as spent, COUNT(*) as entries')
            ->toBase()
            ->first();

        $payment = Payment::query()
            ->when($brandId, fn ($query) => $query->where('brand_id', $brandId))
            ->between($from, $to)
            ->selectRaw("COALESCE(SUM(CASE WHEN currency = 'USD' THEN amount ELSE 0 END), 0) as usd")
            ->selectRaw("COALESCE(SUM(CASE WHEN currency = 'IQD' THEN amount ELSE 0 END), 0) as iqd")
            ->toBase()
            ->first();

        return new Totals(
            budget: (float) $entry->budget,
            spent: (float) $entry->spent,
            paidUsd: (float) $payment->usd,
            paidIqd: (float) $payment->iqd,
            entries: (int) $entry->entries,
            rate: $this->rate(),
        );
    }

    /**
     * Totals grouped by brand id.
     *
     * @return Collection<int, Totals>
     */
    public function totalsByBrand(?string $from = null, ?string $to = null): Collection
    {
        $rate = $this->rate();

        $entries = AdEntry::query()
            ->between($from, $to)
            ->selectRaw('brand_id, COALESCE(SUM(budget), 0) as budget, COALESCE(SUM(spent), 0) as spent, COUNT(*) as entries')
            ->groupBy('brand_id')
            ->toBase()
            ->get()
            ->keyBy('brand_id');

        $payments = Payment::query()
            ->between($from, $to)
            ->selectRaw('brand_id')
            ->selectRaw("COALESCE(SUM(CASE WHEN currency = 'USD' THEN amount ELSE 0 END), 0) as usd")
            ->selectRaw("COALESCE(SUM(CASE WHEN currency = 'IQD' THEN amount ELSE 0 END), 0) as iqd")
            ->groupBy('brand_id')
            ->toBase()
            ->get()
            ->keyBy('brand_id');

        return $entries->keys()
            ->merge($payments->keys()->filter())
            ->unique()
            ->mapWithKeys(function ($brandId) use ($entries, $payments, $rate): array {
                $entry = $entries->get($brandId);
                $payment = $payments->get($brandId);

                return [(int) $brandId => new Totals(
                    budget: (float) ($entry->budget ?? 0),
                    spent: (float) ($entry->spent ?? 0),
                    paidUsd: (float) ($payment->usd ?? 0),
                    paidIqd: (float) ($payment->iqd ?? 0),
                    entries: (int) ($entry->entries ?? 0),
                    rate: $rate,
                )];
            });
    }

    /**
     * Monthly spending for the last $months months, keyed by Y-m.
     *
     * @return Collection<string, float>
     */
    public function monthlySpend(int $months = 6, ?int $brandId = null): Collection
    {
        $start = Carbon::now()->startOfMonth()->subMonths($months - 1);

        $rows = AdEntry::query()
            ->whereNotNull('period_from')
            ->whereDate('period_from', '>=', $start->toDateString())
            ->when($brandId, fn ($query) => $query->where('brand_id', $brandId))
            ->get(['period_from', 'spent']);

        $grouped = $rows->groupBy(fn (AdEntry $entry) => $entry->period_from->format('Y-m'));

        $series = collect();

        for ($i = 0; $i < $months; $i++) {
            $month = $start->copy()->addMonths($i)->format('Y-m');
            $series->put($month, round((float) $grouped->get($month, collect())->sum('spent'), 2));
        }

        return $series;
    }

    /**
     * @return array<int, array{label: string, total: float}>
     */
    public function monthlyChart(int $months = 6, ?int $brandId = null): array
    {
        return $this->monthlySpend($months, $brandId)
            ->map(fn (float $total, string $month) => [
                'label' => Format::monthKey($month),
                'short' => Format::month((int) substr($month, 5, 2)),
                'total' => $total,
            ])
            ->values()
            ->all();
    }
}
