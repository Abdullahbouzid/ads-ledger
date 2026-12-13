@extends('layouts.app')

@section('title', __('تعديل الإعلان'))
@section('subtitle', $entry->label)

@section('content')
    <div class="page-head">
        <div>
            <div class="page-title">{{ __('تعديل الإعلان') }}</div>
            <div class="page-sub">{{ $entry->brand?->name }} · {{ $entry->period_label }}</div>
        </div>
        <div class="actions">
            <a class="btn btn-ghost" href="{{ route('brands.show', $entry->brand_id) }}">{{ __('رجوع') }}</a>
        </div>
    </div>

    <div class="card" style="max-width:980px">
        <div class="card-body">
            @include('entries._form')
        </div>
    </div>
@endsection
