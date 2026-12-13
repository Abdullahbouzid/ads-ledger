@extends('layouts.app')

@section('title', __('الصفحات'))
@section('subtitle', __('إدارة الصفحات والحسابات الإعلانية'))

@section('content')
    <div class="page-head">
        <div>
            <div class="page-title">{{ __('الصفحات') }}</div>
            <div class="page-sub">{{ __(':count صفحة مسجلة', ['count' => num($brands->count())]) }}</div>
        </div>
        <div class="actions">
            <a class="btn btn-primary" href="{{ route('brands.create') }}"><x-icon name="plus" /> {{ __('صفحة جديدة') }}</a>
        </div>
    </div>

    @if ($brands->isEmpty())
        <div class="card">
            <div class="empty">
                <strong>{{ __('لا توجد صفحات') }}</strong>
                {{ __('أضف أول صفحة (مثل فلافل القدس أو فرع الزين) لتبدأ بتسجيل الإعلانات.') }}
            </div>
        </div>
    @else
        <div class="brand-grid">
            @foreach ($brands as $brand)
                @php($t = $byBrand->get($brand->id) ?? \App\Support\Totals::empty(\App\Models\Setting::exchangeRate()))
                <div class="brand-card">
                    <div class="top" style="background: {{ $brand->color }}">
                        <div class="name">{{ $brand->name }}</div>
                        <div class="meta">
                            {{ __(':count إعلان', ['count' => num($brand->entries_count)]) }}
                            @unless ($brand->is_active) · {{ __('غير نشطة') }} @endunless
                        </div>
                    </div>
                    <div class="body">
                        <div class="kv"><span>{{ __('المصروف') }}</span><strong>{{ usd($t->spent) }}</strong></div>
                        <div class="kv"><span>{{ __('المدفوع') }}</span><strong>{{ usd($t->paid()) }}</strong></div>
                        <div class="kv">
                            <span>{{ __('المتبقي') }}</span>
                            <strong class="{{ $t->remainingUsd() > 0 ? 'negative' : 'positive' }}">
                                {{ usd($t->remainingUsd()) }}
                            </strong>
                        </div>
                        <div class="kv"><span>{{ __('المتبقي بالدينار') }}</span><strong>{{ lyd($t->remainingLyd()) }}</strong></div>
                    </div>
                    <div class="foot">
                        <a class="btn btn-ghost btn-sm" href="{{ route('brands.show', $brand) }}">{{ __('فتح الصفحة') }}</a>
                        <a class="btn btn-icon" href="{{ route('brands.edit', $brand) }}"><x-icon name="edit" /></a>
                        <form method="POST" action="{{ route('brands.destroy', $brand) }}"
                              onsubmit="return confirm('{{ __('سيتم حذف الصفحة وكل إعلاناتها ودفعاتها. متابعة؟') }}')">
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
