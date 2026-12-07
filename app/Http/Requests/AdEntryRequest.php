<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdEntryRequest extends FormRequest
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
            'title' => ['nullable', 'string', 'max:191', 'required_without:url'],
            'url' => ['nullable', 'string', 'max:500'],
            'budget' => ['required', 'numeric', 'min:0', 'max:99999999'],
            'spent' => ['required', 'numeric', 'min:0', 'max:99999999'],
            'period_from' => ['nullable', 'date'],
            'period_to' => ['nullable', 'date', 'after_or_equal:period_from'],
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
            'title' => 'وصف الإعلان',
            'url' => 'الرابط',
            'budget' => 'القيمة',
            'spent' => 'القيمة النهائية',
            'period_from' => 'تاريخ البداية',
            'period_to' => 'تاريخ النهاية',
            'note' => 'ملاحظات',
        ];
    }

    protected function prepareForValidation(): void
    {
        $url = trim((string) $this->input('url'));

        if ($url !== '' && ! preg_match('~^https?://~i', $url)) {
            $url = 'https://'.ltrim($url, '/');
        }

        $this->merge([
            'url' => $url !== '' ? $url : null,
            'title' => filled($this->input('title')) ? trim((string) $this->input('title')) : null,
        ]);
    }
}
