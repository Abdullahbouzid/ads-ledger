<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdEntryRequest;
use App\Models\AdEntry;
use App\Models\Brand;
use App\Models\Setting;
use App\Services\Ledger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdEntryController extends Controller
{
    public function index(Request $request, Ledger $ledger): View
    {
        $filters = $request->validate([
            'brand' => ['nullable', 'integer', 'exists:brands,id'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'status' => ['nullable', 'string'],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $brandId = $filters['brand'] ?? null;
        $from = $filters['from'] ?? null;
        $to = $filters['to'] ?? null;

        return view('entries.index', [
            'entries' => AdEntry::query()
                ->with('brand')
                ->when($brandId, fn ($query) => $query->where('brand_id', $brandId))
                ->between($from, $to)
                ->status($filters['status'] ?? null)
                ->search($filters['q'] ?? null)
                ->orderByDesc('period_from')
                ->orderByDesc('id')
                ->paginate(30)
                ->withQueryString(),
            'brands' => Brand::query()->ordered()->get(),
            'totals' => $ledger->totals($brandId, $from, $to),
            'statuses' => AdEntry::STATUSES,
            'filters' => [
                'brand' => $brandId,
                'from' => $from,
                'to' => $to,
                'status' => $filters['status'] ?? null,
                'q' => $filters['q'] ?? null,
            ],
        ]);
    }

    public function create(Request $request): View
    {
        return view('entries.create', [
            'entry' => new AdEntry([
                'brand_id' => $request->integer('brand') ?: null,
                'budget' => 0,
                'spent' => 0,
                'exchange_rate' => Setting::exchangeRate(),
                'status' => AdEntry::STATUS_ACTIVE,
            ]),
            'brands' => Brand::query()->ordered()->get(),
            'statuses' => AdEntry::STATUSES,
            'defaultRate' => Setting::exchangeRate(),
        ]);
    }

    public function store(AdEntryRequest $request): RedirectResponse
    {
        $entry = AdEntry::create($request->validated());

        return $this->backToBrand($entry, __('تمت إضافة الإعلان بنجاح.'));
    }

    public function edit(AdEntry $entry): View
    {
        return view('entries.edit', [
            'entry' => $entry,
            'brands' => Brand::query()->ordered()->get(),
            'statuses' => AdEntry::STATUSES,
            'defaultRate' => Setting::exchangeRate(),
        ]);
    }

    public function update(AdEntryRequest $request, AdEntry $entry): RedirectResponse
    {
        $entry->update($request->validated());

        return $this->backToBrand($entry, __('تم تحديث بيانات الإعلان.'));
    }

    public function destroy(AdEntry $entry): RedirectResponse
    {
        $brand = $entry->brand;
        $entry->delete();

        return redirect()
            ->route('brands.show', $brand)
            ->with('status', __('تم حذف الإعلان.'));
    }

    private function backToBrand(AdEntry $entry, string $status): RedirectResponse
    {
        return redirect()
            ->route('brands.show', $entry->brand)
            ->with('status', $status);
    }
}
