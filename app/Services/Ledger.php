<?php

namespace App\Services;

use App\Models\AdEntry;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\Treasury;
use App\Support\Format;
use App\Support\Totals;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class Ledger
{
    public function rate(): float
    {
        return Setting::exchangeRate();
    }

    /**
     * Totals for a single brand (or the whole company when $brandId is null).
     */
    public function totals(?int $brandId = null, ?string $from = null, ?string $to = null): Totals
    {
        $rate = $this->rate();

        $entry = AdEntry::query()
            ->when($brandId, fn ($query) => $query->where('brand_id', $brandId))
            ->between($from, $to)
            ->selectRaw('COALESCE(SUM(budget), 0) as budget')
            ->selectRaw('COALESCE(SUM(spent), 0) as spent')
            ->selectRaw('COALESCE(SUM(ROUND(budget * COALESCE(exchange_rate, ?), 2)), 0) as budget_lyd', [$rate])
            ->selectRaw('COALESCE(SUM(ROUND(spent * COALESCE(exchange_rate, ?), 2)), 0) as spent_lyd', [$rate])
            ->selectRaw('COUNT(*) as entries')
            ->toBase()
            ->first();

        $payment = $this->paymentTotals($brandId, $from, $to, $rate);

        return new Totals(
            budget: (float) $entry->budget,
            spent: (float) $entry->spent,
            budgetLyd: (float) $entry->budget_lyd,
            spentLyd: (float) $entry->spent_lyd,
            paidUsd: (float) $payment->usd,
            paidLyd: (float) $payment->lyd,
            entries: (int) $entry->entries,
            rate: $rate,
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
            ->selectRaw('brand_id')
            ->selectRaw('COALESCE(SUM(budget), 0) as budget')
            ->selectRaw('COALESCE(SUM(spent), 0) as spent')
            ->selectRaw('COALESCE(SUM(ROUND(budget * COALESCE(exchange_rate, ?), 2)), 0) as budget_lyd', [$rate])
            ->selectRaw('COALESCE(SUM(ROUND(spent * COALESCE(exchange_rate, ?), 2)), 0) as spent_lyd', [$rate])
            ->selectRaw('COUNT(*) as entries')
            ->groupBy('brand_id')
            ->toBase()
            ->get()
            ->keyBy('brand_id');

        $payments = Payment::query()
            ->between($from, $to)
            ->selectRaw('brand_id')
            ->selectRaw("COALESCE(SUM(ROUND(CASE WHEN currency = 'USD' THEN amount ELSE amount / COALESCE(NULLIF(exchange_rate, 0), ?) END, 2)), 0) as usd", [$rate])
            ->selectRaw("COALESCE(SUM(ROUND(CASE WHEN currency = 'LYD' THEN amount ELSE amount * COALESCE(NULLIF(exchange_rate, 0), ?) END, 2)), 0) as lyd", [$rate])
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
                    budgetLyd: (float) ($entry->budget_lyd ?? 0),
                    spentLyd: (float) ($entry->spent_lyd ?? 0),
                    paidUsd: (float) ($payment->usd ?? 0),
                    paidLyd: (float) ($payment->lyd ?? 0),
                    entries: (int) ($entry->entries ?? 0),
                    rate: $rate,
                )];
            });
    }

    /**
     * Treasuries with their balances, charge/deduct totals and payment activity.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function treasuries(): Collection
    {
        return Treasury::query()
            ->ordered()
            ->with([
                'payments' => fn ($query) => $query->orderByDesc('paid_at'),
                'settlementPayments' => fn ($query) => $query->orderByDesc('paid_at'),
                'transactions' => fn ($query) => $query->orderByDesc('occurred_at')->orderByDesc('id'),
                'transactions.payment.brand',
            ])
            ->get()
            ->map(function (Treasury $treasury): array {
                $payments = $treasury->payments
                    ->merge($treasury->settlementPayments)
                    ->unique('id')
                    ->sortByDesc('paid_at')
                    ->values();

                return [
                    'treasury' => $treasury,
                    'payments' => $payments->count(),
                    'payment_rows' => $payments,
                    'movements' => $treasury->transactions->count(),
                    'currency' => $treasury->currency,
                    'usd' => $treasury->balanceUsd(),
                    'lyd' => $treasury->balanceLyd(),
                    'balance' => $treasury->balance(),
                    'balance_usd' => $treasury->balanceUsd(),
                    'balance_lyd' => $treasury->balanceLyd(),
                    'deposits' => $treasury->deposits(),
                    'withdrawals' => $treasury->withdrawals(),
                    'month_deposits' => $treasury->monthDeposits(),
                    'month_withdrawals' => $treasury->monthWithdrawals(),
                    'collected_usd' => $treasury->collectedUsd(),
                    'collected_lyd' => $treasury->collectedLyd(),
                    'status' => $treasury->status,
                ];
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
     * @return array<int, array{label: string, short: string, total: float}>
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

    private function paymentTotals(?int $brandId, ?string $from, ?string $to, float $rate): object
    {
        return Payment::query()
            ->when($brandId, fn ($query) => $query->where('brand_id', $brandId))
            ->between($from, $to)
            ->selectRaw("COALESCE(SUM(ROUND(CASE WHEN currency = 'USD' THEN amount ELSE amount / COALESCE(NULLIF(exchange_rate, 0), ?) END, 2)), 0) as usd", [$rate])
            ->selectRaw("COALESCE(SUM(ROUND(CASE WHEN currency = 'LYD' THEN amount ELSE amount * COALESCE(NULLIF(exchange_rate, 0), ?) END, 2)), 0) as lyd", [$rate])
            ->toBase()
            ->first();
    }
}
