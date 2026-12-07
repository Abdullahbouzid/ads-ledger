@extends('layouts.app')

@section('title', 'الدفعات')
@section('subtitle', 'الدفعات المستلمة من العملاء')

@section('content')
    <div class="page-head">
        <div>
            <div class="page-title">الدفعات</div>
            <div class="page-sub">{{ num($payments->total()) }} دفعة مسجلة</div>
        </div>
        <div class="actions">
            <a class="btn btn-ghost" href="{{ route('export.payments') }}"><x-icon name="download" /> تصدير CSV</a>
            <a class="btn btn-primary" href="{{ route('payments.create') }}"><x-icon name="plus" /> دفعة جديدة</a>
        </div>
    </div>

    <div class="stats">
        <div class="stat tone-green">
            <div class="stat-icon"><x-icon name="wallet" /></div>
            <div class="stat-label">إجمالي المدفوعات</div>
            <div class="stat-value">{{ usd($totals->paid()) }}</div>
            <div class="stat-hint">محوّلة إلى الدولار</div>
        </div>
        <div class="stat">
            <div class="stat-label">مدفوع بالدولار</div>
            <div class="stat-value">{{ usd($totals->paidUsd) }}</div>
        </div>
        <div class="stat tone-amber">
            <div class="stat-label">مدفوع بالدينار</div>
            <div class="stat-value">{{ iqd($totals->paidIqd) }}</div>
        </div>
        <div class="stat {{ $totals->isSettled() ? 'tone-green' : 'tone-red' }}">
            <div class="stat-label">المتبقي على العميل</div>
            <div class="stat-value">{{ usd($totals->remainingUsd()) }}</div>
            <div class="stat-hint">{{ iqd($totals->remainingIqd()) }}</div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('payments.index') }}" class="filter-bar">
                <div class="field">
                    <label class="label" for="brand">النطاق</label>
                    <select class="select" id="brand" name="brand">
                        <option value="">كل الدفعات</option>
                        <option value="general" @selected(($filters['brand'] ?? null) === 'general')>الحساب العام فقط</option>
                    </select>
                </div>
                <div class="field">
                    <label class="label" for="from">من تاريخ</label>
                    <input class="input num" type="date" id="from" name="from" value="{{ $filters['from'] ?? null }}">
                </div>
                <div class="field">
                    <label class="label" for="to">إلى تاريخ</label>
                    <input class="input num" type="date" id="to" name="to" value="{{ $filters['to'] ?? null }}">
                </div>
                <button class="btn btn-primary" type="submit"><x-icon name="filter" /> تصفية</button>
                @if (array_filter($filters))
                    <a class="btn btn-ghost" href="{{ route('payments.index') }}">إعادة تعيين</a>
                @endif
            </form>
        </div>
    </div>

    <div class="card mt-2">
        <div class="card-body tight">
            @if ($payments->isEmpty())
                <div class="empty">
                    <strong>لا دفعات</strong>
                    سجّل الدفعة الأولى للعميل لتبدأ بمتابعة المتبقي.
                </div>
            @else
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>الدفعة</th>
                                <th>الصفحة</th>
                                <th>المبلغ</th>
                                <th>بالدولار</th>
                                <th>التاريخ</th>
                                <th>ملاحظات</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($payments as $payment)
                                <tr>
                                    <td><span class="badge badge-blue">{{ $payment->label }}</span></td>
                                    <td>{{ $payment->brand?->name ?? 'الحساب العام' }}</td>
                                    <td class="money">
                                        {{ $payment->currency === 'IQD' ? iqd($payment->amount) : usd($payment->amount) }}
                                    </td>
                                    <td class="money muted">{{ usd($payment->usdAmount($totals->rate)) }}</td>
                                    <td class="nowrap muted">{{ $payment->paid_at?->format('d/m/Y') }}</td>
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
                        <tfoot>
                            <tr>
                                <td colspan="2">الإجمالي</td>
                                <td class="money">{{ usd($payments->getCollection()->sum(fn ($p) => $p->usdAmount($totals->rate))) }}</td>
                                <td colspan="4"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @endif
        </div>
        @if ($payments->hasPages())
            <div class="card-foot">{{ $payments->links() }}</div>
        @endif
    </div>
@endsection
