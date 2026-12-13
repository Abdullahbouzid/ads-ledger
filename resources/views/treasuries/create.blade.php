@extends('layouts.app')

@section('title', __('خزينة جديدة'))
@section('subtitle', __('إضافة وسيلة دفع'))

@section('content')
    <div class="page-head">
        <div>
            <div class="page-title">{{ __('خزينة جديدة') }}</div>
            <div class="page-sub">{{ __('مثال: خزينة المصرف أو خزينة الكاش') }}</div>
        </div>
        <div class="actions">
            <a class="btn btn-ghost" href="{{ route('treasuries.index') }}">{{ __('رجوع') }}</a>
        </div>
    </div>

    <div class="card" style="max-width:900px">
        <div class="card-body">
            @include('treasuries._form')
        </div>
    </div>
@endsection
