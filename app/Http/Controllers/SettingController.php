<?php

namespace App\Http\Controllers;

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
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:100'],
            'exchange_rate' => ['required', 'integer', 'min:1', 'max:1000000'],
        ], [], [
            'company_name' => 'اسم الشركة',
            'exchange_rate' => 'سعر الصرف',
        ]);

        Setting::put(Setting::COMPANY_NAME, $data['company_name']);
        Setting::put(Setting::EXCHANGE_RATE, (string) $data['exchange_rate']);

        return redirect()->route('settings.edit')->with('status', 'تم حفظ الإعدادات.');
    }
}
