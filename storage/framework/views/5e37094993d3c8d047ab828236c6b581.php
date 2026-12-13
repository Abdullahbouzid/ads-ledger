<?php $__env->startSection('title', $brand->name); ?>
<?php $__env->startSection('subtitle', __('تفاصيل الصفحة والإعلانات والدفعات')); ?>

<?php $__env->startSection('content'); ?>
    <div class="hero" style="background: linear-gradient(135deg, <?php echo e($brand->color); ?>, <?php echo e($brand->color); ?>cc)">
        <div class="hero-actions">
            <a class="btn btn-sm" href="<?php echo e(route('brands.edit', $brand)); ?>"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'edit']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'edit']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> <?php echo e(__('تعديل')); ?></a>
            <a class="btn btn-sm" href="<?php echo e(route('export.entries', ['brand' => $brand->id, 'from' => $from, 'to' => $to])); ?>">
                <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'download']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'download']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> <?php echo e(__('تصدير')); ?>

            </a>
        </div>

        <div class="eyebrow"><?php echo e(__('صفحة إعلانية')); ?></div>
        <h1><?php echo e($brand->name); ?></h1>

        <div class="hero-stats">
            <div><?php echo e(__('الميزانية')); ?><strong><?php echo e(usd($totals->budget)); ?></strong></div>
            <div><?php echo e(__('المصروف')); ?><strong><?php echo e(usd($totals->spent)); ?></strong></div>
            <div><?php echo e(__('المدفوع')); ?><strong><?php echo e(usd($totals->paid())); ?></strong></div>
            <div><?php echo e(__('المتبقي بالدولار')); ?><strong><?php echo e(usd($totals->remainingUsd())); ?></strong></div>
            <div><?php echo e(__('المتبقي بالدينار')); ?><strong><?php echo e(lyd($totals->remainingLyd())); ?></strong></div>
        </div>
    </div>

    <div class="card mt-2">
        <div class="card-head">
            <div>
                <div class="card-title"><?php echo e(__('الإعلانات')); ?></div>
                <div class="card-sub">
                    <?php echo e(__(':count إعلان', ['count' => num($entries->total())])); ?> ·
                    <?php echo e($from || $to ? __('فترة مخصصة') : __('كل الفترات')); ?>

                </div>
            </div>
            <div class="actions">
                <form method="GET" action="<?php echo e(route('brands.show', $brand)); ?>" class="filter-bar">
                    <div class="field">
                        <label class="label" for="from"><?php echo e(__('من')); ?></label>
                        <input class="input num" type="date" id="from" name="from" value="<?php echo e($from); ?>">
                    </div>
                    <div class="field">
                        <label class="label" for="to"><?php echo e(__('إلى')); ?></label>
                        <input class="input num" type="date" id="to" name="to" value="<?php echo e($to); ?>">
                    </div>
                    <button class="btn btn-ghost" type="submit"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'filter']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'filter']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></button>
                    <?php if($from || $to): ?>
                        <a class="btn btn-ghost" href="<?php echo e(route('brands.show', $brand)); ?>"><?php echo e(__('إلغاء')); ?></a>
                    <?php endif; ?>
                </form>
                <a class="btn btn-primary btn-sm" href="<?php echo e(route('entries.create', ['brand' => $brand->id])); ?>">
                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'plus']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'plus']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> <?php echo e(__('إعلان')); ?>

                </a>
            </div>
        </div>

        <div class="card-body tight">
            <?php if($entries->isEmpty()): ?>
                <div class="empty">
                    <strong><?php echo e(__('لا توجد إعلانات')); ?></strong>
                    <?php echo e(__('أضف أول إعلان لهذه الصفحة مع المبلغ والفترة.')); ?>

                </div>
            <?php else: ?>
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th><?php echo e(__('الفترة')); ?></th>
                                <th><?php echo e(__('الإعلان')); ?></th>
                                <th><?php echo e(__('القيمة')); ?></th>
                                <th><?php echo e(__('القيمة النهائية')); ?></th>
                                <th class="col-rate"><?php echo e(__('سعر الصرف')); ?></th>
                                <th><?php echo e(__('القيمة بالدينار')); ?></th>
                                <th><?php echo e(__('الفرق')); ?></th>
                                <th><?php echo e(__('الحالة')); ?></th>
                                <th><?php echo e(__('ملاحظات')); ?></th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $entries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $entry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php ($diff = (float) $entry->budget - (float) $entry->spent); ?>
                                <tr>
                                    <td class="row-num"><?php echo e($entries->firstItem() + $loop->index); ?></td>
                                    <td class="nowrap muted"><?php echo e($entry->period_label); ?></td>
                                    <td>
                                        <?php if($entry->url): ?>
                                            <a href="<?php echo e($entry->url); ?>" target="_blank" rel="noopener"
                                               title="<?php echo e($entry->url); ?>">
                                                <?php echo e($entry->label); ?> <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'external','style' => 'width:12px;height:12px']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'external','style' => 'width:12px;height:12px']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
                                            </a>
                                        <?php else: ?>
                                            <?php echo e($entry->label); ?>

                                        <?php endif; ?>
                                    </td>
                                    <td class="money"><?php echo e(usd($entry->budget)); ?></td>
                                    <td class="money"><?php echo e(usd($entry->spent)); ?></td>
                                    <td class="num muted col-rate"><?php echo e(rate_label($entry->rate())); ?></td>
                                    <td class="money"><?php echo e(lyd($entry->spentLyd())); ?></td>
                                    <td class="nowrap">
                                        <?php if(abs($diff) < 0.005): ?>
                                            <span class="badge badge-gray"><?php echo e(__('مطابق')); ?></span>
                                        <?php else: ?>
                                            <span class="badge <?php echo e($diff > 0 ? 'badge-amber' : 'badge-red'); ?>">
                                                <?php echo e(signed_usd($diff)); ?>

                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td><span class="badge <?php echo e($entry->status_tone); ?>"><?php echo e($entry->status_label); ?></span></td>
                                    <td class="muted small"><?php echo e($entry->note); ?></td>
                                    <td class="actions">
                                        <a class="btn btn-icon" href="<?php echo e(route('entries.edit', $entry)); ?>">
                                            <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'edit']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'edit']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
                                        </a>
                                        <form method="POST" action="<?php echo e(route('entries.destroy', $entry)); ?>"
                                              onsubmit="return confirm('<?php echo e(__('حذف هذا الإعلان؟')); ?>')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button class="btn btn-icon danger" type="submit"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'trash']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'trash']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3"><?php echo e(__('إجمالي المعروض')); ?></td>
                                <td class="money"><?php echo e(usd($entries->getCollection()->sum('budget'))); ?></td>
                                <td class="money"><?php echo e(usd($entries->getCollection()->sum('spent'))); ?></td>
                                <td class="col-rate"></td>
                                <td class="money"><?php echo e(lyd($entries->getCollection()->sum(fn ($e) => $e->spentLyd()))); ?></td>
                                <td colspan="4"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <?php if($entries->hasPages()): ?>
            <div class="card-foot"><?php echo e($entries->links()); ?></div>
        <?php endif; ?>
    </div>

    <div class="split mt-2">
        <div class="card">
            <div class="card-head">
                <div>
                    <div class="card-title"><?php echo e(__('دفعات الصفحة')); ?></div>
                    <div class="card-sub"><?php echo e(__('الدفعات المسجلة على هذه الصفحة')); ?></div>
                </div>
                <div class="actions">
                    <a class="btn btn-primary btn-sm" href="<?php echo e(route('payments.create', ['brand' => $brand->id])); ?>">
                        <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'plus']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'plus']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> <?php echo e(__('دفعة')); ?>

                    </a>
                </div>
            </div>
            <div class="card-body tight">
                <?php if($payments->isEmpty()): ?>
                    <div class="empty"><strong><?php echo e(__('لا دفعات')); ?></strong> <?php echo e(__('سجّل دفعة أولى للصفحة لتظهر هنا.')); ?></div>
                <?php else: ?>
                    <div class="table-wrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th><?php echo e(__('الدفعة')); ?></th>
                                    <th><?php echo e(__('الخزينة')); ?></th>
                                    <th><?php echo e(__('المبلغ')); ?></th>
                                    <th><?php echo e(__('بالدينار')); ?></th>
                                    <th><?php echo e(__('التاريخ')); ?></th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><span class="badge badge-blue"><?php echo e($payment->label); ?></span></td>
                                        <td class="muted small"><?php echo e($payment->treasury?->name ?? '—'); ?></td>
                                        <td class="money">
                                            <?php echo e($payment->currency === 'LYD' ? lyd($payment->amount) : usd($payment->amount)); ?>

                                        </td>
                                        <td class="money"><?php echo e(lyd($payment->lydAmount())); ?></td>
                                        <td class="muted nowrap"><?php echo e($payment->paid_at?->format('d/m/Y')); ?></td>
                                        <td class="actions">
                                            <a class="btn btn-icon" href="<?php echo e(route('payments.edit', $payment)); ?>">
                                                <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'edit']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'edit']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
                                            </a>
                                            <form method="POST" action="<?php echo e(route('payments.destroy', $payment)); ?>"
                                                  onsubmit="return confirm('<?php echo e(__('حذف هذه الدفعة؟')); ?>')">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button class="btn btn-icon danger" type="submit"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'trash']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'trash']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card">
            <div class="card-head">
                <div class="card-title"><?php echo e(__('ملخص الحساب')); ?></div>
            </div>
            <div class="card-body">
                <div class="summary-grid">
                    <div class="sum-block sum-blue">
                        <div class="k"><?php echo e(__('إجمالي المصروف')); ?></div>
                        <div class="v"><?php echo e(usd($totals->spent)); ?></div>
                    </div>
                    <div class="sum-block sum-green">
                        <div class="k"><?php echo e(__('إجمالي المدفوع')); ?></div>
                        <div class="v"><?php echo e(usd($totals->paid())); ?></div>
                    </div>
                    <div class="sum-block sum-yellow">
                        <div class="k"><?php echo e(__('المتبقي بالدولار')); ?></div>
                        <div class="v"><?php echo e(usd($totals->remainingUsd())); ?></div>
                    </div>
                    <div class="sum-block sum-dark">
                        <div class="k"><?php echo e(__('المتبقي بالدينار')); ?></div>
                        <div class="v"><?php echo e(lyd($totals->remainingLyd())); ?></div>
                    </div>
                </div>

                <div class="divider"></div>
                <div class="small muted">
                    <?php echo e(__('المصروف بالدينار يُحسب بسعر الصرف المثبّت لكل إعلان، ويمكن تعديل السعر الافتراضي من')); ?>

                    <a href="<?php echo e(route('settings.edit')); ?>"><?php echo e(__('الإعدادات')); ?></a>.
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u248377748/domains/famous-olivedrab-cobra-62.hostingersite.com/public_html/resources/views/brands/show.blade.php ENDPATH**/ ?>