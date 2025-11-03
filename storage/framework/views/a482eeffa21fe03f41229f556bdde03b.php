

<?php $__env->startSection('title', 'Welcome'); ?>

<?php $__env->startSection('content'); ?>
<div class="card pb-4 mt-8">
    <div
        class="my-3 flex h-5 items-center justify-between px-4 sm:px-5">
        <h1
            class="font-medium tracking-wide text-slate-700 line-clamp-1 dark:text-navy-100 lg:text-base">
            Thêm ngân hàng
        </h1>
    </div>
    <form class="px-5" method="POST" action="/api/admin/bank/add" submit-ajax="true">
        <?php echo csrf_field(); ?>
        <div class="space-y-4">
            <label class="block">
                <span class="text-gray-700 dark:text-navy-200">Tên ngân hàng</span>
                <input class="form-input w-full rounded-lg bg-slate-150 px-3 py-2 ring-primary/50 placeholder:text-slate-400 hover:bg-slate-200 focus:ring dark:bg-navy-900/90 dark:ring-accent/50 dark:placeholder:text-navy-300 dark:hover:bg-navy-900 dark:focus:bg-navy-900" name="name" placeholder="Tên ngân hàng" type="text" />
            </label>

            <label class="block">
                <span class="text-gray-700 dark:text-navy-200">Mã ngân hàng</span>
                <input class="form-input w-full rounded-lg bg-slate-150 px-3 py-2 ring-primary/50 placeholder:text-slate-400 hover:bg-slate-200 focus:ring dark:bg-navy-900/90 dark:ring-accent/50 dark:placeholder:text-navy-300 dark:hover:bg-navy-900 dark:focus:bg-navy-900" name="code" placeholder="Mã ngân hàng" type="text" />
            </label>

            <label class="block">
                <span class="text-gray-700 dark:text-navy-200">Số tài khoản</span>
                <input class="form-input w-full rounded-lg bg-slate-150 px-3 py-2 ring-primary/50 placeholder:text-slate-400 hover:bg-slate-200 focus:ring dark:bg-navy-900/90 dark:ring-accent/50 dark:placeholder:text-navy-300 dark:hover:bg-navy-900 dark:focus:bg-navy-900" name="account_number" placeholder="Số tài khoản" type="number" />
            </label>

            <label class="block">
                <span class="text-gray-700 dark:text-navy-200">Tên tài khoản</span>
                <input class="form-input w-full rounded-lg bg-slate-150 px-3 py-2 ring-primary/50 placeholder:text-slate-400 hover:bg-slate-200 focus:ring dark:bg-navy-900/90 dark:ring-accent/50 dark:placeholder:text-navy-300 dark:hover:bg-navy-900 dark:focus:bg-navy-900" placeholder="Tên tài khoản" type="text" name="account_name" />
            </label>
            <label class="block">
                <span class="text-gray-700 dark:text-navy-200">Chi nhánh</span>
                <input class="form-input w-full rounded-lg bg-slate-150 px-3 py-2 ring-primary/50 placeholder:text-slate-400 hover:bg-slate-200 focus:ring dark:bg-navy-900/90 dark:ring-accent/50 dark:placeholder:text-navy-300 dark:hover:bg-navy-900 dark:focus:bg-navy-900" placeholder="Chi nhánh" type="text" name="address" />
            </label>
            <label class="block">
                <span class="text-gray-700 dark:text-navy-200">Nội dung</span>
                <input class="form-input w-full rounded-lg bg-slate-150 px-3 py-2 ring-primary/50 placeholder:text-slate-400 hover:bg-slate-200 focus:ring dark:bg-navy-900/90 dark:ring-accent/50 dark:placeholder:text-navy-300 dark:hover:bg-navy-900 dark:focus:bg-navy-900" placeholder="Nội dung" type="text" name="note" />
            </label>
            <label class="block">
                <span class="text-gray-700 dark:text-navy-200">Trạng thái</span>
                <select name="status" class="form-select w-full rounded-lg bg-slate-150 px-3 py-2 ring-primary/50 hover:bg-slate-200 focus:ring dark:bg-navy-900/90 dark:ring-accent/50 dark:hover:bg-navy-900 dark:focus:bg-navy-900">
                    <option value="active" >Hoạt động</option>
                    <option value="lock" >Tạm khóa</option>
                </select>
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
<?php echo $__env->make('admin.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\DELL\Downloads\cẩn thận\source\resources\views/admin/bank/add.blade.php ENDPATH**/ ?>