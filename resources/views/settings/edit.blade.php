@extends('layouts.app')

@section('title', 'الإعدادات')
@section('subtitle', 'بيانات الشركة وسعر الصرف')

@section('content')
    <div class="page-head">
        <div>
            <div class="page-title">الإعدادات</div>
            <div class="page-sub">تُستخدم هذه القيم في كل الحسابات والتقارير</div>
        </div>
    </div>

    <div class="split">
        <div class="card">
            <div class="card-head">
                <div class="card-title">الإعدادات العامة</div>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('settings.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="form-grid">
                        <div class="field full">
                            <label class="label" for="company_name">اسم الشركة / الوكالة</label>
                            <input class="input" id="company_name" name="company_name" required maxlength="100"
                                   value="{{ old('company_name', $companyName) }}">
                            @error('company_name') <div class="error">{{ $message }}</div> @enderror
                        </div>

                        <div class="field">
                            <label class="label" for="exchange_rate">سعر صرف الدولار بالدينار</label>
                            <input class="input num" id="exchange_rate" name="exchange_rate" type="number"
                                   min="1" max="1000000" required value="{{ old('exchange_rate', $exchangeRate) }}">
                            <div class="help">مثال: 1320 يعني 1$ = 1,320 د.ع</div>
                            @error('exchange_rate') <div class="error">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="form-actions">
                        <button class="btn btn-primary" type="submit"><x-icon name="check" /> حفظ الإعدادات</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-head">
                <div class="card-title">كيف تُحسب الأرقام؟</div>
            </div>
            <div class="card-body">
                <ul class="small muted" style="padding-inline-start:18px;line-height:2;margin:0">
                    <li><strong>إجمالي المصروف</strong> = مجموع «القيمة النهائية» لكل الإعلانات.</li>
                    <li><strong>إجمالي المدفوع</strong> = مجموع الدفعات، مع تحويل دفعات الدينار إلى الدولار.</li>
                    <li><strong>المتبقي بالدولار</strong> = المصروف − المدفوع.</li>
                    <li><strong>المتبقي بالدينار</strong> = المتبقي بالدولار × سعر الصرف.</li>
                    <li>القيمة الموجبة للمتبقي تعني مبلغاً مستحقاً على العميل.</li>
                </ul>
            </div>
        </div>
    </div>
@endsection
