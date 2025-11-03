

<?php $__env->startSection('title', 'Welcome'); ?>

<?php $__env->startSection('content'); ?>
<div class="card pb-4 mt-8">
    <div class="my-3 flex h-5 items-center justify-between px-4 sm:px-5">
        <h1 class="font-medium tracking-wide text-slate-700 line-clamp-1 dark:text-navy-100 lg:text-base">
            Thêm mã voucher
        </h1>
    </div>
    <form class="px-5" method="POST" action="/api/admin/voucher/<?php echo e($get->id); ?>/edit" submit-ajax="true">
        <?php echo csrf_field(); ?>
        <div class="space-y-4">
            <label class="block">
                <span class="text-gray-700 dark:text-navy-200">Mã voucher</span>
                <input class="form-input w-full rounded-lg bg-slate-150 px-3 py-2 ring-primary/50 placeholder:text-slate-400 hover:bg-slate-200 focus:ring dark:bg-navy-900/90 dark:ring-accent/50 dark:placeholder:text-navy-300 dark:hover:bg-navy-900 dark:focus:bg-navy-900"
                    name="code" placeholder="Nhập mã voucher" value="<?php echo e($get->code); ?>" type="text" required />
            </label>

            <label class="block">
                <span class="text-gray-700 dark:text-navy-200">Giá trị giảm giá (%)</span>
                <input class="form-input w-full rounded-lg bg-slate-150 px-3 py-2 ring-primary/50 placeholder:text-slate-400 hover:bg-slate-200 focus:ring dark:bg-navy-900/90 dark:ring-accent/50 dark:placeholder:text-navy-300 dark:hover:bg-navy-900 dark:focus:bg-navy-900"
                    name="discount" placeholder="Nhập phần trăm giảm giá" value="<?php echo e($get->discount); ?>" type="number" min="0" max="100" required />
            </label>

            <label class="block">
                <span class="text-gray-700 dark:text-navy-200">Ngày hết hạn</span>
                <input class="form-input w-full rounded-lg bg-slate-150 px-3 py-2 ring-primary/50 placeholder:text-slate-400 hover:bg-slate-200 focus:ring dark:bg-navy-900/90 dark:ring-accent/50 dark:placeholder:text-navy-300 dark:hover:bg-navy-900 dark:focus:bg-navy-900"
                    name="expires_at" placeholder="Chọn ngày hết hạn" value="<?php echo e(old('expires_at', \Carbon\Carbon::parse($get->expires_at)->format('Y-m-d'))); ?>"
                    type="date" />
            </label>

            <label class="block">
                <span class="text-gray-700 dark:text-navy-200">Số lượt sử dụng tối đa</span>
                <input class="form-input w-full rounded-lg bg-slate-150 px-3 py-2 ring-primary/50 placeholder:text-slate-400 hover:bg-slate-200 focus:ring dark:bg-navy-900/90 dark:ring-accent/50 dark:placeholder:text-navy-300 dark:hover:bg-navy-900 dark:focus:bg-navy-900"
                    name="max_uses" placeholder="Nhập số lượt sử dụng tối đa" value="<?php echo e($get->max_uses); ?>" type="number" min="1" />
            </label>

        </div>

        <div class="mt-6">
            <button class="w-full px-4 py-3 bg-primary text-white rounded-lg">
                Lưu thay đổi
            </button>
        </div>
    </form>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\DELL\Downloads\cẩn thận\source\resources\views/admin/voucher/edit.blade.php ENDPATH**/ ?>