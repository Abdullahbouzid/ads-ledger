<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaymentRequest;
use App\Models\Brand;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\Treasury;
use App\Services\Ledger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
                ->with(['brand', 'treasury'])
                ->when($general, fn ($query) => $query->whereNull('brand_id'))
                ->when($treasuryId, fn ($query) => $query->where('treasury_id', $treasuryId))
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

    public function create(Request $request): View
    {
        return view('payments.create', [
            'payment' => new Payment([
                'brand_id' => $request->integer('brand') ?: null,
                'treasury_id' => $request->integer('treasury') ?: null,
                'currency' => 'USD',
                'exchange_rate' => Setting::exchangeRate(),
                'paid_at' => now()->toDateString(),
            ]),
            'brands' => Brand::query()->ordered()->get(),
            'treasuries' => Treasury::query()->ordered()->get(),
            'defaultRate' => Setting::exchangeRate(),
        ]);
    }

    public function store(PaymentRequest $request): RedirectResponse
    {
        $payment = Payment::create($request->validated());

        return redirect()
            ->route('payments.index')
            ->with('status', __('تم تسجيل الدفعة (:label) بنجاح.', ['label' => $payment->label]));
    }

    public function edit(Payment $payment): View
    {
        return view('payments.edit', [
            'payment' => $payment,
            'brands' => Brand::query()->ordered()->get(),
            'treasuries' => Treasury::query()->ordered()->get(),
            'defaultRate' => Setting::exchangeRate(),
        ]);
    }

    public function update(PaymentRequest $request, Payment $payment): RedirectResponse
    {
        $payment->update($request->validated());

        return redirect()->route('payments.index')->with('status', __('تم تحديث الدفعة.'));
    }

    public function destroy(Payment $payment): RedirectResponse
    {
        $payment->delete();

        return redirect()->route('payments.index')->with('status', __('تم حذف الدفعة.'));
    }
}
