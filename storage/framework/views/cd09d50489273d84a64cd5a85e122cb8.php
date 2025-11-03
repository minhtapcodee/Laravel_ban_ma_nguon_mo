

<?php $__env->startSection('title', 'Danh sách mã giảm giá'); ?>

<?php $__env->startSection('content'); ?>
<div class="card pb-4 mt-8">
    <div class="my-3 flex h-5 items-center justify-between px-4 sm:px-5">
        <h1 class="font-medium tracking-wide text-slate-700 line-clamp-1 dark:text-navy-100 lg:text-base">
            Danh sách mã giảm giá
        </h1>
    </div>
    <div class="px-6">
        <div x-data x-init="$el._x_grid = new Gridjs.Grid({
    from: $refs.table,
    sort: true,
    search: true,
    pagination: {
        limit: 10,
        enabled: true
    }
}).render($refs.wrapper);">
            <div class="is-scrollbar-hidden min-w-full overflow-x-auto">
                <table x-ref="table" class="w-full text-left">
                    <thead>
                        <tr>
                            <th class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">#</th>
                            <th class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">Mã voucher</th>
                            <th class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">Giảm giá (%)</th>
                            <th class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">Ngày hết hạn</th>
                            <th class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">Lượt dùng tối đa</th>
                            <th class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">Đã sử dụng</th>
                            <th class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = App\Models\Voucher::all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $voucher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5"><?php echo e($voucher->id); ?></td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5"><?php echo e($voucher->code); ?></td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5"><?php echo e($voucher->discount); ?>%</td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5"><?php echo e($voucher->expires_at); ?></td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5"><?php echo e($voucher->max_uses); ?></td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5"><?php echo e($voucher->used_count); ?></td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                <div class="flex justify-center space-x-2">
                                    <a href="/admin/voucher/<?php echo e($voucher->id); ?>/edit" class="btn size-8 p-0 text-info hover:bg-info/20 focus:bg-info/20 active:bg-info/25">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <form method="POST" action="/api/admin/voucher/<?php echo e($voucher->id); ?>/delete" submit-ajax="true">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn size-8 p-0 text-error bg-error/10">
                                            <i class="fa fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            <div>
                <div x-ref="wrapper"></div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\DELL\Downloads\cẩn thận\source\resources\views/admin/voucher/list.blade.php ENDPATH**/ ?>