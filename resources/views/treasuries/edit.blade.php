@extends('layouts.app')

@section('title', __('تعديل الخزينة'))
@section('subtitle', $treasury->name)

@section('content')
    <div class="page-head">
        <div>
            <div class="page-title">{{ __('تعديل الخزينة') }}</div>
            <div class="page-sub">{{ $treasury->name }}</div>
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
