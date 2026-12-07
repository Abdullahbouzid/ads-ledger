<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaymentRequest;
use App\Models\Brand;
use App\Models\Payment;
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
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $general = ($filters['brand'] ?? null) === 'general';

        return view('payments.index', [
            'payments' => Payment::query()
                ->with('brand')
                ->when($general, fn ($query) => $query->whereNull('brand_id'))
                ->between($filters['from'] ?? null, $filters['to'] ?? null)
                ->latest('paid_at')
                ->latest('id')
                ->paginate(25)
                ->withQueryString(),
            'totals' => $ledger->totals(null, $filters['from'] ?? null, $filters['to'] ?? null),
            'filters' => $filters,
        ]);
    }

    public function create(Request $request): View
    {
        return view('payments.create', [
            'payment' => new Payment([
                'brand_id' => $request->integer('brand') ?: null,
                'currency' => 'USD',
                'paid_at' => now()->toDateString(),
            ]),
            'brands' => Brand::query()->ordered()->get(),
        ]);
    }

    public function store(PaymentRequest $request): RedirectResponse
    {
        $payment = Payment::create($request->validated());

        return redirect()
            ->route('payments.index')
            ->with('status', 'تم تسجيل الدفعة ('.$payment->label.') بنجاح.');
    }

    public function edit(Payment $payment): View
    {
        return view('payments.edit', [
            'payment' => $payment,
            'brands' => Brand::query()->ordered()->get(),
        ]);
    }

    public function update(PaymentRequest $request, Payment $payment): RedirectResponse
    {
        $payment->update($request->validated());

        return redirect()->route('payments.index')->with('status', 'تم تحديث الدفعة.');
    }

    public function destroy(Payment $payment): RedirectResponse
    {
        $payment->delete();

        return redirect()->route('payments.index')->with('status', 'تم حذف الدفعة.');
    }
}
