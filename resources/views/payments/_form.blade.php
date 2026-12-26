@php($editing = $payment->exists)
@php($cardTreasuries = $cardTreasuries ?? $treasuries)
@php($cashTreasuries = $cashTreasuries ?? $treasuries)
@php($currentBrand = $brands->firstWhere('id', (int) old('brand_id', $payment->brand_id)))
@php($currentSummary = $currentBrand ? ($summaries[$currentBrand->id] ?? null) : null)

<form method="POST" action="{{ $editing ? route('payments.update', $payment) : route('payments.store') }}" id="payment-form">
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <div class="form-grid">
        <div class="field full">
            <label class="label" for="brand_id">{{ __('الصفحة') }}</label>
            <select class="select" id="brand_id" name="brand_id" required>
                <option value="">{{ __('اختر الصفحة لعرض المتبقي عليها') }}</option>
                @foreach ($brands as $brand)
                    @php($summary = $summaries[$brand->id] ?? null)
                    <option value="{{ $brand->id }}"
                            data-spent="{{ $summary?->spent ?? 0 }}"
                            data-paid="{{ $summary?->paidUsd ?? 0 }}"
                            data-remaining="{{ $summary?->remainingUsd() ?? 0 }}"
                            @selected((int) old('brand_id', $payment->brand_id) === $brand->id)>
                        {{ $brand->name }} — {{ __('متبقي') }} {{ usd($summary?->remainingUsd() ?? 0) }}
                    </option>
                @endforeach
            </select>
            @error('brand_id') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field full">
            <div class="pv-panel" id="payment-preview"
                 data-usd="USD" data-lyd="{{ __('د.ل') }}">
                <div class="pv-item">
                    <span>{{ __('المصروف على الصفحة') }}</span>
                    <strong id="pv-spent">{{ usd($currentSummary?->spent ?? 0) }}</strong>
                </div>
                <div class="pv-item">
                    <span>{{ __('المدفوع سابقاً') }}</span>
                    <strong id="pv-paid">{{ usd($currentSummary?->paidUsd ?? 0) }}</strong>
                </div>
                <div class="pv-item">
                    <span>{{ __('المتبقي على الصفحة') }}</span>
                    <strong id="pv-remaining" class="pv-strong">
                        {{ usd($currentSummary?->remainingUsd() ?? 0) }}
                    </strong>
                </div>
                <div class="pv-item">
                    <span>{{ __('المتبقي بعد الدفعة') }}</span>
                    <strong id="pv-after">{{ usd($currentSummary?->remainingUsd() ?? 0) }}</strong>
                </div>
                <div class="pv-item">
                    <span>{{ __('يُخصم من بطاقة الدفع') }}</span>
                    <strong id="pv-usd" class="neg">{{ usd($payment->amount ?? 0) }}</strong>
                </div>
                <div class="pv-item">
                    <span>{{ __('يُشحن إلى خزينة الدينار') }}</span>
                    <strong id="pv-lyd" class="pos">{{ lyd(0) }}</strong>
                </div>
            </div>
            <div class="pv-note" id="pv-note">
                {{ __('عند الحفظ: يُخصم مبلغ الدفعة بالدولار من بطاقة الدفع، ويُضاف ما يعادله بالدينار إلى خزينة الكاش.') }}
            </div>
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
            <label class="label" for="amount">{{ __('المبلغ المدفوع (دولار)') }}</label>
            <input class="input num" id="amount" name="amount" type="number" step="0.01" min="0.01" required
                   value="{{ old('amount', $payment->amount) }}">
            @error('amount') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label" for="exchange_rate">{{ __('سعر الصرف') }}</label>
            <input class="input num" id="exchange_rate" name="exchange_rate" type="number" step="0.0001" min="0.0001"
                   value="{{ old('exchange_rate', $payment->exchange_rate ?: $defaultRate) }}">
            <div class="muted small">{{ __('يُستخدم لتحويل الدولار إلى دينار') }}</div>
            @error('exchange_rate') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label" for="lyd_value">{{ __('القيمة بالدينار') }}</label>
            <input class="input num" id="lyd_value" value="{{ lyd($payment->lydAmount() ?: 0) }}" readonly tabindex="-1"
                   style="background: var(--surface-2); font-weight: 800;">
            <div class="muted small">{{ __('تُحسب تلقائياً: المبلغ × سعر الصرف') }}</div>
        </div>

        <div class="field">
            <label class="label" for="treasury_id">{{ __('بطاقة الدفع (خزينة الدولار)') }}</label>
            <select class="select" id="treasury_id" name="treasury_id">
                <option value="">{{ __('تلقائي — أول خزينة دولار') }}</option>
                @foreach ($cardTreasuries as $treasury)
                    <option value="{{ $treasury->id }}" @selected((int) old('treasury_id', $payment->treasury_id) === $treasury->id)>
                        {{ $treasury->name }} — {{ $treasury->currency_short }}
                    </option>
                @endforeach
            </select>
            <div class="muted small">{{ __('يُخصم منها مبلغ الدفعة بالدولار') }}</div>
            @error('treasury_id') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label class="label" for="settlement_treasury_id">{{ __('خزينة الدينار (الكاش)') }}</label>
            <select class="select" id="settlement_treasury_id" name="settlement_treasury_id">
                <option value="">{{ __('تلقائي — أول خزينة دينار') }}</option>
                @foreach ($cashTreasuries as $treasury)
                    <option value="{{ $treasury->id }}" @selected((int) old('settlement_treasury_id', $payment->settlement_treasury_id) === $treasury->id)>
                        {{ $treasury->name }} — {{ $treasury->currency_short }}
                    </option>
                @endforeach
            </select>
            <div class="muted small">{{ __('تُشحن بقيمة الدفعة بالدينار') }}</div>
            @error('settlement_treasury_id') <div class="error">{{ $message }}</div> @enderror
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

@push('scripts')
    <script>
        (function () {
            var form = document.getElementById('payment-form');
            if (!form) return;

            var brand = form.querySelector('#brand_id');
            var amount = form.querySelector('#amount');
            var rate = form.querySelector('#exchange_rate');
            var lydField = form.querySelector('#lyd_value');
            var card = form.querySelector('#treasury_id');
            var cash = form.querySelector('#settlement_treasury_id');
            var panel = form.querySelector('#payment-preview');
            var note = form.querySelector('#pv-note');

            var usdLabel = panel.dataset.usd || 'USD';
            var lydLabel = panel.dataset.lyd || 'LYD';

            function money(value) {
                return Number(value || 0).toLocaleString('en-US', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            }

            function usdText(value) { return money(value) + '$'; }
            function lydText(value) { return money(value) + ' ' + lydLabel; }

            function optionLabel(select) {
                var option = select.options[select.selectedIndex];
                if (!option) return '';
                return option.text.trim();
            }

            function update() {
                var option = brand.options[brand.selectedIndex];
                var spent = parseFloat((option && option.dataset.spent) || 0);
                var paid = parseFloat((option && option.dataset.paid) || 0);
                var remaining = parseFloat((option && option.dataset.remaining) || 0);
                var value = parseFloat(amount.value || 0);
                var exchange = parseFloat(rate.value || 0);
                var lyd = value * exchange;
                var after = remaining - value;

                panel.querySelector('#pv-spent').textContent = usdText(spent);
                panel.querySelector('#pv-paid').textContent = usdText(paid);
                panel.querySelector('#pv-remaining').textContent = usdText(remaining);

                var afterEl = panel.querySelector('#pv-after');
                afterEl.textContent = usdText(after);
                afterEl.className = after > 0.004 ? 'neg' : 'pos';

                panel.querySelector('#pv-usd').textContent = usdText(value);
                panel.querySelector('#pv-lyd').textContent = lydText(lyd);

                lydField.value = lyd > 0 ? lyd.toFixed(2) : '';

                if (brand.value) {
                    note.textContent = @json(__('سيتم خصم :usd من :card وشحن :lyd إلى :cash.'))
                        .replace(':usd', usdText(value))
                        .replace(':lyd', lydText(lyd))
                        .replace(':card', optionLabel(card) || @json(__('بطاقة الدفع')))
                        .replace(':cash', optionLabel(cash) || @json(__('خزينة الدينار')));
                }
            }

            [brand, amount, rate, card, cash].forEach(function (el) {
                el.addEventListener('input', update);
                el.addEventListener('change', update);
            });

            update();
        })();
    </script>
@endpush
