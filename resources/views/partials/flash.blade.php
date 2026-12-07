@if (session('status'))
    <div class="flash">
        <x-icon name="check" style="width:16px;height:16px" />
        <span>{{ session('status') }}</span>
    </div>
@endif

@if ($errors->any() && ! request()->routeIs('login'))
    <div class="flash error">
        <x-icon name="trash" style="width:16px;height:16px" />
        <span>{{ $errors->first() }}</span>
    </div>
@endif
