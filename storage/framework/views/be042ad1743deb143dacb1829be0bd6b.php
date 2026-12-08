<?php $__env->startSection('title', 'التقارير'); ?>
<?php $__env->startSection('subtitle', 'تقرير شهري لمصاريف كل صفحة'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-head">
        <div>
            <div class="page-title">التقرير الشهري <?php echo e($year); ?></div>
            <div class="page-sub">إجمالي المصروف لكل صفحة في كل شهر</div>
        </div>
        <div class="actions">
            <form method="GET" action="<?php echo e(route('reports.index')); ?>" class="filter-bar">
                <div class="field">
                    <label class="label" for="year">السنة</label>
                    <select class="select" id="year" name="year" onchange="this.form.submit()">
                        <?php $__currentLoopData = range(now()->year + 1, now()->year - 3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($option); ?>" <?php if($option === $year): echo 'selected'; endif; ?>><?php echo e($option); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
            </form>
            <button class="btn btn-ghost" onclick="window.print()"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'print']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'print']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> طباعة</button>
        </div>
    </div>

    <div class="stats">
        <div class="stat">
            <div class="stat-label">مصروف <?php echo e($year); ?></div>
            <div class="stat-value"><?php echo e(usd($grandTotal)); ?></div>
        </div>
        <div class="stat tone-green">
            <div class="stat-label">المدفوع في <?php echo e($year); ?></div>
            <div class="stat-value"><?php echo e(usd($totals->paid())); ?></div>
        </div>
        <div class="stat <?php echo e($totals->isSettled() ? 'tone-green' : 'tone-red'); ?>">
            <div class="stat-label">المتبقي</div>
            <div class="stat-value"><?php echo e(usd($totals->remainingUsd())); ?></div>
            <div class="stat-hint"><?php echo e(iqd($totals->remainingIqd())); ?></div>
        </div>
        <div class="stat tone-amber">
            <div class="stat-label">متوسط الشهر</div>
            <div class="stat-value"><?php echo e(usd($grandTotal / 12)); ?></div>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <div>
                <div class="card-title">المصروف حسب الصفحة والشهر</div>
                <div class="card-sub">القيم بالدولار حسب تاريخ بداية الإعلان</div>
            </div>
        </div>
        <div class="card-body tight">
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>الصفحة</th>
                            <?php $__currentLoopData = $months; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $month): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <th class="center"><?php echo e($month); ?></th>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <th>الإجمالي</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td>
                                    <span class="badge"
                                          style="background: <?php echo e($row['brand']->color); ?>1a; color: <?php echo e($row['brand']->color); ?>">
                                        <?php echo e($row['brand']->name); ?>

                                    </span>
                                </td>
                                <?php $__currentLoopData = $row['months']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $month => $total): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <td class="center num <?php echo e($total > 0 ? '' : 'muted'); ?>">
                                        <?php echo e($total > 0 ? num($total, 2) : '—'); ?>

                                    </td>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <td class="money"><?php echo e(usd($row['total'])); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td>الإجمالي</td>
                            <?php $__currentLoopData = $monthTotals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $total): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <td class="center num"><?php echo e($total > 0 ? num($total, 2) : '—'); ?></td>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <td class="money"><?php echo e(usd($grandTotal)); ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        <div class="card-foot small muted">
            الأرقام تمثل «القيمة النهائية» (المصروف الفعلي) لكل إعلان، مجمّعة حسب شهر بداية الحملة.
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u248377748/domains/famous-olivedrab-cobra-62.hostingersite.com/public_html/resources/views/reports/index.blade.php ENDPATH**/ ?>