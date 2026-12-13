<?php

namespace App\Http\Controllers;

use App\Models\AdEntry;
use App\Models\Brand;
use App\Services\Ledger;
use App\Support\Format;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request, Ledger $ledger): View
    {
        $filters = $request->validate([
            'year' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'brand' => ['nullable', 'integer', 'exists:brands,id'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $year = (int) ($filters['year'] ?? now()->year);
        $brandId = isset($filters['brand']) ? (int) $filters['brand'] : null;
        $from = $filters['from'] ?? sprintf('%d-01-01', $year);
        $to = $filters['to'] ?? sprintf('%d-12-31', $year);

        $entries = AdEntry::query()
            ->with('brand')
            ->when($brandId, fn ($query) => $query->where('brand_id', $brandId))
            ->whereNotNull('period_from')
            ->whereBetween('period_from', [$from, $to])
            ->orderBy('period_from')
            ->orderBy('id')
            ->get();

        $brands = Brand::query()->ordered()->get();

        $rows = $brands
            ->when($brandId, fn ($collection) => $collection->where('id', $brandId))
            ->map(function (Brand $brand) use ($entries) {
                $group = $entries->where('brand_id', $brand->id);

                $months = $group
                    ->groupBy(fn (AdEntry $entry) => (int) $entry->period_from->month)
                    ->map(fn ($items) => round((float) $items->sum('spent'), 2));

                $monthsLyd = $group
                    ->groupBy(fn (AdEntry $entry) => (int) $entry->period_from->month)
                    ->map(fn ($items) => round((float) $items->sum(fn (AdEntry $entry) => $entry->spentLyd()), 2));

                return [
                    'brand' => $brand,
                    'months' => collect(range(1, 12))
                        ->mapWithKeys(fn (int $month) => [$month => (float) ($months[$month] ?? 0)]),
                    'months_lyd' => collect(range(1, 12))
                        ->mapWithKeys(fn (int $month) => [$month => (float) ($monthsLyd[$month] ?? 0)]),
                    'total' => round((float) $group->sum('spent'), 2),
                    'total_lyd' => round((float) $group->sum(fn (AdEntry $entry) => $entry->spentLyd()), 2),
                    'entries' => $group->count(),
                ];
            })
            ->values();

        return view('reports.index', [
            'year' => $year,
            'brands' => $brands,
            'brand' => $brandId ? $brands->firstWhere('id', $brandId) : null,
            'entries' => $brandId ? $entries : collect(),
            'filters' => ['brand' => $brandId, 'from' => $filters['from'] ?? null, 'to' => $filters['to'] ?? null],
            'rows' => $rows,
            'monthTotals' => collect(range(1, 12))->mapWithKeys(
                fn (int $month) => [$month => round((float) $rows->sum(fn (array $row) => $row['months'][$month]), 2)]
            ),
            'grandTotal' => round((float) $rows->sum('total'), 2),
            'grandTotalLyd' => round((float) $rows->sum('total_lyd'), 2),
            'totals' => $ledger->totals($brandId, $from, $to),
            'rangeFrom' => $from,
            'rangeTo' => $to,
            'months' => collect(range(1, 12))->mapWithKeys(fn (int $month) => [$month => Format::month($month)])->all(),
        ]);
    }
}
