<?php if($paginator->hasPages()): ?>
    <nav class="pagination">
        <?php if($paginator->onFirstPage()): ?>
            <span class="disabled"><span class="page-link">السابق</span></span>
        <?php else: ?>
            <a class="page-link" href="<?php echo e($paginator->previousPageUrl()); ?>" rel="prev">السابق</a>
        <?php endif; ?>

        <?php $__currentLoopData = $elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if(is_string($element)): ?>
                <span class="disabled"><span class="page-link"><?php echo e($element); ?></span></span>
            <?php endif; ?>

            <?php if(is_array($element)): ?>
                <?php $__currentLoopData = $element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($page == $paginator->currentPage()): ?>
                        <span class="active"><span class="page-link"><?php echo e($page); ?></span></span>
                    <?php else: ?>
                        <a class="page-link" href="<?php echo e($url); ?>"><?php echo e($page); ?></a>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <?php if($paginator->hasMorePages()): ?>
            <a class="page-link" href="<?php echo e($paginator->nextPageUrl()); ?>" rel="next">التالي</a>
        <?php else: ?>
            <span class="disabled"><span class="page-link">التالي</span></span>
        <?php endif; ?>

        <span class="info">
            عرض <?php echo e($paginator->firstItem()); ?>–<?php echo e($paginator->lastItem()); ?> من <?php echo e($paginator->total()); ?>

        </span>
    </nav>
<?php endif; ?>
<?php /**PATH /home/u248377748/domains/famous-olivedrab-cobra-62.hostingersite.com/public_html/resources/views/pagination/app.blade.php ENDPATH**/ ?>