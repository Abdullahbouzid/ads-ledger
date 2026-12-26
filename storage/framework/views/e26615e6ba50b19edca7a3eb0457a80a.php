<?php ($editing = $payment->exists); ?>
<?php ($rate = old('exchange_rate', $payment->exchange_rate ?? $defaultRate)); ?>

<form method="POST" action="<?php echo e($editing ? route('payments.update', $payment) : route('payments.store')); ?>" id="payment-form">
    <?php echo csrf_field(); ?>
    <?php if($editing): ?>
        <?php echo method_field('PUT'); ?>
    <?php endif; ?>

    <div class="form-grid">
        <div class="field">
            <label class="label" for="brand_id"><?php echo e(__('الصفحة')); ?></label>
            <select class="select" id="brand_id" name="brand_id">
                <option value=""><?php echo e(__('الحساب العام (كل الصفحات)')); ?></option>
                <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($brand->id); ?>" <?php if((int) old('brand_id', $payment->brand_id) === $brand->id): echo 'selected'; endif; ?>>
                        <?php echo e($brand->name); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <?php $__errorArgs = ['brand_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="field">
            <label class="label" for="treasury_id"><?php echo e(__('الخزينة (وسيلة الدفع)')); ?></label>
            <select class="select" id="treasury_id" name="treasury_id">
                <option value=""><?php echo e(__('غير محدد')); ?></option>
                <?php $__currentLoopData = $treasuries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $treasury): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($treasury->id); ?>" <?php if((int) old('treasury_id', $payment->treasury_id) === $treasury->id): echo 'selected'; endif; ?>>
                        <?php echo e($treasury->name); ?> — <?php echo e($treasury->type_label); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <?php $__errorArgs = ['treasury_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="field">
            <label class="label" for="label"><?php echo e(__('نوع الدفعة')); ?></label>
            <input class="input" id="label" name="label" list="payment-labels" maxlength="100" required
                   value="<?php echo e(old('label', $payment->label)); ?>" placeholder="<?php echo e(__('دفعة أولى')); ?>">
            <datalist id="payment-labels">
                <option value="<?php echo e(__('دفعة أولى')); ?>"></option>
                <option value="<?php echo e(__('دفعة ثانية')); ?>"></option>
                <option value="<?php echo e(__('دفعة ثالثة')); ?>"></option>
                <option value="<?php echo e(__('دفعة إضافية')); ?>"></option>
            </datalist>
            <?php $__errorArgs = ['label'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="field">
            <label class="label" for="amount"><?php echo e(__('المبلغ')); ?></label>
            <input class="input num" id="amount" name="amount" type="number" step="0.01" min="0.01" required
                   value="<?php echo e(old('amount', $payment->amount)); ?>">
            <?php $__errorArgs = ['amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="field">
            <label class="label" for="currency"><?php echo e(__('العملة')); ?></label>
            <select class="select" id="currency" name="currency" required>
                <option value="USD" <?php if(old('currency', $payment->currency) === 'USD'): echo 'selected'; endif; ?>><?php echo e(__('دولار أمريكي (USD)')); ?></option>
                <option value="LYD" <?php if(old('currency', $payment->currency) === 'LYD'): echo 'selected'; endif; ?>><?php echo e(__('دينار ليبي (LYD)')); ?></option>
            </select>
            <?php $__errorArgs = ['currency'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="field">
            <label class="label" for="exchange_rate"><?php echo e(__('سعر الصرف (د.ل لكل دولار)')); ?></label>
            <input class="input num" id="exchange_rate" name="exchange_rate" type="number" step="0.0001" min="0.0001"
                   value="<?php echo e($rate); ?>" required>
            <div class="help"><?php echo e(__('يُستخدم لتحويل الدفعة إلى الدينار الليبي')); ?></div>
            <?php $__errorArgs = ['exchange_rate'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="field">
            <label class="label" for="lyd_preview"><?php echo e(__('قيمة الدفعة بالدينار')); ?></label>
            <div class="input num preview-value" id="lyd_preview">0.00 <?php echo e(__('د.ل')); ?></div>
            <div class="help"><?php echo e(__('المبلغ × سعر الصرف عند الدفع بالدولار')); ?></div>
        </div>

        <div class="field">
            <label class="label" for="paid_at"><?php echo e(__('تاريخ الدفع')); ?></label>
            <input class="input num" id="paid_at" name="paid_at" type="date" required
                   value="<?php echo e(old('paid_at', $payment->paid_at?->toDateString())); ?>">
            <?php $__errorArgs = ['paid_at'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="field full">
            <label class="label" for="note"><?php echo e(__('ملاحظات')); ?></label>
            <textarea class="textarea" id="note" name="note" maxlength="2000"><?php echo e(old('note', $payment->note)); ?></textarea>
            <?php $__errorArgs = ['note'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
    </div>

    <div class="form-actions">
        <a class="btn btn-ghost" href="<?php echo e(route('payments.index')); ?>"><?php echo e(__('إلغاء')); ?></a>
        <button class="btn btn-primary" type="submit">
            <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'check']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'check']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> <?php echo e($editing ? __('حفظ التعديلات') : __('تسجيل الدفعة')); ?>

        </button>
    </div>
</form>

<script>
    (function () {
        var amount = document.getElementById('amount');
        var rate = document.getElementById('exchange_rate');
        var currency = document.getElementById('currency');
        var out = document.getElementById('lyd_preview');
        var symbol = <?php echo json_encode(__('د.ل'), 15, 512) ?>;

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
<?php /**PATH /home/u248377748/domains/famous-olivedrab-cobra-62.hostingersite.com/public_html/resources/views/payments/_form.blade.php ENDPATH**/ ?>