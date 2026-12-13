<?php

namespace App\Http\Controllers;

use App\Models\AdEntry;
use App\Models\Payment;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('settings.edit', [
            'exchangeRate' => Setting::exchangeRate(),
            'companyName' => Setting::companyName(),
            'entriesUsingDefault' => AdEntry::query()->whereNull('exchange_rate')->count(),
            'paymentsUsingDefault' => Payment::query()->whereNull('exchange_rate')->count(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:100'],
            'exchange_rate' => ['required', 'numeric', 'min:0.0001', 'max:1000000'],
            'apply_to_existing' => ['nullable', 'boolean'],
        ], [], [
            'company_name' => __('اسم الشركة'),
            'exchange_rate' => __('سعر الصرف'),
        ]);

        Setting::put(Setting::COMPANY_NAME, $data['company_name']);
        Setting::put(Setting::EXCHANGE_RATE, (string) $data['exchange_rate']);

        if ($request->boolean('apply_to_existing')) {
            AdEntry::query()->whereNull('exchange_rate')->update(['exchange_rate' => $data['exchange_rate']]);
            Payment::query()->whereNull('exchange_rate')->update(['exchange_rate' => $data['exchange_rate']]);
        }

        return redirect()->route('settings.edit')->with('status', __('تم حفظ الإعدادات.'));
    }
}
