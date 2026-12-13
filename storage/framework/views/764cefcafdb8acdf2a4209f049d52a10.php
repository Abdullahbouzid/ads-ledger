<?php $__env->startSection('title', __('الدفعات')); ?>
<?php $__env->startSection('subtitle', __('الدفعات المستلمة من العملاء')); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-head">
        <div>
            <div class="page-title"><?php echo e(__('الدفعات')); ?></div>
            <div class="page-sub"><?php echo e(__(':count دفعة مسجلة', ['count' => num($payments->total())])); ?></div>
        </div>
        <div class="actions">
            <a class="btn btn-ghost" href="<?php echo e(route('export.payments')); ?>"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> <?php echo e(__('تصدير CSV')); ?></a>
            <a class="btn btn-primary" href="<?php echo e(route('payments.create')); ?>"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> <?php echo e(__('دفعة جديدة')); ?></a>
        </div>
    </div>

    <div class="stats">
        <div class="stat tone-green">
            <div class="stat-icon"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'wallet']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'wallet']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></div>
            <div class="stat-label"><?php echo e(__('إجمالي المدفوعات')); ?></div>
            <div class="stat-value"><?php echo e(usd($totals->paid())); ?></div>
            <div class="stat-hint"><?php echo e(lyd($totals->paidInLyd())); ?></div>
        </div>
        <div class="stat">
            <div class="stat-label"><?php echo e(__('مدفوع بالدولار')); ?></div>
            <div class="stat-value"><?php echo e(usd($totals->paidUsd)); ?></div>
            <div class="stat-hint"><?php echo e(__('قبل التحويل')); ?></div>
        </div>
        <div class="stat tone-amber">
            <div class="stat-label"><?php echo e(__('مدفوع بالدينار')); ?></div>
            <div class="stat-value"><?php echo e(lyd($totals->paidLyd)); ?></div>
            <div class="stat-hint"><?php echo e(__('د.ل')); ?></div>
        </div>
        <div class="stat <?php echo e($totals->isSettled() ? 'tone-green' : 'tone-red'); ?>">
            <div class="stat-label"><?php echo e(__('المتبقي على العميل')); ?></div>
            <div class="stat-value"><?php echo e(usd($totals->remainingUsd())); ?></div>
            <div class="stat-hint"><?php echo e(lyd($totals->remainingLyd())); ?></div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('payments.index')); ?>" class="filter-bar">
                <div class="field">
                    <label class="label" for="treasury"><?php echo e(__('الخزينة')); ?></label>
                    <select class="select" id="treasury" name="treasury">
                        <option value=""><?php echo e(__('كل الخزائن')); ?></option>
                        <?php $__currentLoopData = $treasuries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $treasury): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($treasury->id); ?>" <?php if((int) ($filters['treasury'] ?? 0) === $treasury->id): echo 'selected'; endif; ?>>
                                <?php echo e($treasury->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="field">
                    <label class="label" for="brand"><?php echo e(__('النطاق')); ?></label>
                    <select class="select" id="brand" name="brand">
                        <option value=""><?php echo e(__('كل الدفعات')); ?></option>
                        <option value="general" <?php if(($filters['brand'] ?? null) === 'general'): echo 'selected'; endif; ?>><?php echo e(__('الحساب العام فقط')); ?></option>
                    </select>
                </div>
                <div class="field">
                    <label class="label" for="from"><?php echo e(__('من تاريخ')); ?></label>
                    <input class="input num" type="date" id="from" name="from" value="<?php echo e($filters['from'] ?? null); ?>">
                </div>
                <div class="field">
                    <label class="label" for="to"><?php echo e(__('إلى تاريخ')); ?></label>
                    <input class="input num" type="date" id="to" name="to" value="<?php echo e($filters['to'] ?? null); ?>">
                </div>
                <button class="btn btn-primary" type="submit"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> <?php echo e(__('تصفية')); ?></button>
                <?php if(array_filter($filters)): ?>
                    <a class="btn btn-ghost" href="<?php echo e(route('payments.index')); ?>"><?php echo e(__('إعادة تعيين')); ?></a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <div class="card mt-2">
        <div class="card-body tight">
            <?php if($payments->isEmpty()): ?>
                <div class="empty">
                    <strong><?php echo e(__('لا دفعات')); ?></strong>
                    <?php echo e(__('سجّل الدفعة الأولى للعميل لتبدأ بمتابعة المتبقي.')); ?>

                </div>
            <?php else: ?>
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th><?php echo e(__('الدفعة')); ?></th>
                                <th><?php echo e(__('الصفحة')); ?></th>
                                <th><?php echo e(__('الخزينة')); ?></th>
                                <th><?php echo e(__('المبلغ')); ?></th>
                                <th class="col-rate"><?php echo e(__('سعر الصرف')); ?></th>
                                <th><?php echo e(__('بالدولار')); ?></th>
                                <th><?php echo e(__('بالدينار')); ?></th>
                                <th><?php echo e(__('التاريخ')); ?></th>
                                <th><?php echo e(__('ملاحظات')); ?></th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><span class="badge badge-blue"><?php echo e($payment->label); ?></span></td>
                                    <td><?php echo e($payment->brand?->name ?? __('الحساب العام')); ?></td>
                                    <td class="muted small"><?php echo e($payment->treasury?->name ?? '—'); ?></td>
                                    <td class="money">
                                        <?php echo e($payment->currency === 'LYD' ? lyd($payment->amount) : usd($payment->amount)); ?>

                                    </td>
                                    <td class="num muted col-rate"><?php echo e(rate_label($payment->rate())); ?></td>
                                    <td class="money muted"><?php echo e(usd($payment->usdAmount())); ?></td>
                                    <td class="money"><?php echo e(lyd($payment->lydAmount())); ?></td>
                                    <td class="nowrap muted"><?php echo e($payment->paid_at?->format('d/m/Y')); ?></td>
                                    <td class="muted small"><?php echo e($payment->note); ?></td>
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
                        <tfoot>
                            <tr>
                                <td colspan="5"><?php echo e(__('إجمالي المعروض')); ?></td>
                                <td class="money"><?php echo e(usd($payments->getCollection()->sum(fn ($p) => $p->usdAmount()))); ?></td>
                                <td class="money"><?php echo e(lyd($payments->getCollection()->sum(fn ($p) => $p->lydAmount()))); ?></td>
                                <td colspan="3"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            <?php endif; ?>
        </div>
        <?php if($payments->hasPages()): ?>
            <div class="card-foot"><?php echo e($payments->links()); ?></div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/u248377748/domains/famous-olivedrab-cobra-62.hostingersite.com/public_html/resources/views/payments/index.blade.php ENDPATH**/ ?>