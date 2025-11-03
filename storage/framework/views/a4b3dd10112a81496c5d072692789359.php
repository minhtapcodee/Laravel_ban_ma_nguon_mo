

<?php $__env->startSection('title', 'Welcome'); ?>

<?php $__env->startSection('content'); ?>
<div class="card pb-4 mt-8">
    <div
        class="my-3 flex h-5 items-center justify-between px-4 sm:px-5">
        <h1
            class="font-medium tracking-wide text-slate-700 line-clamp-1 dark:text-navy-100 lg:text-base">
            Thêm thông báo
        </h1>
    </div>
    <form class="px-5" method="POST" action="/api/admin/notify/add" submit-ajax="true">
        <?php echo csrf_field(); ?>
        <div class="space-y-4">
            <label class="block">
                <span class="text-gray-700 dark:text-navy-200">Tiêu đề</span>
                <input class="form-input w-full rounded-lg bg-slate-150 px-3 py-2 ring-primary/50 placeholder:text-slate-400 hover:bg-slate-200 focus:ring dark:bg-navy-900/90 dark:ring-accent/50 dark:placeholder:text-navy-300 dark:hover:bg-navy-900 dark:focus:bg-navy-900" name="title" placeholder="Tiêu đề" type="text" />
            </label>
            <label class="block">
                <span class="text-gray-700 dark:text-navy-200">Nội dung</span>
                <textarea  class="form-input w-full rounded-lg bg-slate-150 px-3 py-2 ring-primary/50 placeholder:text-slate-400 hover:bg-slate-200 focus:ring dark:bg-navy-900/90 dark:ring-accent/50 dark:placeholder:text-navy-300 dark:hover:bg-navy-900 dark:focus:bg-navy-900" name="content" placeholder="Nội dung" type="text" ></textarea>
            </label>

        </div>

        <div class="mt-6">
            <button class="w-full px-4 py-3 bg-primary text-white rounded-lg ">
                Thêm
            </button>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\DELL\Downloads\cẩn thận\source\resources\views/admin/notify/add.blade.php ENDPATH**/ ?>