@extends('layouts.app')

@section('title', 'تعديل الصفحة')
@section('subtitle', $brand->name)

@section('content')
    <div class="page-head">
        <div>
            <div class="page-title">تعديل: {{ $brand->name }}</div>
            <div class="page-sub">تحديث بيانات الصفحة</div>
        </div>
        <div class="actions">
            <a class="btn btn-ghost" href="{{ route('brands.show', $brand) }}">رجوع</a>
        </div>
    </div>

    <div class="card" style="max-width:820px">
        <div class="card-body">
            @include('brands._form')
        </div>
    </div>
@endsection
