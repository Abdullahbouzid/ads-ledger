@php($editing = $entry->exists)

<form method="POST" action="{{ $editing ? route('entries.update', $entry) : route('entries.store') }}">
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <div class="form-grid">
        <div class="field">
            <label class="label" for="brand_id">الصفحة</label>
            <select class="select" id="brand_id" name="brand_id" required>
                <option value="">اختر الصفحة</option>
                @foreach ($brands as $brand)
                    <option value="{{ $brand->id }}" @selected((int) old('brand_id', $entry->brand_id) === $brand->id)>
                        {{ $brand->name }}
                    </option>
                @endforeach
            </select>
            @error('brand_id') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label" for="title">وصف الإعلان</label>
            <input class="input" id="title" name="title" maxlength="191"
                   value="{{ old('title', $entry->title) }}" placeholder="اعلان ممول للصفحة">
            @error('title') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field full">
            <label class="label" for="url">رابط الإعلان</label>
            <input class="input ltr" id="url" name="url" maxlength="500"
                   value="{{ old('url', $entry->url) }}" placeholder="facebook.com/reel/123456">
            <div class="help">يمكنك لصق الرابط بدون https:// وسيتم إضافتها تلقائياً.</div>
            @error('url') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label" for="budget">القيمة (المبلغ المخصص)</label>
            <input class="input num" id="budget" name="budget" type="number" step="0.01" min="0"
                   value="{{ old('budget', $entry->budget) }}" required>
            @error('budget') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label" for="spent">القيمة النهائية (المصروف الفعلي)</label>
            <input class="input num" id="spent" name="spent" type="number" step="0.01" min="0"
                   value="{{ old('spent', $entry->spent) }}" required>
            @error('spent') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label" for="period_from">تاريخ البداية</label>
            <input class="input num" id="period_from" name="period_from" type="date"
                   value="{{ old('period_from', $entry->period_from?->toDateString()) }}">
            @error('period_from') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label" for="period_to">تاريخ النهاية</label>
            <input class="input num" id="period_to" name="period_to" type="date"
                   value="{{ old('period_to', $entry->period_to?->toDateString()) }}">
            @error('period_to') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field full">
            <label class="label" for="note">ملاحظات</label>
            <textarea class="textarea" id="note" name="note" maxlength="2000">{{ old('note', $entry->note) }}</textarea>
            @error('note') <div class="error">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="form-actions">
        <a class="btn btn-ghost" href="{{ $editing ? route('brands.show', $entry->brand_id) : route('entries.index') }}">إلغاء</a>
        <button class="btn btn-primary" type="submit">
            <x-icon name="check" /> {{ $editing ? 'حفظ التعديلات' : 'إضافة الإعلان' }}
        </button>
    </div>
</form>
