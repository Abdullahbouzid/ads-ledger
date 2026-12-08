<?php $__env->startSection('title', 'تعديل الدفعة'); ?>
<?php $__env->startSection('subtitle', $payment->label); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-head">
        <div>
            <div class="page-title">تعديل الدفعة</div>
            <div class="page-sub">
                <?php echo e($payment->brand?->name ?? 'الحساب العام'); ?> · <?php echo e($payment->paid_at?->format('d/m/Y')); ?>

            </div>
        </div>
        <div class="actions">
            <a class="btn btn-ghost" href="<?php echo e(route('payments.index')); ?>">رجوع</a>
        </div>
    </div>

    <div class="card" style="max-width:900px">
        <div class="card-body">
            <?php echo $__env->make('payments._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u248377748/domains/famous-olivedrab-cobra-62.hostingersite.com/public_html/resources/views/payments/edit.blade.php ENDPATH**/ ?>