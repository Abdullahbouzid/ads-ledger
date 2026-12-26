<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Setting;
use App\Models\Treasury;
use App\Models\TreasuryTransaction;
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
            'transactions' => TreasuryTransaction::query()
                ->with(['treasury', 'payment.brand'])
                ->when($treasuryId, fn ($query) => $query->where('treasury_id', $treasuryId))
                ->latest('occurred_at')
                ->latest('id')
                ->limit(50)
                ->get(),
            'payments' => Payment::query()
                ->with(['brand', 'treasury', 'settlementTreasury'])
                ->when($treasuryId, fn ($query) => $query->where(fn ($q) => $q
                    ->where('treasury_id', $treasuryId)
                    ->orWhere('settlement_treasury_id', $treasuryId)))
                ->latest('paid_at')
                ->latest('id')
                ->paginate(20)
                ->withQueryString(),
            'selected' => $treasuryId,
            'operation' => in_array($request->query('op'), TreasuryTransaction::TYPES, true)
                ? $request->query('op')
                : TreasuryTransaction::DEPOSIT,
            'defaultRate' => Setting::exchangeRate(),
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

    public function storeTransaction(Request $request, Treasury $treasury): RedirectResponse
    {
        $data = $request->validate([
            'type' => ['required', 'string', Rule::in(TreasuryTransaction::TYPES)],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:999999999'],
            'currency' => ['required', 'string', Rule::in(TreasuryTransaction::CURRENCIES)],
            'occurred_at' => ['required', 'date'],
            'note' => ['nullable', 'string', 'max:500'],
        ], [], [
            'type' => __('نوع العملية'),
            'amount' => __('المبلغ'),
            'currency' => __('العملة'),
            'occurred_at' => __('التاريخ'),
        ]);

        $treasury->transactions()->create($data + ['exchange_rate' => Setting::exchangeRate()]);

        return redirect()
            ->route('treasuries.index', ['treasury' => $treasury->id])
            ->with('status', $data['type'] === TreasuryTransaction::DEPOSIT
                ? __('تم شحن الخزينة.')
                : __('تم خصم المبلغ من الخزينة.'));
    }

    public function destroyTransaction(Treasury $treasury, TreasuryTransaction $transaction): RedirectResponse
    {
        abort_unless($transaction->treasury_id === $treasury->id, 404);
        abort_if($transaction->is_from_payment, 403, __('حركة ناتجة عن دفعة: عدّل الدفعة أو احذفها بدلاً من ذلك.'));

        $transaction->delete();

        return redirect()
            ->route('treasuries.index', ['treasury' => $treasury->id])
            ->with('status', __('تم حذف الحركة.'));
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Treasury $treasury = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', 'string', Rule::in(Treasury::TYPES)],
            'currency' => ['nullable', 'string', Rule::in(Treasury::CURRENCIES)],
            'opening_balance' => ['nullable', 'numeric', 'min:0', 'max:999999999'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ], [], [
            'name' => __('اسم الخزينة'),
            'type' => __('النوع'),
            'currency' => __('عملة الخزينة'),
            'opening_balance' => __('الرصيد الافتتاحي'),
        ]);

        $data['currency'] = $data['currency'] ?? ($data['type'] === 'cash' ? 'LYD' : 'USD');
        $data['opening_balance'] = $data['opening_balance'] ?? 0;
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
