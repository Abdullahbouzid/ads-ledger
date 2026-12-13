<?php

namespace App\Http\Requests;

use App\Models\Payment;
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
            'brand_id' => ['nullable', 'integer', 'exists:brands,id'],
            'treasury_id' => ['nullable', 'integer', 'exists:treasuries,id'],
            'label' => ['required', 'string', 'max:100'],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:999999999'],
            'currency' => ['required', 'string', Rule::in(Payment::CURRENCIES)],
            'exchange_rate' => ['required', 'numeric', 'min:0.0001', 'max:1000000'],
            'paid_at' => ['required', 'date'],
            'note' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'brand_id' => __('الصفحة'),
            'treasury_id' => __('الخزينة'),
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
            'currency' => strtoupper((string) $this->input('currency', 'USD')),
        ]);
    }
}
