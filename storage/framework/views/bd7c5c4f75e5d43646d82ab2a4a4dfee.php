

<?php $__env->startSection('title', 'Welcome'); ?>

<?php $__env->startSection('content'); ?>
<div class="card pb-4 mt-8">
    <div
        class="my-3 flex h-5 items-center justify-between px-4 sm:px-5">
        <h1
            class="font-medium tracking-wide text-slate-700 line-clamp-1 dark:text-navy-100 lg:text-base">
            Yêu cầu rút tiền
        </h1>
       
    </div>
    <div class="px-6">
        <div
            x-data
            x-init="$el._x_grid = new Gridjs.Grid({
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
                                #
                            </th>
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">
                                Tài khoản
                            </th>
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">
                                Họ và tên
                            </th>
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">
                                Ngân hàng
                            </th>
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">
                                Số tài khoản
                            </th>
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">
                                Số tiền rút
                            </th>
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">
                                Ghi chú
                            </th>
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">
                                Trạng thái
                            </th>
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">
                                Thời gian
                            </th>
                            <?php if($type == "="): ?>
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">
                                Hành động
                            </th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = App\Models\Withdraw::where('status', $type, $status)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                <?php echo e($key->id); ?>

                            </td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                <?php echo e(App\Models\User::find($key->UserID)->fullname); ?> ( <?php echo e(App\Models\User::find($key->UserID)->phone); ?>)
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                <?php echo e($key->fullname); ?>

                            </td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                <?php echo e($key->bank); ?>

                            </td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                <?php echo e($key->account); ?>

                            </td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                <?php echo e($key->balance); ?>

                            </td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                <?php echo e($key->note); ?>

                            </td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                <span class="text-info"> <?php
                    echo match($key->status) {
                        'active'  => 'Hoạt động',
                        'success' => 'Thành công',
                        'pending' => 'Chờ duyệt',
                        'cancel'  => 'Từ chối',
                        'lock'    => 'Tạm khóa',
                        default   => 'Không xác định',
                    };
                ?>
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                <?php echo e($key->time_since_joined); ?>

                            </td>
                            <?php if($type == "="): ?>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                <span>
                                    <div class="flex justify-center space-x-2">
                                        <form method="POST" action="/api/admin/withdraw/<?php echo e($key->id); ?>/done" submit-ajax="true">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="btn w-full px-3 py-2 size-8 text-success bg-success/10 ">
                                                Hoàn thành
                                            </button>
                                        </form>
                                        <form method="POST" action="/api/admin/withdraw/<?php echo e($key->id); ?>/cancel" submit-ajax="true">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="btn w-full px-3 py-2 size-8 text-error bg-error/10 ">
                                                Từ chối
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
<?php echo $__env->make('admin.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\DELL\Downloads\cẩn thận\source\resources\views/admin/withdraw/list.blade.php ENDPATH**/ ?>