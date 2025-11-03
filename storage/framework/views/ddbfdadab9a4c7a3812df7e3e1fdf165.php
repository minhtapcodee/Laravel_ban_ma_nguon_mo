

<?php $__env->startSection('title', 'Đăng nhập'); ?>

<?php $__env->startSection('content'); ?>
<div class="flex flex-col items-center justify-center text-2xl font-semibold space-y-2">
    <!-- Ảnh logo -->
    <img src="<?php echo e(asset('assets/img/logo1.png')); ?>" 
         alt="Logo" 
         class="w-24 h-24 rounded-full object-cover" />
    <!-- Chữ Source House -->
    <span>Source House</span>
</div>

<p class="text-gray-600">
    Vui lòng nhập đủ thông tin khi đăng nhập
</p>

<form action="/api/auth/login" method="POST" class="mt-8 space-y-5 mt-12" submit-ajax="true">
    <?php echo csrf_field(); ?>
    <div>
        <label class="block text-black mb-2">Số điện thoại</label>
        <input type="tel" name="phone" required id="phoneNumber"
            class="w-full rounded-lg border px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />
    </div>
    <div>
        <div class="flex item-center justify-between">
            <label class="block text-black mb-2">Mật khẩu</label>
        </div>
        <input type="password" name="password" autocomplete="on"
            class="w-full rounded-lg border px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />
    </div>
    <button type="submit"
        class="w-full bg-blue-600 text-white py-2.5 rounded-lg text-base hover:bg-blue-700 transition">
        Đăng nhập
    </button>
<!-- Dòng chia nút Google và Facebook -->
<div class="flex items-center space-x-3 mt-3">
    <!-- Nút Google -->
    <a href="<?php echo e(route('google.redirect')); ?>"
       class="flex-1 flex items-center justify-center bg-red-500 text-white py-2.5 rounded-lg text-base hover:bg-red-600 transition">
        <svg class="w-5 h-5 mr-2" viewBox="0 0 533.5 544.3">
            <path fill="#4285f4" d="M533.5 278.4c0-17.4-1.6-34.1-4.7-50.3H272v95.2h146.9c-6.3 33.9-25 62.6-53.3 81.9l86.2 66.9c50.4-46.5 81.7-115.2 81.7-193.7z"/>
            <path fill="#34a853" d="M272 544.3c72.1 0 132.6-23.9 176.8-65l-86.2-66.9c-24 16.1-54.8 25.6-90.6 25.6-69.7 0-128.7-47-149.8-110.3H34.2v69.4c44.3 87.6 134.5 147.2 237.8 147.2z"/>
            <path fill="#fbbc04" d="M122.2 327.7c-10.5-31.6-10.5-65.9 0-97.5V160.8H34.2c-37.8 73.7-37.8 161.9 0 235.6l88-68.7z"/>
            <path fill="#ea4335" d="M272 107.7c39.2 0 74.5 13.5 102.3 40.2l76.4-76.4C404.6 24.5 344.1 0 272 0 168.7 0 78.5 59.6 34.2 147.2l88 68.7c21.1-63.3 80.1-110.3 149.8-110.3z"/>
        </svg>
        Google
    </a>

    <!-- Chữ "hoặc" -->
    <span class="text-gray-500 font-medium">hoặc</span>

    <!-- Nút Facebook -->
    <a href="<?php echo e(route('facebook.redirect')); ?>" 
       class="flex-1 flex items-center justify-center bg-blue-700 text-white py-2.5 rounded-lg text-base hover:bg-blue-800 transition">
        <i class="fab fa-facebook mr-2"></i> Facebook
    </a>
</div>


<div class="flex items-center justify-center mt-4">
    <span class="text-gray-500">Bạn chưa có tài khoản?</span>
    <a href="<?php echo e(route('register')); ?>" class="block text-blue-600 text-base ml-1">
        Đăng ký
    </a>
</div>

</form>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('client.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\DELL\Downloads\cẩn thận\source\resources\views/client/auth/login.blade.php ENDPATH**/ ?>