<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Payment;
use App\Services\Ledger;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, Ledger $ledger): View
    {
        $filters = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $from = $filters['from'] ?? null;
        $to = $filters['to'] ?? null;

        $brands = Brand::query()
            ->ordered()
            ->with(['entries' => fn ($query) => $query->between($from, $to)->orderBy('period_from')])
            ->get();

        $byBrand = $ledger->totalsByBrand($from, $to);
        $totals = $ledger->totals(null, $from, $to);

        return view('dashboard', [
            'brands' => $brands,
            'byBrand' => $byBrand,
            'totals' => $totals,
            'treasuries' => $ledger->treasuries(),
            'from' => $from,
            'to' => $to,
            'chart' => $ledger->monthlyChart(6),
            'recentPayments' => Payment::query()
                ->with(['brand', 'treasury'])
                ->latest('paid_at')
                ->latest('id')
                ->limit(5)
                ->get(),
        ]);
    }
}
