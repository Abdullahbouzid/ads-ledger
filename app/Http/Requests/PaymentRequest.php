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
            'label' => ['required', 'string', 'max:100'],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:999999999'],
            'currency' => ['required', 'string', Rule::in(Payment::CURRENCIES)],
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
            'brand_id' => 'الصفحة',
            'label' => 'نوع الدفعة',
            'amount' => 'المبلغ',
            'currency' => 'العملة',
            'paid_at' => 'تاريخ الدفع',
            'note' => 'ملاحظات',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'brand_id' => $this->filled('brand_id') ? $this->input('brand_id') : null,
            'currency' => strtoupper((string) $this->input('currency', 'USD')),
        ]);
    }
}
