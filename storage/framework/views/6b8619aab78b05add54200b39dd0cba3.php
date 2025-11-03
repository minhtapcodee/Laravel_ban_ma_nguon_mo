<aside class="md:col-span-1 space-y-4">
    <!-- Thẻ / Box Menu -->

    <div class="bg-white border border-gray-200 rounded-md shadow-sm p-4 space-y-2" id="menu">
        <a href="<?php echo e(route('profile')); ?>" class="flex items-center space-x-2 text-gray-700 hover:text-black hover:bg-gray-50 px-5 py-3 rounded transition">
            <i class="fas fa-user"></i>
            <span>Hồ sơ</span>
        </a>
        <a href="<?php echo e(route('profile.orders')); ?>" class="flex items-center space-x-2 text-gray-700 hover:text-black hover:bg-gray-50 px-5 py-3 rounded transition">
            <i class="fas fa-exchange-alt"></i>
            <span>Giao dịch của tôi</span>
        </a>
        <a href="<?php echo e(route('profile.product.list')); ?>" class="flex items-center space-x-2 text-gray-700 hover:text-black hover:bg-gray-50 px-5 py-3 rounded transition">
            <i class="fas fa-upload"></i>
            <span>Code tải lên</span>
        </a>
        <a href="<?php echo e(route('profile.product.save')); ?>" class="flex items-center space-x-2 text-gray-700 hover:text-black hover:bg-gray-50 px-5 py-3 rounded transition">
            <i class="fas fa-shopping-cart"></i>
            <span>Code đã lưu</span>
        </a>
        <a href="<?php echo e(route('profile.product.sell')); ?>" class="flex items-center space-x-2 text-gray-700 hover:text-black hover:bg-gray-50 px-5 py-3 rounded transition">
            <i class="fas fa-dollar-sign"></i>
            <span>Code đang bán</span>
        </a>
        <a href="<?php echo e(route('profile.withdraw')); ?>" class="flex items-center space-x-2 text-gray-700 hover:text-black hover:bg-gray-50 px-5 py-3 rounded transition">
            <i class="fas fa-wallet"></i>
            <span>Rút tiền</span>
        </a>
        <a href="<?php echo e(route('profile.notify')); ?>" class="flex items-center space-x-2 text-gray-700 hover:text-black hover:bg-gray-50 px-5 py-3 rounded transition">
            <i class="fas fa-envelope"></i>
            <span>Hộp tin nhắn</span>
        </a>
        <a href="<?php echo e(route('profile.ticket')); ?>" class="flex items-center space-x-2 text-gray-700 hover:text-black hover:bg-gray-50 px-5 py-3 rounded transition">
            <i class="fas fa-life-ring"></i>
            <span>Yêu cầu hỗ trợ</span>
        </a>
        <a href="<?php echo e(route('logout')); ?>" class="flex items-center space-x-2 text-gray-700 hover:text-black hover:bg-gray-50 px-5 py-3 rounded transition">
            <i class="fas fa-sign-out-alt"></i>
            <span>Đăng xuất</span>
        </a>
    </div>
</aside><?php /**PATH C:\Users\DELL\Downloads\cẩn thận\source\resources\views/client/profile/menu.blade.php ENDPATH**/ ?>