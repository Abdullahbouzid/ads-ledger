@php($editing = $payment->exists)
@php($rate = old('exchange_rate', $payment->exchange_rate ?? $defaultRate))

<form method="POST" action="{{ $editing ? route('payments.update', $payment) : route('payments.store') }}" id="payment-form">
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <div class="form-grid">
        <div class="field">
            <label class="label" for="brand_id">{{ __('الصفحة') }}</label>
            <select class="select" id="brand_id" name="brand_id">
                <option value="">{{ __('الحساب العام (كل الصفحات)') }}</option>
                @foreach ($brands as $brand)
                    <option value="{{ $brand->id }}" @selected((int) old('brand_id', $payment->brand_id) === $brand->id)>
                        {{ $brand->name }}
                    </option>
                @endforeach
            </select>
            @error('brand_id') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label" for="treasury_id">{{ __('الخزينة (وسيلة الدفع)') }}</label>
            <select class="select" id="treasury_id" name="treasury_id">
                <option value="">{{ __('غير محدد') }}</option>
                @foreach ($treasuries as $treasury)
                    <option value="{{ $treasury->id }}" @selected((int) old('treasury_id', $payment->treasury_id) === $treasury->id)>
                        {{ $treasury->name }} — {{ $treasury->type_label }}
                    </option>
                @endforeach
            </select>
            @error('treasury_id') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label" for="label">{{ __('نوع الدفعة') }}</label>
            <input class="input" id="label" name="label" list="payment-labels" maxlength="100" required
                   value="{{ old('label', $payment->label) }}" placeholder="{{ __('دفعة أولى') }}">
            <datalist id="payment-labels">
                <option value="{{ __('دفعة أولى') }}"></option>
                <option value="{{ __('دفعة ثانية') }}"></option>
                <option value="{{ __('دفعة ثالثة') }}"></option>
                <option value="{{ __('دفعة إضافية') }}"></option>
            </datalist>
            @error('label') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label" for="amount">{{ __('المبلغ') }}</label>
            <input class="input num" id="amount" name="amount" type="number" step="0.01" min="0.01" required
                   value="{{ old('amount', $payment->amount) }}">
            @error('amount') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label" for="currency">{{ __('العملة') }}</label>
            <select class="select" id="currency" name="currency" required>
                <option value="USD" @selected(old('currency', $payment->currency) === 'USD')>{{ __('دولار أمريكي (USD)') }}</option>
                <option value="LYD" @selected(old('currency', $payment->currency) === 'LYD')>{{ __('دينار ليبي (LYD)') }}</option>
            </select>
            @error('currency') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label" for="exchange_rate">{{ __('سعر الصرف (د.ل لكل دولار)') }}</label>
            <input class="input num" id="exchange_rate" name="exchange_rate" type="number" step="0.0001" min="0.0001"
                   value="{{ $rate }}" required>
            <div class="help">{{ __('يُستخدم لتحويل الدفعة إلى الدينار الليبي') }}</div>
            @error('exchange_rate') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label" for="lyd_preview">{{ __('قيمة الدفعة بالدينار') }}</label>
            <div class="input num preview-value" id="lyd_preview">0.00 {{ __('د.ل') }}</div>
            <div class="help">{{ __('المبلغ × سعر الصرف عند الدفع بالدولار') }}</div>
        </div>

        <div class="field">
            <label class="label" for="paid_at">{{ __('تاريخ الدفع') }}</label>
            <input class="input num" id="paid_at" name="paid_at" type="date" required
                   value="{{ old('paid_at', $payment->paid_at?->toDateString()) }}">
            @error('paid_at') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field full">
            <label class="label" for="note">{{ __('ملاحظات') }}</label>
            <textarea class="textarea" id="note" name="note" maxlength="2000">{{ old('note', $payment->note) }}</textarea>
            @error('note') <div class="error">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="form-actions">
        <a class="btn btn-ghost" href="{{ route('payments.index') }}">{{ __('إلغاء') }}</a>
        <button class="btn btn-primary" type="submit">
            <x-icon name="check" /> {{ $editing ? __('حفظ التعديلات') : __('تسجيل الدفعة') }}
        </button>
    </div>
</form>

<script>
    (function () {
        var amount = document.getElementById('amount');
        var rate = document.getElementById('exchange_rate');
        var currency = document.getElementById('currency');
        var out = document.getElementById('lyd_preview');
        var symbol = @json(__('د.ل'));

        function refresh() {
            var value = parseFloat(amount.value) || 0;
            var valueLyd = currency.value === 'LYD' ? value : value * (parseFloat(rate.value) || 0);
            out.textContent = valueLyd.toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }) + ' ' + symbol;
        }

        amount.addEventListener('input', refresh);
        rate.addEventListener('input', refresh);
        currency.addEventListener('change', refresh);
        refresh();
    })();
</script>
