@extends('layouts.app')

@section('title', __('الإعدادات'))
@section('subtitle', __('بيانات الشركة وسعر الصرف'))

@section('content')
    <div class="page-head">
        <div>
            <div class="page-title">{{ __('الإعدادات') }}</div>
            <div class="page-sub">{{ __('تُستخدم هذه القيم في كل الحسابات والتقارير') }}</div>
        </div>
    </div>

    <div class="split">
        <div class="card">
            <div class="card-head">
                <div class="card-title">{{ __('الإعدادات العامة') }}</div>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('settings.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="form-grid">
                        <div class="field full">
                            <label class="label" for="company_name">{{ __('اسم الشركة / الوكالة') }}</label>
                            <input class="input" id="company_name" name="company_name" required maxlength="100"
                                   value="{{ old('company_name', $companyName) }}">
                            @error('company_name') <div class="error">{{ $message }}</div> @enderror
                        </div>

                        <div class="field">
                            <label class="label" for="exchange_rate">{{ __('سعر صرف الدولار بالدينار الليبي') }}</label>
                            <input class="input num" id="exchange_rate" name="exchange_rate" type="number" step="0.0001"
                                   min="0.0001" max="1000000" required value="{{ old('exchange_rate', $exchangeRate) }}">
                            <div class="help">{{ __('مثال: 4.85 يعني 1$ = 4.85 د.ل — يمكن استخدام الكسور') }}</div>
                            @error('exchange_rate') <div class="error">{{ $message }}</div> @enderror
                        </div>

                        <div class="field">
                            <label class="label">{{ __('تطبيق على السجلات القديمة') }}</label>
                            <label class="input" style="display:flex;align-items:center;gap:8px;cursor:pointer">
                                <input type="checkbox" name="apply_to_existing" value="1">
                                <span class="small">
                                    {{ __('تثبيت هذا السعر لكل الإعلانات والدفعات التي بدون سعر صرف (:entries إعلان، :payments دفعة)', ['entries' => $entriesUsingDefault, 'payments' => $paymentsUsingDefault]) }}
                                </span>
                            </label>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button class="btn btn-primary" type="submit"><x-icon name="check" /> {{ __('حفظ الإعدادات') }}</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-head">
                <div class="card-title">{{ __('كيف تُحسب الأرقام؟') }}</div>
            </div>
            <div class="card-body">
                <ul class="small muted" style="padding-inline-start:18px;line-height:2;margin:0">
                    <li><strong>{{ __('إجمالي المصروف') }}</strong> = {{ __('مجموع «القيمة النهائية» لكل الإعلانات.') }}</li>
                    <li><strong>{{ __('القيمة بالدينار') }}</strong> = {{ __('القيمة النهائية × سعر الصرف المثبّت في الإعلان.') }}</li>
                    <li><strong>{{ __('إجمالي المدفوع') }}</strong> = {{ __('مجموع الدفعات، مع تحويل دفعات الدولار إلى الدينار بسعر صرف كل دفعة.') }}</li>
                    <li><strong>{{ __('المتبقي بالدولار') }}</strong> = {{ __('المصروف − المدفوع.') }}</li>
                    <li><strong>{{ __('المتبقي بالدينار') }}</strong> = {{ __('مصروف الإعلانات بالدينار − الدفعات بالدينار.') }}</li>
                    <li><strong>{{ __('الخزائن') }}</strong> = {{ __('تجمع الدفعات حسب وسيلة الدفع (مصرف / كاش) وتظهر رصيد كل خزينة بالدينار.') }}</li>
                </ul>
            </div>
        </div>
    </div>
@endsection
