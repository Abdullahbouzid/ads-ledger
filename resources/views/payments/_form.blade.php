@php($editing = $payment->exists)

<form method="POST" action="{{ $editing ? route('payments.update', $payment) : route('payments.store') }}">
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <div class="form-grid">
        <div class="field">
            <label class="label" for="brand_id">الصفحة</label>
            <select class="select" id="brand_id" name="brand_id">
                <option value="">الحساب العام (كل الصفحات)</option>
                @foreach ($brands as $brand)
                    <option value="{{ $brand->id }}" @selected((int) old('brand_id', $payment->brand_id) === $brand->id)>
                        {{ $brand->name }}
                    </option>
                @endforeach
            </select>
            @error('brand_id') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label" for="label">نوع الدفعة</label>
            <input class="input" id="label" name="label" list="payment-labels" maxlength="100" required
                   value="{{ old('label', $payment->label) }}" placeholder="دفعة أولى">
            <datalist id="payment-labels">
                <option value="دفعة أولى"></option>
                <option value="دفعة ثانية"></option>
                <option value="دفعة ثالثة"></option>
                <option value="دفعة إضافية"></option>
            </datalist>
            @error('label') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label" for="amount">المبلغ</label>
            <input class="input num" id="amount" name="amount" type="number" step="0.01" min="0.01" required
                   value="{{ old('amount', $payment->amount) }}">
            @error('amount') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label" for="currency">العملة</label>
            <select class="select" id="currency" name="currency" required>
                <option value="USD" @selected(old('currency', $payment->currency) === 'USD')>دولار أمريكي (USD)</option>
                <option value="IQD" @selected(old('currency', $payment->currency) === 'IQD')>دينار عراقي (IQD)</option>
            </select>
            @error('currency') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label" for="paid_at">تاريخ الدفع</label>
            <input class="input num" id="paid_at" name="paid_at" type="date" required
                   value="{{ old('paid_at', $payment->paid_at?->toDateString()) }}">
            @error('paid_at') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field full">
            <label class="label" for="note">ملاحظات</label>
            <textarea class="textarea" id="note" name="note" maxlength="2000">{{ old('note', $payment->note) }}</textarea>
            @error('note') <div class="error">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="form-actions">
        <a class="btn btn-ghost" href="{{ route('payments.index') }}">إلغاء</a>
        <button class="btn btn-primary" type="submit">
            <x-icon name="check" /> {{ $editing ? 'حفظ التعديلات' : 'تسجيل الدفعة' }}
        </button>
    </div>
</form>
