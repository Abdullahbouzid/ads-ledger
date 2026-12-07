<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Services\Ledger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BrandController extends Controller
{
    public function index(Ledger $ledger): View
    {
        return view('brands.index', [
            'brands' => Brand::query()->ordered()->withCount('entries')->get(),
            'byBrand' => $ledger->totalsByBrand(),
        ]);
    }

    public function create(): View
    {
        return view('brands.create', ['brand' => new Brand(['color' => '#1f6feb', 'is_active' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $brand = Brand::create($this->validated($request));

        return redirect()->route('brands.show', $brand)->with('status', 'تمت إضافة الصفحة بنجاح.');
    }

    public function show(Request $request, Brand $brand, Ledger $ledger): View
    {
        $filters = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $from = $filters['from'] ?? null;
        $to = $filters['to'] ?? null;

        $entries = $brand->entries()
            ->between($from, $to)
            ->orderBy('period_from')
            ->paginate(25)
            ->withQueryString();

        return view('brands.show', [
            'brand' => $brand,
            'entries' => $entries,
            'totals' => $ledger->totals($brand->id, $from, $to),
            'payments' => $brand->payments()->latest('paid_at')->latest('id')->get(),
            'from' => $from,
            'to' => $to,
        ]);
    }

    public function edit(Brand $brand): View
    {
        return view('brands.edit', ['brand' => $brand]);
    }

    public function update(Request $request, Brand $brand): RedirectResponse
    {
        $brand->update($this->validated($request, $brand));

        return redirect()->route('brands.show', $brand)->with('status', 'تم تحديث بيانات الصفحة.');
    }

    public function destroy(Brand $brand): RedirectResponse
    {
        $brand->delete();

        return redirect()->route('brands.index')->with('status', 'تم حذف الصفحة وكل إعلاناتها.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Brand $brand = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'color' => ['required', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ], [], [
            'name' => 'اسم الصفحة',
            'color' => 'اللون',
            'sort_order' => 'الترتيب',
        ]);

        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
