<?php
$setting = App\Models\Setting::first();
?>
<footer class="bg-black border-t border-gray-200">
    <div class="px-3 my-3 d:py-8 md:px-12 lg:px-26 xl:px-36">
        <div class="grid grid-cols-1 py-8 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Cột 1: Logo & Giới thiệu -->
            <div>
                <h2 class="text-blue-500 text-2xl font-bold">
                    
                    <img src="<?php echo e(asset('assets/img/logo1.png')); ?>" alt="Site Logo" class="h-25 w-25 mix-multiply">
                    <span>Source House</span>
                  
                </h2>
                <p class="mt-2 text-white text-sm">
                    <?php echo e($setting->site_description ?? 'Nền tảng giao dịch code an toàn, nhanh chóng và tiện lợi.'); ?>

                </p>
            </div>

            <!-- Cột 2: Hướng Dẫn & Chính Sách -->
            <div>
                <h3 class="text-white font-semibold text-lg">Hướng Dẫn</h3>
                <ul class="mt-3 space-y-2 text-white text-sm">
                    <li><a href="#" class="hover:text-blue-400 transition">Tìm kiếm code</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">Hướng Dẫn Đăng Bán Code</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">Hướng Dẫn Làm Nhiệm Vụ</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">Hướng Dẫn Nạp, Rút Tiền</a></li>
                </ul>
                <h3 class="text-white font-semibold text-lg mt-5">Chính Sách</h3>
                <ul class="mt-3 space-y-2 text-white text-sm">
                    <li><a href="#" class="hover:text-blue-400 transition">Chính Sách Bảo Mật</a></li>
                </ul>
            </div>

            <!-- Cột 3: Dịch Vụ Website -->
            <div>
                <h3 class="text-white font-semibold text-lg">Dịch Vụ Website</h3>
                <ul class="mt-3 space-y-2 text-white text-sm">
                    <li><a href="#" class="hover:text-blue-400 transition">Thiết Kế Website Thời Trang</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">Thiết Kế Web Doanh Nghiệp</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">Thiết Kế Web Bất Động Sản</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">Thiết Kế Web TMĐT</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">Thiết Kế Web Giá Rẻ</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">Thiết Kế Web Đẹp</a></li>
                    <li><a href="#" class="hover:text-blue-400 transition">Thiết Kế Web Bán Hàng</a></li>
                </ul>
            </div>

            <!-- Cột 4: Liên hệ & Thời gian làm việc -->
            <div>
                <h3 class="text-white font-semibold text-lg">Liên hệ & Hỗ trợ</h3>
                <p class="mt-3 text-white text-sm">📍 <?php echo e($setting->site_company ?? 'Chưa cập nhập'); ?></p>
                <p class="mt-1 text-white text-sm">📧 <?php echo e($setting->contact_email ?? 'Chưa cập nhập'); ?></p>
                <p class="mt-1 text-white text-sm">📞 <?php echo e($setting->contact_phone ?? 'Chưa cập nhập'); ?></p>
                <div class="flex space-x-3 mt-3">
                    <?php if($setting->facebook_link): ?> <a href="<?php echo e($setting->facebook_link); ?>"
                        class="hover:text-blue-400 transition">Facebook</a> <?php endif; ?>
                    <?php if($setting->zalo_link): ?> <a href="<?php echo e($setting->zalo_link); ?>"
                        class="hover:text-blue-400 transition">Zalo</a> <?php endif; ?>
                    <?php if($setting->telegram_link): ?> <a href="<?php echo e($setting->telegram_link); ?>"
                        class="hover:text-blue-400 transition">Telegram</a> <?php endif; ?>
                </div>
                <h3 class="text-white font-semibold text-lg mt-5">Thời Gian Làm Việc</h3>
                <p class="mt-3 text-white text-sm">🕒 <?php echo e($setting->site_time ?? 'Chưa cập nhập'); ?></p>
            </div>
        </div>
    </div>

    <!-- Bản quyền -->
    <div class="py-3 border-t border-gray-200 bg-blue-800">
        <div class="px-3 md:px-12 text-white lg:px-26 xl:px-36 text-center text-sm">
            &copy; <?php echo e(date('Y')); ?>

            <span class="text-green-300 font-bold">ANHMINH .</span> All rights reserved.
        </div>
    </div>
</footer><?php /**PATH C:\Users\DELL\Downloads\cẩn thận\source\resources\views/client/layouts/footer.blade.php ENDPATH**/ ?>