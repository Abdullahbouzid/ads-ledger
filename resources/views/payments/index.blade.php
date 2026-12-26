@extends('layouts.app')

@section('title', __('الدفعات'))
@section('subtitle', __('الدفعات المستلمة من العملاء'))

@section('content')
    <div class="page-head">
        <div>
            <div class="page-title">{{ __('الدفعات') }}</div>
            <div class="page-sub">{{ __(':count دفعة مسجلة', ['count' => num($payments->total())]) }}</div>
        </div>
        <div class="actions">
            <a class="btn btn-ghost" href="{{ route('export.payments') }}"><x-icon name="download" /> {{ __('تصدير CSV') }}</a>
            <a class="btn btn-primary" href="{{ route('payments.create') }}"><x-icon name="plus" /> {{ __('دفعة جديدة') }}</a>
        </div>
    </div>

    <div class="stats">
        <div class="stat tone-green">
            <div class="stat-icon"><x-icon name="wallet" /></div>
            <div class="stat-label">{{ __('إجمالي المدفوعات') }}</div>
            <div class="stat-value">{{ usd($totals->paid()) }}</div>
            <div class="stat-hint">{{ __('شامل دفعات الدينار المحوّلة') }}</div>
        </div>
        <div class="stat">
            <div class="stat-label">{{ __('مدفوع بالدولار') }}</div>
            <div class="stat-value">{{ usd($totals->paidUsd) }}</div>
            <div class="stat-hint">{{ __('قبل التحويل') }}</div>
        </div>
        <div class="stat tone-amber">
            <div class="stat-label">{{ __('عدد الدفعات') }}</div>
            <div class="stat-value">{{ num($payments->total()) }}</div>
            <div class="stat-hint">{{ __('دفعة مسجلة') }}</div>
        </div>
        <div class="stat {{ $totals->isSettled() ? 'tone-green' : 'tone-red' }}">
            <div class="stat-label">{{ __('المتبقي على العميل') }}</div>
            <div class="stat-value">{{ usd($totals->remainingUsd()) }}</div>
            <div class="stat-hint">{{ __('المصروف − المدفوع') }}</div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('payments.index') }}" class="filter-bar">
                <div class="field">
                    <label class="label" for="treasury">{{ __('الخزينة') }}</label>
                    <select class="select" id="treasury" name="treasury">
                        <option value="">{{ __('كل الخزائن') }}</option>
                        @foreach ($treasuries as $treasury)
                            <option value="{{ $treasury->id }}" @selected((int) ($filters['treasury'] ?? 0) === $treasury->id)>
                                {{ $treasury->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label class="label" for="brand">{{ __('النطاق') }}</label>
                    <select class="select" id="brand" name="brand">
                        <option value="">{{ __('كل الدفعات') }}</option>
                        <option value="general" @selected(($filters['brand'] ?? null) === 'general')>{{ __('الحساب العام فقط') }}</option>
                    </select>
                </div>
                <div class="field">
                    <label class="label" for="from">{{ __('من تاريخ') }}</label>
                    <input class="input num" type="date" id="from" name="from" value="{{ $filters['from'] ?? null }}">
                </div>
                <div class="field">
                    <label class="label" for="to">{{ __('إلى تاريخ') }}</label>
                    <input class="input num" type="date" id="to" name="to" value="{{ $filters['to'] ?? null }}">
                </div>
                <button class="btn btn-primary" type="submit"><x-icon name="filter" /> {{ __('تصفية') }}</button>
                @if (array_filter($filters))
                    <a class="btn btn-ghost" href="{{ route('payments.index') }}">{{ __('إعادة تعيين') }}</a>
                @endif
            </form>
        </div>
    </div>

    <div class="card mt-2">
        <div class="card-body tight">
            @if ($payments->isEmpty())
                <div class="empty">
                    <strong>{{ __('لا دفعات') }}</strong>
                    {{ __('سجّل الدفعة الأولى للعميل لتبدأ بمتابعة المتبقي.') }}
                </div>
            @else
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>{{ __('الدفعة') }}</th>
                                <th>{{ __('الصفحة') }}</th>
                                <th>{{ __('المبلغ') }}</th>
                                <th class="col-rate">{{ __('سعر الصرف') }}</th>
                                <th class="col-lyd">{{ __('القيمة بالدينار') }}</th>
                                <th>{{ __('بطاقة الدفع') }}</th>
                                <th>{{ __('خزينة الدينار') }}</th>
                                <th>{{ __('التاريخ') }}</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($payments as $payment)
                                <tr>
                                    <td><span class="badge badge-blue">{{ $payment->label }}</span></td>
                                    <td>
                                        <div>{{ $payment->brand?->name ?? __('الحساب العام') }}</div>
                                        @if ($payment->note)
                                            <div class="muted small">{{ $payment->note }}</div>
                                        @endif
                                    </td>
                                    <td class="money">{{ usd($payment->usdAmount()) }}</td>
                                    <td class="num muted col-rate">{{ rate_label($payment->rate()) }}</td>
                                    <td class="num muted col-lyd">{{ lyd($payment->lydAmount()) }}</td>
                                    <td class="muted small">
                                        <span class="badge badge-gray">{{ $payment->treasury?->currency_short ?? 'USD' }}</span>
                                        {{ $payment->treasury?->name ?? '—' }}
                                    </td>
                                    <td class="muted small">
                                        <span class="badge badge-gray">{{ $payment->settlementTreasury?->currency_short ?? 'LYD' }}</span>
                                        {{ $payment->settlementTreasury?->name ?? '—' }}
                                    </td>
                                    <td class="nowrap muted">{{ $payment->paid_at?->format('d/m/Y') }}</td>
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
                        <tfoot>
                            <tr>
                                <td colspan="2">{{ __('إجمالي المعروض') }}</td>
                                <td class="money">{{ usd($payments->getCollection()->sum(fn ($p) => $p->usdAmount())) }}</td>
                                <td class="col-rate"></td>
                                <td class="money col-lyd">{{ lyd($payments->getCollection()->sum(fn ($p) => $p->lydAmount())) }}</td>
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
