

<?php $__env->startSection('title', 'Welcome'); ?>

<?php $__env->startSection('content'); ?>
<div class="card pb-4 mt-8">
    <div class="my-3 flex h-5 items-center justify-between px-4 sm:px-5">
        <h1 class="font-medium tracking-wide text-slate-700 line-clamp-1 dark:text-navy-100 lg:text-base">
            Báo cáo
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
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">
                                #</th>
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">
                                Tài khoản báo</th>
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">
                                Cửa hàng</th>
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">
                                Sản phẩm</th>
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">
                                Loại</th>
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">
                                Nội dung</th>
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">
                                Trạng thái</th>
                            <?php if($type == "="): ?>

                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">
                                Hành động</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = App\Models\Report::where('status', $type, $status)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5"><?php echo e($report->id); ?></td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                <?php
                                $user = App\Models\User::find($report->UserID);
                                ?>
                                <?php echo e($user->fullname); ?> (<?php echo e($user->phone); ?>)
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                <?php echo e($report->StoreID); ?>

                            </td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                <a href="/product/<?php echo e($report->ProductID); ?>"
                                    class="btn bg-warning font-medium text-white hover:bg-warning-focus focus:bg-warning-focus active:bg-warning-focus/90 disabled:pointer-events-none disabled:select-none disabled:opacity-60 text-sm">Xem</a>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                <?php echo e($report->title); ?>

                            </td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                <?php echo $report->content; ?>

                            </td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                 <?php
                    echo match($report->status) {
                        'active'  => 'Hoạt động',
                        'success' => 'Thành công',
                        'pending' => 'Chờ duyệt',
                        'cancel'  => 'Từ chối',
                        'lock'    => 'Tạm khóa',
                        default   => 'Không xác định',
                    };
                ?>
                            </td>
                            <?php if($type == "="): ?>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                <span>
                                    <div class="flex justify-center space-x-2">
                                        <form method="POST" action="/api/admin/report/<?php echo e($report->id); ?>/done" submit-ajax="true">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="btn w-full px-3 py-2 size-8 text-success bg-success/10 ">
                                                Đã xử lý
                                            </button>
                                        </form>
                                    </div>
                                </span>
                            </td>
                            <?php endif; ?>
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
<?php echo $__env->make('admin.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\DELL\Downloads\cẩn thận\source\resources\views/admin/report/list.blade.php ENDPATH**/ ?>