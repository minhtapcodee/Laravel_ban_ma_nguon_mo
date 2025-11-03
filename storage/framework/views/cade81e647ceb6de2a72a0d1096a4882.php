

<?php $__env->startSection('title', 'Welcome'); ?>

<?php $__env->startSection('content'); ?>
<div class="card pb-4 mt-8">
    <div
        class="my-3 flex h-5 items-center justify-between px-4 sm:px-5">
        <h1
            class="font-medium tracking-wide text-slate-700 line-clamp-1 dark:text-navy-100 lg:text-base">
            Chỉnh sửa tài khoản
        </h1>
    </div>
    <form class="px-5" method="POST" action="/api/admin/account/<?php echo e($get->id); ?>/edit" submit-ajax="true">
        <?php echo csrf_field(); ?>
        <div class="space-y-4">
            <label class="block">
                <span class="text-gray-700 dark:text-navy-200">Họ và Tên</span>
                <input class="form-input w-full rounded-lg bg-slate-150 px-3 py-2 ring-primary/50 placeholder:text-slate-400 hover:bg-slate-200 focus:ring dark:bg-navy-900/90 dark:ring-accent/50 dark:placeholder:text-navy-300 dark:hover:bg-navy-900 dark:focus:bg-navy-900" name="fullname" value="<?php echo e($get->fullname); ?>" placeholder="Họ và Tên" type="text" />
            </label>

            <label class="block">
                <span class="text-gray-700 dark:text-navy-200">Số dư</span>
                <input class="form-input w-full rounded-lg bg-slate-150 px-3 py-2 ring-primary/50 placeholder:text-slate-400 hover:bg-slate-200 focus:ring dark:bg-navy-900/90 dark:ring-accent/50 dark:placeholder:text-navy-300 dark:hover:bg-navy-900 dark:focus:bg-navy-900" name="balance" value="<?php echo e($get->balance); ?>" placeholder="Số dư" type="number" />
            </label>

            <label class="block">
                <span class="text-gray-700 dark:text-navy-200">Số điện thoại</span>
                <input class="form-input w-full rounded-lg bg-slate-150 px-3 py-2 ring-primary/50 placeholder:text-slate-400 hover:bg-slate-200 focus:ring dark:bg-navy-900/90 dark:ring-accent/50 dark:placeholder:text-navy-300 dark:hover:bg-navy-900 dark:focus:bg-navy-900" value="<?php echo e($get->phone); ?>" name="phone" placeholder="Số điện thoại" type="tel" />
            </label>

            <label class="block">
                <span class="text-gray-700 dark:text-navy-200">Email</span>
                <input class="form-input w-full rounded-lg bg-slate-150 px-3 py-2 ring-primary/50 placeholder:text-slate-400 hover:bg-slate-200 focus:ring dark:bg-navy-900/90 dark:ring-accent/50 dark:placeholder:text-navy-300 dark:hover:bg-navy-900 dark:focus:bg-navy-900" value="<?php echo e($get->email); ?>" placeholder="Email" type="email" name="email" />
            </label>

            <label class="block">
                <span class="text-gray-700 dark:text-navy-200">Trạng thái</span>
                <select name="status" class="form-select w-full rounded-lg bg-slate-150 px-3 py-2 ring-primary/50 hover:bg-slate-200 focus:ring dark:bg-navy-900/90 dark:ring-accent/50 dark:hover:bg-navy-900 dark:focus:bg-navy-900">
                    <option value="active" <?php if($get->status == "active"): ?> selected="selected" <?php endif; ?>>Hoạt động</option>
                    <option value="lock" <?php if($get->status == "lock"): ?> selected="selected" <?php endif; ?>>Tạm khóa</option>
                </select>
            </label>

            <label class="block">
                <span class="text-gray-700 dark:text-navy-200">Cấp bậc</span>
                <select name="role" class="form-select w-full rounded-lg bg-slate-150 px-3 py-2 ring-primary/50 hover:bg-slate-200 focus:ring dark:bg-navy-900/90 dark:ring-accent/50 dark:hover:bg-navy-900 dark:focus:bg-navy-900">
                    <option value="member" <?php if($get->role == "member"): ?> selected="selected" <?php endif; ?>>Thành viên</option>
                    <option value="admin" <?php if($get->role == "admin"): ?> selected="selected" <?php endif; ?>>Quản trị viên</option>
                </select>
            </label>
        </div>

        <div class="mt-6">
            <button class="w-full px-4 py-3 bg-primary text-white rounded-lg ">
                Lưu thay đổi
            </button>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\DELL\Downloads\cẩn thận\source\resources\views/admin/account/edit.blade.php ENDPATH**/ ?>