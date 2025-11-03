

<?php $__env->startSection('title', 'Đăng ký'); ?>

<?php $__env->startSection('content'); ?>
<div class="flex flex-col items-center justify-center space-y-3">
    <!-- Logo + Source House -->
    <div class="flex flex-col items-center justify-center text-2xl font-semibold space-y-1">
        <img src="<?php echo e(asset('assets/img/logo.png')); ?>" 
             alt="Logo" 
             class="w-16 h-16 rounded-full object-cover border border-gray-300 shadow" />
        <span>     ĐĂNG KÝ</span>
    </div>
</div>

<p class="text-gray-600">
    Vui lòng nhập đủ thông tin để tạo tài khoản
</p>

<form action="/api/auth/register" method="POST" class="mt-8 space-y-1 mt-12" submit-ajax="true">
    <?php echo csrf_field(); ?>

    <div>
        <label class="block text-black mb-2">Họ và tên*</label>
        <input type="text" name="fullname" required="" class="w-full rounded-lg border px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>
    <div>
        <label class="block text-black mb-2">Địa chỉ email*</label>
        <input
            type="email"
            name="email"
            required
            class="w-full rounded-lg border px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />
    </div>
    <div>
        <label class="block text-black mb-2">Số điện thoại*</label>
        <input
            type="tel"
            name="phone"
            required
            id="phoneNumber"
            class="w-full rounded-lg border px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />
    </div>
    <div>
        <label class="block text-black mb-2">Mật khẩu*</label>
        <input type="password" name="password" required="" class="w-full rounded-lg border px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>
    <div>
        <label class="block text-black mb-2">Xác nhận mật khẩu*</label>
        <input type="password" name="confirm_password" required="" class="w-full rounded-lg border px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>
    <button id="registerButton" type="submit" class="w-full bg-blue-600 text-white py-2.5 rounded-lg text-base hover:bg-blue-700 transition">
        Đăng ký
    </button>
    <div class="flex items-center">
        <span class="text-gray-500">Bạn đã có tài khoản?</span>
        <a href="<?php echo e(route('login')); ?>" class="block text-blue-600 text-base">
            Đăng nhập
        </a>
    </div>
</form>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('client.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\DELL\Downloads\cẩn thận\source\resources\views/client/auth/register.blade.php ENDPATH**/ ?>