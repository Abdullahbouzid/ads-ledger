@php($editing = $entry->exists)
@php($rate = old('exchange_rate', $entry->exchange_rate ?? $defaultRate))

<form method="POST" action="{{ $editing ? route('entries.update', $entry) : route('entries.store') }}" id="entry-form">
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <div class="form-grid">
        <div class="field">
            <label class="label" for="brand_id">{{ __('الصفحة') }}</label>
            <select class="select" id="brand_id" name="brand_id" required>
                <option value="">{{ __('اختر الصفحة') }}</option>
                @foreach ($brands as $brand)
                    <option value="{{ $brand->id }}" @selected((int) old('brand_id', $entry->brand_id) === $brand->id)>
                        {{ $brand->name }}
                    </option>
                @endforeach
            </select>
            @error('brand_id') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label" for="status">{{ __('حالة الإعلان') }}</label>
            <select class="select" id="status" name="status" required>
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $entry->status ?? 'active') === $value)>
                        {{ __($label) }}
                    </option>
                @endforeach
            </select>
            @error('status') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label" for="title">{{ __('وصف الإعلان') }}</label>
            <input class="input" id="title" name="title" maxlength="191"
                   value="{{ old('title', $entry->title) }}" placeholder="{{ __('اعلان ممول للصفحة') }}">
            @error('title') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label" for="url">{{ __('رابط الإعلان') }}</label>
            <input class="input ltr" id="url" name="url" maxlength="500"
                   value="{{ old('url', $entry->url) }}" placeholder="facebook.com/reel/123456">
            <div class="help">{{ __('يمكنك لصق الرابط بدون https:// وسيتم إضافتها تلقائياً.') }}</div>
            @error('url') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label" for="budget">{{ __('القيمة (المبلغ المخصص)') }}</label>
            <input class="input num" id="budget" name="budget" type="number" step="0.01" min="0"
                   value="{{ old('budget', $entry->budget) }}" required>
            @error('budget') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label" for="spent">{{ __('القيمة النهائية (المصروف الفعلي)') }}</label>
            <input class="input num" id="spent" name="spent" type="number" step="0.01" min="0"
                   value="{{ old('spent', $entry->spent) }}" required>
            @error('spent') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label" for="exchange_rate">{{ __('سعر الصرف (د.ل لكل دولار)') }}</label>
            <input class="input num" id="exchange_rate" name="exchange_rate" type="number" step="0.0001" min="0.0001"
                   value="{{ $rate }}" required>
            <div class="help">{{ __('السعر المثبّت لهذا الإعلان — يُضرب في القيمة النهائية') }}</div>
            @error('exchange_rate') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label" for="spent_lyd_preview">{{ __('القيمة النهائية بالدينار') }}</label>
            <div class="input num preview-value" id="spent_lyd_preview">0.00 {{ __('د.ل') }}</div>
            <div class="help">{{ __('القيمة النهائية × سعر الصرف') }}</div>
        </div>

        <div class="field">
            <label class="label" for="period_from">{{ __('تاريخ البداية') }}</label>
            <input class="input num" id="period_from" name="period_from" type="date"
                   value="{{ old('period_from', $entry->period_from?->toDateString()) }}">
            @error('period_from') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label" for="period_to">{{ __('تاريخ النهاية') }}</label>
            <input class="input num" id="period_to" name="period_to" type="date"
                   value="{{ old('period_to', $entry->period_to?->toDateString()) }}">
            @error('period_to') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field full">
            <label class="label" for="note">{{ __('ملاحظات') }}</label>
            <textarea class="textarea" id="note" name="note" maxlength="2000">{{ old('note', $entry->note) }}</textarea>
            @error('note') <div class="error">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="form-actions">
        <a class="btn btn-ghost" href="{{ $editing ? route('brands.show', $entry->brand_id) : route('entries.index') }}">
            {{ __('إلغاء') }}
        </a>
        <button class="btn btn-primary" type="submit">
            <x-icon name="check" /> {{ $editing ? __('حفظ التعديلات') : __('إضافة الإعلان') }}
        </button>
    </div>
</form>

<script>
    (function () {
        var spent = document.getElementById('spent');
        var rate = document.getElementById('exchange_rate');
        var out = document.getElementById('spent_lyd_preview');
        var symbol = @json(__('د.ل'));

        function refresh() {
            var value = (parseFloat(spent.value) || 0) * (parseFloat(rate.value) || 0);
            out.textContent = value.toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }) + ' ' + symbol;
        }

        spent.addEventListener('input', refresh);
        rate.addEventListener('input', refresh);
        refresh();
    })();
</script>
