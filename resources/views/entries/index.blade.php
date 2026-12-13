@extends('layouts.app')

@section('title', __('الإعلانات'))
@section('subtitle', __('كل الإعلانات الممولة في مكان واحد'))

@section('content')
    <div class="page-head">
        <div>
            <div class="page-title">{{ __('الإعلانات') }}</div>
            <div class="page-sub">{{ __(':count إعلان في النتائج الحالية', ['count' => num($entries->total())]) }}</div>
        </div>
        <div class="actions">
            <a class="btn btn-ghost" href="{{ route('export.entries', request()->only('brand', 'from', 'to', 'q', 'status')) }}">
                <x-icon name="download" /> {{ __('تصدير CSV') }}
            </a>
            <a class="btn btn-primary" href="{{ route('entries.create') }}"><x-icon name="plus" /> {{ __('إعلان جديد') }}</a>
        </div>
    </div>

    <div class="stats">
        <div class="stat">
            <div class="stat-label">{{ __('إجمالي المصروف') }}</div>
            <div class="stat-value">{{ usd($totals->spent) }}</div>
            <div class="stat-hint">{{ lyd($totals->spentLyd) }} · {{ __(':count إعلان', ['count' => num($totals->entries)]) }}</div>
        </div>
        <div class="stat tone-amber">
            <div class="stat-label">{{ __('الميزانية المخصصة') }}</div>
            <div class="stat-value">{{ usd($totals->budget) }}</div>
            <div class="stat-hint">{{ __('الفرق') }}: {{ signed_usd($totals->budgetLeft()) }}</div>
        </div>
        <div class="stat tone-green">
            <div class="stat-label">{{ __('المدفوع') }}</div>
            <div class="stat-value">{{ usd($totals->paid()) }}</div>
            <div class="stat-hint">{{ __('سعر الصرف') }} {{ rate_label($totals->rate) }}</div>
        </div>
        <div class="stat {{ $totals->isSettled() ? 'tone-green' : 'tone-red' }}">
            <div class="stat-label">{{ __('المتبقي') }}</div>
            <div class="stat-value">{{ usd($totals->remainingUsd()) }}</div>
            <div class="stat-hint">{{ lyd($totals->remainingLyd()) }}</div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('entries.index') }}" class="filter-bar">
                <div class="field">
                    <label class="label" for="brand">{{ __('الصفحة') }}</label>
                    <select class="select" id="brand" name="brand">
                        <option value="">{{ __('كل الصفحات') }}</option>
                        @foreach ($brands as $brand)
                            <option value="{{ $brand->id }}" @selected((int) $filters['brand'] === $brand->id)>
                                {{ $brand->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label class="label" for="status">{{ __('الحالة') }}</label>
                    <select class="select" id="status" name="status">
                        <option value="">{{ __('كل الحالات') }}</option>
                        @foreach ($statuses as $value => $label)
                            <option value="{{ $value }}" @selected($filters['status'] === $value)>{{ __($label) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label class="label" for="from">{{ __('من تاريخ') }}</label>
                    <input class="input num" type="date" id="from" name="from" value="{{ $filters['from'] }}">
                </div>
                <div class="field">
                    <label class="label" for="to">{{ __('إلى تاريخ') }}</label>
                    <input class="input num" type="date" id="to" name="to" value="{{ $filters['to'] }}">
                </div>
                <div class="field" style="flex:1;min-width:200px">
                    <label class="label" for="q">{{ __('بحث') }}</label>
                    <input class="input" type="search" id="q" name="q" value="{{ $filters['q'] }}"
                           placeholder="{{ __('وصف الإعلان أو الرابط أو ملاحظة') }}">
                </div>
                <button class="btn btn-primary" type="submit"><x-icon name="filter" /> {{ __('تصفية') }}</button>
                @if (array_filter($filters))
                    <a class="btn btn-ghost" href="{{ route('entries.index') }}">{{ __('إعادة تعيين') }}</a>
                @endif
            </form>
        </div>
    </div>

    <div class="card mt-2">
        <div class="card-body tight">
            @if ($entries->isEmpty())
                <div class="empty">
                    <strong>{{ __('لا نتائج') }}</strong>
                    {{ __('جرّب تغيير الفلاتر أو أضف إعلاناً جديداً.') }}
                </div>
            @else
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('الصفحة') }}</th>
                                <th>{{ __('الفترة') }}</th>
                                <th>{{ __('الإعلان') }}</th>
                                <th>{{ __('القيمة') }}</th>
                                <th>{{ __('القيمة النهائية') }}</th>
                                <th class="col-rate">{{ __('سعر الصرف') }}</th>
                                <th>{{ __('القيمة بالدينار') }}</th>
                                <th>{{ __('الحالة') }}</th>
                                <th>{{ __('ملاحظات') }}</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($entries as $entry)
                                <tr>
                                    <td class="row-num">{{ $entries->firstItem() + $loop->index }}</td>
                                    <td>
                                        <span class="badge"
                                              style="background: {{ $entry->brand->color }}1a; color: {{ $entry->brand->color }}">
                                            {{ $entry->brand->name }}
                                        </span>
                                    </td>
                                    <td class="nowrap muted">{{ $entry->period_label }}</td>
                                    <td>
                                        @if ($entry->url)
                                            <a href="{{ $entry->url }}" target="_blank" rel="noopener">{{ $entry->label }}</a>
                                        @else
                                            {{ $entry->label }}
                                        @endif
                                    </td>
                                    <td class="money">{{ usd($entry->budget) }}</td>
                                    <td class="money">{{ usd($entry->spent) }}</td>
                                    <td class="num muted col-rate">{{ rate_label($entry->rate()) }}</td>
                                    <td class="money">{{ lyd($entry->spentLyd()) }}</td>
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
                    </table>
                </div>
            @endif
        </div>
        @if ($entries->hasPages())
            <div class="card-foot">{{ $entries->links() }}</div>
        @endif
    </div>
@endsection
