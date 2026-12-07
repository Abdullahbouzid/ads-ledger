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
        $year = (int) ($request->validate([
            'year' => ['nullable', 'integer', 'min:2000', 'max:2100'],
        ])['year'] ?? now()->year);

        $from = sprintf('%d-01-01', $year);
        $to = sprintf('%d-12-31', $year);

        $spentByBrand = AdEntry::query()
            ->whereYear('period_from', $year)
            ->get(['brand_id', 'period_from', 'spent'])
            ->groupBy('brand_id');

        $rows = Brand::query()->ordered()->get()->map(function (Brand $brand) use ($spentByBrand) {
            $months = $spentByBrand->get($brand->id, collect())
                ->groupBy(fn (AdEntry $entry) => (int) $entry->period_from->month)
                ->map(fn ($group) => round((float) $group->sum('spent'), 2));

            $months = collect(range(1, 12))
                ->mapWithKeys(fn (int $month) => [$month => (float) ($months[$month] ?? 0)]);

            return [
                'brand' => $brand,
                'months' => $months,
                'total' => round($months->sum(), 2),
            ];
        });

        return view('reports.index', [
            'year' => $year,
            'rows' => $rows,
            'monthTotals' => collect(range(1, 12))->mapWithKeys(
                fn (int $month) => [$month => round((float) $rows->sum(fn (array $row) => $row['months'][$month]), 2)]
            ),
            'grandTotal' => round((float) $rows->sum('total'), 2),
            'totals' => $ledger->totals(null, $from, $to),
            'months' => Format::MONTHS,
        ]);
    }
}
