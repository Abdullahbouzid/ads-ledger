<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Treasury;
use App\Services\Ledger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TreasuryController extends Controller
{
    public function index(Request $request, Ledger $ledger): View
    {
        $treasuryId = $request->integer('treasury') ?: null;

        return view('treasuries.index', [
            'treasuries' => $ledger->treasuries(),
            'payments' => Payment::query()
                ->with(['brand', 'treasury'])
                ->when($treasuryId, fn ($query) => $query->where('treasury_id', $treasuryId))
                ->latest('paid_at')
                ->latest('id')
                ->paginate(20)
                ->withQueryString(),
            'selected' => $treasuryId,
        ]);
    }

    public function create(): View
    {
        return view('treasuries.create', [
            'treasury' => new Treasury(['type' => 'cash', 'is_active' => true]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Treasury::create($this->validated($request));

        return redirect()->route('treasuries.index')->with('status', __('تمت إضافة الخزينة.'));
    }

    public function edit(Treasury $treasury): View
    {
        return view('treasuries.edit', ['treasury' => $treasury]);
    }

    public function update(Request $request, Treasury $treasury): RedirectResponse
    {
        $treasury->update($this->validated($request, $treasury));

        return redirect()->route('treasuries.index')->with('status', __('تم تحديث الخزينة.'));
    }

    public function destroy(Treasury $treasury): RedirectResponse
    {
        $treasury->delete();

        return redirect()->route('treasuries.index')->with('status', __('تم حذف الخزينة.'));
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Treasury $treasury = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', 'string', Rule::in(Treasury::TYPES)],
            'opening_balance' => ['nullable', 'numeric', 'min:0', 'max:999999999'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ], [], [
            'name' => __('اسم الخزينة'),
            'type' => __('النوع'),
            'opening_balance' => __('الرصيد الافتتاحي'),
        ]);

        $data['opening_balance'] = $data['opening_balance'] ?? 0;
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
