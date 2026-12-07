@extends('layouts.app')

@section('title', 'إعلان جديد')
@section('subtitle', 'تسجيل إعلان ممول جديد')

@section('content')
    <div class="page-head">
        <div>
            <div class="page-title">إعلان جديد</div>
            <div class="page-sub">سجّل المبلغ المخصص والمبلغ النهائي المصروف والفترة</div>
        </div>
        <div class="actions">
            <a class="btn btn-ghost" href="{{ route('entries.index') }}">رجوع</a>
        </div>
    </div>

    <div class="card" style="max-width:900px">
        <div class="card-body">
            @include('entries._form')
        </div>
    </div>
@endsection
