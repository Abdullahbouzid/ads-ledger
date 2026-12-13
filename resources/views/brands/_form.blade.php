@php($editing = $brand->exists)

<form method="POST" action="{{ $editing ? route('brands.update', $brand) : route('brands.store') }}">
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <div class="form-grid">
        <div class="field">
            <label class="label" for="name">{{ __('اسم الصفحة') }}</label>
            <input class="input" id="name" name="name" value="{{ old('name', $brand->name) }}"
                   required maxlength="100" placeholder="{{ __('مثال: فلافل القدس') }}">
            @error('name') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label" for="color">{{ __('لون الصفحة') }}</label>
            <input class="input" id="color" name="color" type="color"
                   value="{{ old('color', $brand->color ?: '#1f6feb') }}"
                   style="height:42px;padding:4px 6px">
            @error('color') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label" for="sort_order">{{ __('ترتيب العرض') }}</label>
            <input class="input num" id="sort_order" name="sort_order" type="number" min="0" max="9999"
                   value="{{ old('sort_order', $brand->sort_order ?? 0) }}">
            @error('sort_order') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label">{{ __('الحالة') }}</label>
            <label class="input" style="display:flex;align-items:center;gap:8px;cursor:pointer">
                <input type="checkbox" name="is_active" value="1"
                       @checked(old('is_active', $brand->is_active ?? true))>
                <span class="small">{{ __('صفحة نشطة') }}</span>
            </label>
        </div>

        <div class="field full">
            <label class="label" for="notes">{{ __('ملاحظات') }}</label>
            <textarea class="textarea" id="notes" name="notes" maxlength="2000">{{ old('notes', $brand->notes) }}</textarea>
            @error('notes') <div class="error">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="form-actions">
        <a class="btn btn-ghost" href="{{ $editing ? route('brands.show', $brand) : route('brands.index') }}">{{ __('إلغاء') }}</a>
        <button class="btn btn-primary" type="submit">
            <x-icon name="check" /> {{ $editing ? __('حفظ التعديلات') : __('إضافة الصفحة') }}
        </button>
    </div>
</form>
