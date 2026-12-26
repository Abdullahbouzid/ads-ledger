<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaymentRequest;
use App\Models\Brand;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\Treasury;
use App\Services\Ledger;
use App\Services\TreasuryEffects;
use App\Support\Totals;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request, Ledger $ledger): View
    {
        $filters = $request->validate([
            'brand' => ['nullable', 'string', 'in:general'],
            'treasury' => ['nullable', 'integer', 'exists:treasuries,id'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $general = ($filters['brand'] ?? null) === 'general';
        $treasuryId = $filters['treasury'] ?? null;

        return view('payments.index', [
            'payments' => Payment::query()
                ->with(['brand', 'treasury', 'settlementTreasury'])
                ->when($general, fn ($query) => $query->whereNull('brand_id'))
                ->when($treasuryId, fn ($query) => $query->where(fn ($q) => $q
                    ->where('treasury_id', $treasuryId)
                    ->orWhere('settlement_treasury_id', $treasuryId)))
                ->between($filters['from'] ?? null, $filters['to'] ?? null)
                ->latest('paid_at')
                ->latest('id')
                ->paginate(25)
                ->withQueryString(),
            'totals' => $ledger->totals(null, $filters['from'] ?? null, $filters['to'] ?? null),
            'treasuries' => Treasury::query()->ordered()->get(),
            'filters' => $filters,
        ]);
    }

    public function create(Request $request, Ledger $ledger): View
    {
        return view('payments.create', $this->formData(new Payment([
            'brand_id' => $request->integer('brand') ?: null,
            'treasury_id' => $request->integer('treasury') ?: null,
            'settlement_treasury_id' => $request->integer('cash') ?: null,
            'currency' => 'USD',
            'exchange_rate' => Setting::exchangeRate(),
            'paid_at' => now()->toDateString(),
        ]), $ledger));
    }

    public function store(PaymentRequest $request, Ledger $ledger): RedirectResponse
    {
        $payment = Payment::create($this->resolveTreasuries($request->validated()));

        return redirect()
            ->route('payments.index')
            ->with('status', __('تم تسجيل الدفعة (:label): خصم :usd من بطاقة الدفع وإضافة :lyd إلى خزينة الدينار.', [
                'label' => $payment->label,
                'usd' => usd($payment->usdAmount()),
                'lyd' => lyd($payment->lydAmount()),
            ]));
    }

    public function edit(Payment $payment, Ledger $ledger): View
    {
        return view('payments.edit', $this->formData($payment, $ledger));
    }

    public function update(PaymentRequest $request, Payment $payment): RedirectResponse
    {
        $payment->update($this->resolveTreasuries($request->validated(), $payment));

        return redirect()->route('payments.index')->with('status', __('تم تحديث الدفعة.'));
    }

    public function destroy(Payment $payment): RedirectResponse
    {
        $payment->delete();

        return redirect()->route('payments.index')->with('status', __('تم حذف الدفعة وحركاتها من الخزائن.'));
    }

    /**
     * Falls back to the first dollar / dinar treasury when the form leaves them empty.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function resolveTreasuries(array $data, ?Payment $payment = null): array
    {
        $effects = app(TreasuryEffects::class);
        $candidate = $payment ?? new Payment($data);

        $data['treasury_id'] = $data['treasury_id'] ?? $effects->cardTreasury($candidate)?->id;
        $data['settlement_treasury_id'] = $data['settlement_treasury_id'] ?? $effects->settlementTreasury($candidate)?->id;

        return $data;
    }

    /**
     * Brand totals with the edited payment discounted, so the form previews the state before it.
     */
    private function summariesWithout(Payment $payment, Ledger $ledger): Collection
    {
        $summaries = $ledger->totalsByBrand();

        if (! $payment->exists || ! $payment->brand_id) {
            return $summaries;
        }

        $totals = $summaries->get((int) $payment->brand_id);

        if (! $totals) {
            return $summaries;
        }

        return $summaries->put((int) $payment->brand_id, new Totals(
            budget: $totals->budget,
            spent: $totals->spent,
            budgetLyd: $totals->budgetLyd,
            spentLyd: $totals->spentLyd,
            paidUsd: round($totals->paidUsd - $payment->usdAmount(), 2),
            paidLyd: round($totals->paidLyd - $payment->lydAmount(), 2),
            entries: $totals->entries,
            rate: $totals->rate,
        ));
    }

    /**
     * @return array<string, mixed>
     */
    private function formData(Payment $payment, Ledger $ledger): array
    {
        return [
            'payment' => $payment,
            'brands' => Brand::query()->ordered()->get(),
            'summaries' => $this->summariesWithout($payment, $ledger),
            'treasuries' => Treasury::query()->ordered()->get(),
            'cardTreasuries' => Treasury::query()->ordered()->inCurrency('USD')->get(),
            'cashTreasuries' => Treasury::query()->ordered()->inCurrency('LYD')->get(),
            'defaultRate' => Setting::exchangeRate(),
        ];
    }
}
