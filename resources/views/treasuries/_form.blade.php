@php($editing = $treasury->exists)

<form method="POST" action="{{ $editing ? route('treasuries.update', $treasury) : route('treasuries.store') }}">
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <div class="form-grid">
        <div class="field">
            <label class="label" for="name">{{ __('اسم الخزينة') }}</label>
            <input class="input" id="name" name="name" value="{{ old('name', $treasury->name) }}"
                   required maxlength="100" placeholder="{{ __('خزينة المصرف') }}">
            @error('name') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label" for="type">{{ __('النوع') }}</label>
            <select class="select" id="type" name="type" required>
                <option value="bank" @selected(old('type', $treasury->type) === 'bank')>{{ __('مصرف') }}</option>
                <option value="cash" @selected(old('type', $treasury->type) === 'cash')>{{ __('كاش') }}</option>
            </select>
            @error('type') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label" for="currency">{{ __('عملة الخزينة') }}</label>
            <select class="select" id="currency" name="currency" required>
                <option value="USD" @selected(old('currency', $treasury->currency ?? 'USD') === 'USD')>{{ __('دولار أمريكي (USD)') }}</option>
                <option value="LYD" @selected(old('currency', $treasury->currency) === 'LYD')>{{ __('دينار ليبي (LYD)') }}</option>
            </select>
            <div class="muted small">{{ __('تُعرض أرصدة الخزينة وحركاتها بهذه العملة') }}</div>
            @error('currency') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label" for="opening_balance">{{ __('الرصيد الافتتاحي (بعملة الخزينة)') }}</label>
            <input class="input num" id="opening_balance" name="opening_balance" type="number" step="0.01" min="0"
                   value="{{ old('opening_balance', $treasury->opening_balance ?? 0) }}">
            @error('opening_balance') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label" for="sort_order">{{ __('ترتيب العرض') }}</label>
            <input class="input num" id="sort_order" name="sort_order" type="number" min="0" max="9999"
                   value="{{ old('sort_order', $treasury->sort_order ?? 0) }}">
            @error('sort_order') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label">{{ __('الحالة') }}</label>
            <label class="input" style="display:flex;align-items:center;gap:8px;cursor:pointer">
                <input type="checkbox" name="is_active" value="1"
                       @checked(old('is_active', $treasury->is_active ?? true))>
                <span class="small">{{ __('خزينة نشطة') }}</span>
            </label>
        </div>

        <div class="field full">
            <label class="label" for="notes">{{ __('ملاحظات') }}</label>
            <textarea class="textarea" id="notes" name="notes" maxlength="2000">{{ old('notes', $treasury->notes) }}</textarea>
            @error('notes') <div class="error">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="form-actions">
        <a class="btn btn-ghost" href="{{ route('treasuries.index') }}">{{ __('إلغاء') }}</a>
        <button class="btn btn-primary" type="submit">
            <x-icon name="check" /> {{ $editing ? __('حفظ التعديلات') : __('إضافة الخزينة') }}
        </button>
    </div>
</form>
