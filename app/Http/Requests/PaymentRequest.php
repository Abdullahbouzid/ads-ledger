<?php

namespace App\Http\Requests;

use App\Models\Setting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'brand_id' => ['required', 'integer', 'exists:brands,id'],
            'treasury_id' => ['nullable', 'integer', 'exists:treasuries,id'],
            'settlement_treasury_id' => ['nullable', 'integer', 'exists:treasuries,id'],
            'label' => ['required', 'string', 'max:100'],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:999999999'],
            'currency' => ['required', 'string', Rule::in(['USD'])],
            'exchange_rate' => ['nullable', 'numeric', 'min:0.0001', 'max:1000000'],
            'paid_at' => ['required', 'date'],
            'note' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'brand_id.required' => __('اختر الصفحة لتظهر لك قيمة المتبقي عليها.'),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'brand_id' => __('الصفحة'),
            'treasury_id' => __('بطاقة الدفع (خزينة الدولار)'),
            'settlement_treasury_id' => __('خزينة الدينار (الكاش)'),
            'label' => __('نوع الدفعة'),
            'amount' => __('المبلغ'),
            'currency' => __('العملة'),
            'exchange_rate' => __('سعر الصرف'),
            'paid_at' => __('تاريخ الدفع'),
            'note' => __('ملاحظات'),
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'brand_id' => $this->filled('brand_id') ? $this->input('brand_id') : null,
            'treasury_id' => $this->filled('treasury_id') ? $this->input('treasury_id') : null,
            'settlement_treasury_id' => $this->filled('settlement_treasury_id') ? $this->input('settlement_treasury_id') : null,
            'currency' => 'USD',
            'exchange_rate' => $this->filled('exchange_rate') ? $this->input('exchange_rate') : Setting::exchangeRate(),
        ]);
    }
}
