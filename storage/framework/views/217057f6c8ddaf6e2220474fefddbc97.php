<?php $__env->startSection('title', __('تعديل الدفعة')); ?>
<?php $__env->startSection('subtitle', $payment->label); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-head">
        <div>
            <div class="page-title"><?php echo e(__('تعديل الدفعة')); ?></div>
            <div class="page-sub"><?php echo e($payment->brand?->name ?? __('الحساب العام')); ?></div>
        </div>
        <div class="actions">
            <a class="btn btn-ghost" href="<?php echo e(route('payments.index')); ?>"><?php echo e(__('رجوع')); ?></a>
        </div>
    </div>

    <div class="card" style="max-width:980px">
        <div class="card-body">
            <?php echo $__env->make('payments._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u248377748/domains/famous-olivedrab-cobra-62.hostingersite.com/public_html/resources/views/payments/edit.blade.php ENDPATH**/ ?>