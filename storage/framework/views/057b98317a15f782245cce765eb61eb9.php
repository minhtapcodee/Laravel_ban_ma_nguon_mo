

<?php $__env->startSection('title', 'Welcome'); ?>

<?php $__env->startSection('content'); ?>
<div class="card pb-4 mt-8">
    <div
        class="my-3 flex h-5 items-center justify-between px-4 sm:px-5">
        <h1
            class="font-medium tracking-wide text-slate-700 line-clamp-1 dark:text-navy-100 lg:text-base">
            Yêu cầu hỗ trợ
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
                                Tiêu đề
                            </th>
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">
                                Thông tin liên hệ
                            </th>
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">
                                Trạng thái
                            </th>
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">
                                Thời gian
                            </th>
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5">
                                Hành động
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = App\Models\Ticket::where('status', $type, $status)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                <?php echo e($key->id); ?>

                            </td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                <?php echo e(App\Models\User::find($key->UserID)->fullname); ?> ( <?php echo e(App\Models\User::find($key->UserID)->phone); ?>)
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                <?php echo e($key->title); ?>

                            </td>
                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                <?php echo e($key->contact); ?>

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

                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">
                                <span>
                                    <div class="flex justify-center space-x-2">
                                        <div x-data="{showModal:false}">
                                            <button @click="showModal = true" class="btn bg-slate-150 font-medium text-slate-800 hover:bg-slate-200 focus:bg-slate-200 active:bg-slate-200/80 dark:bg-navy-500 dark:text-navy-50 dark:hover:bg-navy-450 dark:focus:bg-navy-450 dark:active:bg-navy-450/90">
                                                Xem chi tiết
                                            </button>

                                            <template x-teleport="#x-teleport-target">
                                                <div class="fixed inset-0 z-[100] flex flex-col items-center justify-center overflow-hidden px-4 py-6 sm:px-5" x-show="showModal" role="dialog" @keydown.window.escape="showModal = false">
                                                    <div class="absolute inset-0 bg-slate-900/60 transition-opacity duration-300" @click="showModal = false" x-show="showModal" x-transition:enter="ease-out" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"></div>
                                                    <div class="relative flex w-full max-w-lg origin-top flex-col overflow-hidden rounded-lg bg-white shadow-lg transition-all duration-300 dark:bg-navy-700" x-show="showModal" x-transition:enter="easy-out" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="easy-in" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95">
                                                        <div class="flex justify-between items-center rounded-t-lg bg-slate-200 px-4 py-3 dark:bg-navy-800 sm:px-5">
                                                            <h3 class="text-lg font-semibold text-slate-700 dark:text-navy-100">Chi tiết Ticket</h3>
                                                            <button @click="showModal = false" class="btn -mr-1.5 size-7 rounded-full p-0 hover:bg-slate-300/20 focus:bg-slate-300/20 active:bg-slate-300/25 dark:hover:bg-navy-300/20 dark:focus:bg-navy-300/20 dark:active:bg-navy-300/25">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                                                </svg>
                                                            </button>
                                                        </div>

                                                        <div class="flex flex-col space-y-2 text-base overflow-y-auto px-4 py-4 sm:px-5">
                                                            <div><strong>Tài khoản:</strong> <?php echo e(App\Models\User::find($key->UserID)->fullname); ?> (<?php echo e(App\Models\User::find($key->UserID)->phone); ?>)</div>
                                                            <div><strong>Tiêu đề:</strong> <?php echo e($key->title); ?></div>
                                                            <div><strong>Thông tin liên hệ:</strong> <?php echo e($key->contact); ?></div>
                                                            <div><strong>Trạng thái:</strong> <span class="text-info"><?php echo e($key->status); ?></span></div>
                                                            <div><strong>Thời gian:</strong> <?php echo e($key->time_since_joined); ?></div>
                                                            <div><strong>Nội dung:</strong>
                                                                <div class="mt-2 p-4 dark:bg-navy-500 bg-slate-150 w-full rounded-lg "><?php echo $key->content; ?></div>
                                                            </div>
                                                        </div>

                                                        <div class="flex justify-end space-x-2 p-4 border-t dark:border-navy-600">
                                                            <button @click="showModal = false" class="btn min-w-[7rem] rounded-full border border-slate-300 font-medium text-slate-800 hover:bg-slate-150 focus:bg-slate-150 active:bg-slate-150/80 dark:border-navy-450 dark:text-navy-50 dark:hover:bg-navy-500 dark:focus:bg-navy-500 dark:active:bg-navy-500/90">Đóng</button>
                                                            <?php if($type == "="): ?>
                                                            <form method="POST" action="/api/admin/ticket/<?php echo e($key->id); ?>/done" submit-ajax="true">
                                                                <?php echo csrf_field(); ?>
                                                                <button type="submit" class="btn min-w-[7rem] rounded-full bg-primary font-medium text-white hover:bg-primary-focus focus:bg-primary-focus active:bg-primary-focus/90 dark:bg-accent dark:hover:bg-accent-focus dark:focus:bg-accent-focus dark:active:bg-accent/90">Đã xử lý</button>
                                                            </form>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </template>
                                        </div>

                                    </div>
                                </span>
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
<?php echo $__env->make('admin.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\DELL\Downloads\cẩn thận\source\resources\views/admin/ticket/list.blade.php ENDPATH**/ ?>