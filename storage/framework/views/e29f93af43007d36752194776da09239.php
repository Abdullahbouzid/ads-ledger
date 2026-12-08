<?php $__env->startSection('title', 'تعديل الصفحة'); ?>
<?php $__env->startSection('subtitle', $brand->name); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-head">
        <div>
            <div class="page-title">تعديل: <?php echo e($brand->name); ?></div>
            <div class="page-sub">تحديث بيانات الصفحة</div>
        </div>
        <div class="actions">
            <a class="btn btn-ghost" href="<?php echo e(route('brands.show', $brand)); ?>">رجوع</a>
        </div>
    </div>

    <div class="card" style="max-width:820px">
        <div class="card-body">
            <?php echo $__env->make('brands._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u248377748/domains/famous-olivedrab-cobra-62.hostingersite.com/public_html/resources/views/brands/edit.blade.php ENDPATH**/ ?>