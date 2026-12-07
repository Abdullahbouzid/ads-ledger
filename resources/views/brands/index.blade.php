@extends('layouts.app')

@section('title', 'الصفحات')
@section('subtitle', 'إدارة الصفحات والحسابات الإعلانية')

@section('content')
    <div class="page-head">
        <div>
            <div class="page-title">الصفحات</div>
            <div class="page-sub">{{ num($brands->count()) }} صفحة مسجلة</div>
        </div>
        <div class="actions">
            <a class="btn btn-primary" href="{{ route('brands.create') }}"><x-icon name="plus" /> صفحة جديدة</a>
        </div>
    </div>

    @if ($brands->isEmpty())
        <div class="card">
            <div class="empty">
                <strong>لا توجد صفحات</strong>
                أضف أول صفحة (مثل فلافل القدس أو فرع الزين) لتبدأ بتسجيل الإعلانات.
            </div>
        </div>
    @else
        <div class="brand-grid">
            @foreach ($brands as $brand)
                @php($t = $byBrand->get($brand->id) ?? \App\Support\Totals::empty(1320))
                <div class="brand-card">
                    <div class="top" style="background: {{ $brand->color }}">
                        <div class="name">{{ $brand->name }}</div>
                        <div class="meta">
                            {{ num($brand->entries_count) }} إعلان
                            @unless ($brand->is_active) · غير نشطة @endunless
                        </div>
                    </div>
                    <div class="body">
                        <div class="kv"><span>المصروف</span><strong>{{ usd($t->spent) }}</strong></div>
                        <div class="kv"><span>المدفوع</span><strong>{{ usd($t->paid()) }}</strong></div>
                        <div class="kv">
                            <span>المتبقي</span>
                            <strong class="{{ $t->remainingUsd() > 0 ? 'negative' : 'positive' }}">
                                {{ usd($t->remainingUsd()) }}
                            </strong>
                        </div>
                        <div class="kv"><span>المتبقي بالدينار</span><strong>{{ iqd($t->remainingIqd()) }}</strong></div>
                    </div>
                    <div class="foot">
                        <a class="btn btn-ghost btn-sm" href="{{ route('brands.show', $brand) }}">فتح الصفحة</a>
                        <a class="btn btn-icon" href="{{ route('brands.edit', $brand) }}"><x-icon name="edit" /></a>
                        <form method="POST" action="{{ route('brands.destroy', $brand) }}"
                              onsubmit="return confirm('سيتم حذف الصفحة وكل إعلاناتها ودفعاتها. متابعة؟')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-icon danger" type="submit"><x-icon name="trash" /></button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
