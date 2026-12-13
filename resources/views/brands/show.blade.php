@extends('layouts.app')

@section('title', $brand->name)
@section('subtitle', __('تفاصيل الصفحة والإعلانات والدفعات'))

@section('content')
    <div class="hero" style="background: linear-gradient(135deg, {{ $brand->color }}, {{ $brand->color }}cc)">
        <div class="hero-actions">
            <a class="btn btn-sm" href="{{ route('brands.edit', $brand) }}"><x-icon name="edit" /> {{ __('تعديل') }}</a>
            <a class="btn btn-sm" href="{{ route('export.entries', ['brand' => $brand->id, 'from' => $from, 'to' => $to]) }}">
                <x-icon name="download" /> {{ __('تصدير') }}
            </a>
        </div>

        <div class="eyebrow">{{ __('صفحة إعلانية') }}</div>
        <h1>{{ $brand->name }}</h1>

        <div class="hero-stats">
            <div>{{ __('الميزانية') }}<strong>{{ usd($totals->budget) }}</strong></div>
            <div>{{ __('المصروف') }}<strong>{{ usd($totals->spent) }}</strong></div>
            <div>{{ __('المدفوع') }}<strong>{{ usd($totals->paid()) }}</strong></div>
            <div>{{ __('المتبقي بالدولار') }}<strong>{{ usd($totals->remainingUsd()) }}</strong></div>
            <div>{{ __('المتبقي بالدينار') }}<strong>{{ lyd($totals->remainingLyd()) }}</strong></div>
        </div>
    </div>

    <div class="card mt-2">
        <div class="card-head">
            <div>
                <div class="card-title">{{ __('الإعلانات') }}</div>
                <div class="card-sub">
                    {{ __(':count إعلان', ['count' => num($entries->total())]) }} ·
                    {{ $from || $to ? __('فترة مخصصة') : __('كل الفترات') }}
                </div>
            </div>
            <div class="actions">
                <form method="GET" action="{{ route('brands.show', $brand) }}" class="filter-bar">
                    <div class="field">
                        <label class="label" for="from">{{ __('من') }}</label>
                        <input class="input num" type="date" id="from" name="from" value="{{ $from }}">
                    </div>
                    <div class="field">
                        <label class="label" for="to">{{ __('إلى') }}</label>
                        <input class="input num" type="date" id="to" name="to" value="{{ $to }}">
                    </div>
                    <button class="btn btn-ghost" type="submit"><x-icon name="filter" /></button>
                    @if ($from || $to)
                        <a class="btn btn-ghost" href="{{ route('brands.show', $brand) }}">{{ __('إلغاء') }}</a>
                    @endif
                </form>
                <a class="btn btn-primary btn-sm" href="{{ route('entries.create', ['brand' => $brand->id]) }}">
                    <x-icon name="plus" /> {{ __('إعلان') }}
                </a>
            </div>
        </div>

        <div class="card-body tight">
            @if ($entries->isEmpty())
                <div class="empty">
                    <strong>{{ __('لا توجد إعلانات') }}</strong>
                    {{ __('أضف أول إعلان لهذه الصفحة مع المبلغ والفترة.') }}
                </div>
            @else
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('الفترة') }}</th>
                                <th>{{ __('الإعلان') }}</th>
                                <th>{{ __('القيمة') }}</th>
                                <th>{{ __('القيمة النهائية') }}</th>
                                <th class="col-rate">{{ __('سعر الصرف') }}</th>
                                <th>{{ __('القيمة بالدينار') }}</th>
                                <th>{{ __('الفرق') }}</th>
                                <th>{{ __('الحالة') }}</th>
                                <th>{{ __('ملاحظات') }}</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($entries as $entry)
                                @php($diff = (float) $entry->budget - (float) $entry->spent)
                                <tr>
                                    <td class="row-num">{{ $entries->firstItem() + $loop->index }}</td>
                                    <td class="nowrap muted">{{ $entry->period_label }}</td>
                                    <td>
                                        @if ($entry->url)
                                            <a href="{{ $entry->url }}" target="_blank" rel="noopener"
                                               title="{{ $entry->url }}">
                                                {{ $entry->label }} <x-icon name="external" style="width:12px;height:12px" />
                                            </a>
                                        @else
                                            {{ $entry->label }}
                                        @endif
                                    </td>
                                    <td class="money">{{ usd($entry->budget) }}</td>
                                    <td class="money">{{ usd($entry->spent) }}</td>
                                    <td class="num muted col-rate">{{ rate_label($entry->rate()) }}</td>
                                    <td class="money">{{ lyd($entry->spentLyd()) }}</td>
                                    <td class="nowrap">
                                        @if (abs($diff) < 0.005)
                                            <span class="badge badge-gray">{{ __('مطابق') }}</span>
                                        @else
                                            <span class="badge {{ $diff > 0 ? 'badge-amber' : 'badge-red' }}">
                                                {{ signed_usd($diff) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td><span class="badge {{ $entry->status_tone }}">{{ $entry->status_label }}</span></td>
                                    <td class="muted small">{{ $entry->note }}</td>
                                    <td class="actions">
                                        <a class="btn btn-icon" href="{{ route('entries.edit', $entry) }}">
                                            <x-icon name="edit" />
                                        </a>
                                        <form method="POST" action="{{ route('entries.destroy', $entry) }}"
                                              onsubmit="return confirm('{{ __('حذف هذا الإعلان؟') }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-icon danger" type="submit"><x-icon name="trash" /></button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3">{{ __('إجمالي المعروض') }}</td>
                                <td class="money">{{ usd($entries->getCollection()->sum('budget')) }}</td>
                                <td class="money">{{ usd($entries->getCollection()->sum('spent')) }}</td>
                                <td class="col-rate"></td>
                                <td class="money">{{ lyd($entries->getCollection()->sum(fn ($e) => $e->spentLyd())) }}</td>
                                <td colspan="4"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @endif
        </div>

        @if ($entries->hasPages())
            <div class="card-foot">{{ $entries->links() }}</div>
        @endif
    </div>

    <div class="split mt-2">
        <div class="card">
            <div class="card-head">
                <div>
                    <div class="card-title">{{ __('دفعات الصفحة') }}</div>
                    <div class="card-sub">{{ __('الدفعات المسجلة على هذه الصفحة') }}</div>
                </div>
                <div class="actions">
                    <a class="btn btn-primary btn-sm" href="{{ route('payments.create', ['brand' => $brand->id]) }}">
                        <x-icon name="plus" /> {{ __('دفعة') }}
                    </a>
                </div>
            </div>
            <div class="card-body tight">
                @if ($payments->isEmpty())
                    <div class="empty"><strong>{{ __('لا دفعات') }}</strong> {{ __('سجّل دفعة أولى للصفحة لتظهر هنا.') }}</div>
                @else
                    <div class="table-wrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>{{ __('الدفعة') }}</th>
                                    <th>{{ __('الخزينة') }}</th>
                                    <th>{{ __('المبلغ') }}</th>
                                    <th>{{ __('بالدينار') }}</th>
                                    <th>{{ __('التاريخ') }}</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($payments as $payment)
                                    <tr>
                                        <td><span class="badge badge-blue">{{ $payment->label }}</span></td>
                                        <td class="muted small">{{ $payment->treasury?->name ?? '—' }}</td>
                                        <td class="money">
                                            {{ $payment->currency === 'LYD' ? lyd($payment->amount) : usd($payment->amount) }}
                                        </td>
                                        <td class="money">{{ lyd($payment->lydAmount()) }}</td>
                                        <td class="muted nowrap">{{ $payment->paid_at?->format('d/m/Y') }}</td>
                                        <td class="actions">
                                            <a class="btn btn-icon" href="{{ route('payments.edit', $payment) }}">
                                                <x-icon name="edit" />
                                            </a>
                                            <form method="POST" action="{{ route('payments.destroy', $payment) }}"
                                                  onsubmit="return confirm('{{ __('حذف هذه الدفعة؟') }}')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-icon danger" type="submit"><x-icon name="trash" /></button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-head">
                <div class="card-title">{{ __('ملخص الحساب') }}</div>
            </div>
            <div class="card-body">
                <div class="summary-grid">
                    <div class="sum-block sum-blue">
                        <div class="k">{{ __('إجمالي المصروف') }}</div>
                        <div class="v">{{ usd($totals->spent) }}</div>
                    </div>
                    <div class="sum-block sum-green">
                        <div class="k">{{ __('إجمالي المدفوع') }}</div>
                        <div class="v">{{ usd($totals->paid()) }}</div>
                    </div>
                    <div class="sum-block sum-yellow">
                        <div class="k">{{ __('المتبقي بالدولار') }}</div>
                        <div class="v">{{ usd($totals->remainingUsd()) }}</div>
                    </div>
                    <div class="sum-block sum-dark">
                        <div class="k">{{ __('المتبقي بالدينار') }}</div>
                        <div class="v">{{ lyd($totals->remainingLyd()) }}</div>
                    </div>
                </div>

                <div class="divider"></div>
                <div class="small muted">
                    {{ __('المصروف بالدينار يُحسب بسعر الصرف المثبّت لكل إعلان، ويمكن تعديل السعر الافتراضي من') }}
                    <a href="{{ route('settings.edit') }}">{{ __('الإعدادات') }}</a>.
                </div>
            </div>
        </div>
    </div>
@endsection
