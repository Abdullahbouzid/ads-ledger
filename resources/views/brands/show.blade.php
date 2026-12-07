@extends('layouts.app')

@section('title', $brand->name)
@section('subtitle', 'تفاصيل الصفحة والإعلانات والدفعات')

@section('content')
    <div class="hero" style="background: linear-gradient(135deg, {{ $brand->color }}, {{ $brand->color }}cc)">
        <div class="hero-actions">
            <a class="btn btn-sm" href="{{ route('brands.edit', $brand) }}"><x-icon name="edit" /> تعديل</a>
            <a class="btn btn-sm" href="{{ route('export.entries', ['brand' => $brand->id, 'from' => $from, 'to' => $to]) }}">
                <x-icon name="download" /> تصدير
            </a>
        </div>

        <div class="eyebrow">صفحة إعلانية</div>
        <h1>{{ $brand->name }}</h1>

        <div class="hero-stats">
            <div>الميزانية<strong>{{ usd($totals->budget) }}</strong></div>
            <div>المصروف<strong>{{ usd($totals->spent) }}</strong></div>
            <div>المدفوع<strong>{{ usd($totals->paid()) }}</strong></div>
            <div>المتبقي بالدولار<strong>{{ usd($totals->remainingUsd()) }}</strong></div>
            <div>المتبقي بالدينار<strong>{{ iqd($totals->remainingIqd()) }}</strong></div>
        </div>
    </div>

    <div class="card mt-2">
        <div class="card-head">
            <div>
                <div class="card-title">الإعلانات</div>
                <div class="card-sub">{{ num($entries->total()) }} إعلان · {{ $from || $to ? 'فترة مخصصة' : 'كل الفترات' }}</div>
            </div>
            <div class="actions">
                <form method="GET" action="{{ route('brands.show', $brand) }}" class="filter-bar">
                    <div class="field">
                        <label class="label" for="from">من</label>
                        <input class="input num" type="date" id="from" name="from" value="{{ $from }}">
                    </div>
                    <div class="field">
                        <label class="label" for="to">إلى</label>
                        <input class="input num" type="date" id="to" name="to" value="{{ $to }}">
                    </div>
                    <button class="btn btn-ghost" type="submit"><x-icon name="filter" /></button>
                    @if ($from || $to)
                        <a class="btn btn-ghost" href="{{ route('brands.show', $brand) }}">إلغاء</a>
                    @endif
                </form>
                <a class="btn btn-primary btn-sm" href="{{ route('entries.create', ['brand' => $brand->id]) }}">
                    <x-icon name="plus" /> إعلان
                </a>
            </div>
        </div>

        <div class="card-body tight">
            @if ($entries->isEmpty())
                <div class="empty">
                    <strong>لا توجد إعلانات</strong>
                    أضف أول إعلان لهذه الصفحة مع المبلغ والفترة.
                </div>
            @else
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>الفترة</th>
                                <th>الإعلان</th>
                                <th>القيمة</th>
                                <th>القيمة النهائية</th>
                                <th>الفرق</th>
                                <th>ملاحظات</th>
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
                                    <td class="nowrap">
                                        @if (abs($diff) < 0.005)
                                            <span class="badge badge-gray">مطابق</span>
                                        @else
                                            <span class="badge {{ $diff > 0 ? 'badge-amber' : 'badge-red' }}">
                                                {{ signed_usd($diff) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="muted small">{{ $entry->note }}</td>
                                    <td class="actions">
                                        <a class="btn btn-icon" href="{{ route('entries.edit', $entry) }}">
                                            <x-icon name="edit" />
                                        </a>
                                        <form method="POST" action="{{ route('entries.destroy', $entry) }}"
                                              onsubmit="return confirm('حذف هذا الإعلان؟')">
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
                                <td colspan="3">إجمالي المعروض</td>
                                <td class="money">{{ usd($entries->getCollection()->sum('budget')) }}</td>
                                <td class="money">{{ usd($entries->getCollection()->sum('spent')) }}</td>
                                <td colspan="3"></td>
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
                    <div class="card-title">دفعات الصفحة</div>
                    <div class="card-sub">الدفعات المسجلة على هذه الصفحة</div>
                </div>
                <div class="actions">
                    <a class="btn btn-primary btn-sm" href="{{ route('payments.create', ['brand' => $brand->id]) }}">
                        <x-icon name="plus" /> دفعة
                    </a>
                </div>
            </div>
            <div class="card-body tight">
                @if ($payments->isEmpty())
                    <div class="empty"><strong>لا دفعات</strong> سجّل دفعة أولى للصفحة لتظهر هنا.</div>
                @else
                    <div class="table-wrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>الدفعة</th>
                                    <th>المبلغ</th>
                                    <th>التاريخ</th>
                                    <th>ملاحظات</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($payments as $payment)
                                    <tr>
                                        <td><span class="badge badge-blue">{{ $payment->label }}</span></td>
                                        <td class="money">
                                            {{ $payment->currency === 'IQD' ? iqd($payment->amount) : usd($payment->amount) }}
                                        </td>
                                        <td class="muted nowrap">{{ $payment->paid_at?->format('d/m/Y') }}</td>
                                        <td class="muted small">{{ $payment->note }}</td>
                                        <td class="actions">
                                            <a class="btn btn-icon" href="{{ route('payments.edit', $payment) }}">
                                                <x-icon name="edit" />
                                            </a>
                                            <form method="POST" action="{{ route('payments.destroy', $payment) }}"
                                                  onsubmit="return confirm('حذف هذه الدفعة؟')">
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
                <div class="card-title">ملخص الحساب</div>
            </div>
            <div class="card-body">
                <div class="summary-grid">
                    <div class="sum-block sum-blue">
                        <div class="k">إجمالي المصروف</div>
                        <div class="v">{{ usd($totals->spent) }}</div>
                    </div>
                    <div class="sum-block sum-green">
                        <div class="k">إجمالي المدفوع</div>
                        <div class="v">{{ usd($totals->paid()) }}</div>
                    </div>
                    <div class="sum-block sum-yellow">
                        <div class="k">المتبقي بالدولار</div>
                        <div class="v">{{ usd($totals->remainingUsd()) }}</div>
                    </div>
                    <div class="sum-block sum-dark">
                        <div class="k">المتبقي بالدينار</div>
                        <div class="v">{{ iqd($totals->remainingIqd()) }}</div>
                    </div>
                </div>

                <div class="divider"></div>
                <div class="small muted">
                    يتم تحويل المتبقي إلى الدينار بسعر الصرف الحالي
                    <strong class="ltr">1$ = {{ num($totals->rate) }} د.ع</strong>،
                    ويمكن تعديل السعر من <a href="{{ route('settings.edit') }}">الإعدادات</a>.
                </div>
            </div>
        </div>
    </div>
@endsection
