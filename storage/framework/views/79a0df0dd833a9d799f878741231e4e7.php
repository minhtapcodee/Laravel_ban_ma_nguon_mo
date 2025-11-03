

<?php $__env->startSection('title', 'Hồ sơ'); ?>

<?php $__env->startSection('content'); ?>

<nav class="bg-white px-6 shadow py-4 my-4 rounded-lg">
    <ol class="list-none p-0 inline-flex text-base">
        <li class="flex items-center">
            <a href="#" class="text-blue-500"><i class="fa-solid fa-house"></i></a>
            <span class="mx-2">/</span>
        </li>
        <li class="flex items-center">
            <a href="<?php echo e(route('profile')); ?>" class="text-blue-500">Hồ sơ</a>
            <span class="mx-2">/</span>
        </li>
    </ol>
</nav>
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-16">
    <?php echo $__env->make('client.profile.menu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <!-- NỘI DUNG CHÍNH -->
    <section class="md:col-span-3 space-y-6">
        <div id="tabProfile" class="bg-white border border-gray-200 rounded-md shadow-sm p-6 space-y-6">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold text-gray-800">Thông tin tài khoản</h2>
                <button id="editBtn"
                    class="px-4 py-2 bg-blue-500 text-white text-sm font-medium rounded hover:opacity-90 transition">
                    Sửa thông tin
                </button>
                <button id="saveBtn"
                    class="hidden px-4 py-2 bg-green-500 text-white text-sm font-medium rounded hover:opacity-90 transition">
                    Cập nhật
                </button>
            </div>
            <input type="file" id="avatarInput" class="hidden" accept="image/*">

<div class="flex items-center space-x-4">
    <!-- Khung Avatar -->
    <div class="w-24 h-24 rounded-full overflow-hidden border relative group" id="avatarDisplay">
        <img 
            id="avatarImage"
            src="<?php echo e(Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : asset('assets/img/default.png')); ?>" 
            alt="Avatar" 
            class="object-cover w-full h-full">

        <!-- Spinner Loading -->
        <div id="loadingSpinner" class="absolute inset-0 flex items-center justify-center bg-black/50 hidden">
            <div class="w-8 h-8 border-4 border-t-transparent border-white rounded-full animate-spin"></div>
        </div>

        <!-- Icon Camera -->
        <div 
            class="absolute bg-black/30 h-[32px] w-full bottom-0 flex items-center justify-center cursor-pointer opacity-0 group-hover:opacity-100 transition"
            id="camera">
            <i class="fa-duotone fa-solid fa-camera text-white text-base"></i>
        </div>
    </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Email</label>
                    <p class="text-gray-800" id="emailDisplay"><?php echo e(Auth::user()->email); ?></p>
                    <input type="email" id="emailInput"
                        class="hidden w-full rounded text-base border px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 ">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Số điện thoại</label>
                    <p class="text-gray-800" id="phoneDisplay"><?php echo e(Auth::user()->phone); ?></p>
                    <input type="text" id="phoneInput"
                        class="hidden w-full rounded text-base border px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 ">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Code đã bán</label>
                    <div class="text-gray-800"><?php echo e(Auth::user()->product_sell); ?></div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Tổng giao dịch</label>
                    <div class="text-gray-800"><?php echo e(number_format(Auth::user()->transaction, 0, ',', '.')); ?> đ</div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Code tải lên</label>
                    <div class="text-gray-800"><?php echo e(Auth::user()->product_upload); ?></div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Thu nhập</label>
                    <div class="text-gray-800"><?php echo e(number_format(Auth::user()->income, 0, ',', '.')); ?> đ</div>
                </div>
            </div>

        </div>

       <div id="tabSecurity" class="bg-white border border-gray-200 rounded-md shadow-sm p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-800">
                    Bảo mật &amp; Mật khẩu
                </h2>
                <button id="editSecurityButton"

                    class="px-4 py-2 border border-blue-500 text-blue-500 text-sm font-medium rounded hover:bg-blue-500 hover:text-white transition">
                    Đổi mật khẩu
                </button>
            </div>
            <p class="text-gray-600 text-sm">
                Kiểm tra cài đặt bảo mật, xác thực 2 bước (2FA), quản lý đăng nhập
                trên các thiết bị.
            </p>
        </div>
        <div
            id="tabEditSecurity"
            class="hidden bg-white mt-6 border border-gray-200 rounded-md shadow-sm p-6 space-y-4">
            <form
                id="changePasswordForm"
                action="/api/profile/change-password"
                method="POST"
                class="space-y-6">
                <?php echo csrf_field(); ?>

                <!-- Container Flex cho các trường -->
                <div class="flex flex-wrap -mx-2">
                    <!-- Trường Mật khẩu hiện tại -->
                    <div class="w-full md:w-1/3 px-2 lg:mb-0 mb-4">
                        <label
                            for="currentPassword"
                            class="block text-sm font-semibold text-gray-600 mb-1">
                            Mật khẩu hiện tại
                        </label>
                        <input
                            type="password"
                            id="currentPassword"
                            name="current_password"
                            required
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />
                    </div>

                    <!-- Trường Mật khẩu mới -->
                    <div class="w-full md:w-1/3 px-2 lg:mb-0 mb-4">
                        <label
                            for="newPassword"
                            class="block text-sm font-semibold text-gray-600 mb-1">
                            Mật khẩu mới
                        </label>
                        <input
                            type="password"
                            id="newPassword"
                            name="new_password"
                            required
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />
                    </div>

                    <!-- Trường Xác nhận mật khẩu mới -->
                    <div class="w-full md:w-1/3 px-2 lg:mb-0 mb-4">
                        <label
                            for="confirmPassword"
                            class="block text-sm font-semibold text-gray-600 mb-1">
                            Xác nhận mật khẩu mới
                        </label>
                        <input
                            type="password"
                            id="confirmPassword"
                            name="confirm_password"
                            required
                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />
                    </div>
                </div>

                <!-- Nút Hành động -->
                <div class="flex justify-end space-x-4">
                    <button
                        type="button"
                        id="cancelEditSecurity"
                        class="px-4 py-2 border border-gray-500 text-gray-700 text-sm font-medium rounded hover:bg-gray-100 transition">
                        Hủy
                    </button>
                    <button
                        type="submit"
                        class="px-4 py-2 bg-green-500 text-white text-sm font-medium rounded transition">
                        Lưu thay đổi
                    </button>
                </div>
            </form>
        </div>

    </section>

</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script src="/assets/js/profile.js?v=<?php echo e(time()); ?>"></script>
<script src="/assets/js/menu.js"></script>
<script>
const userProfile = new UserProfile("<?php echo e(App\Models\Setting::first()->client_id); ?>");
</script>
<script>
document.getElementById('changePasswordForm').addEventListener('submit', async function(e) {
    e.preventDefault(); // Ngăn form submit mặc định (GET)

    let formData = new FormData(this);

    try {
        const response = await fetch('/api/profile/change-password', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
            },
            body: formData
        });

        const result = await response.json();

        if (response.ok && result.status === 'success') {
            alert(result.message);
            document.getElementById('tabEditSecurity').classList.add('hidden');
            document.getElementById('tabSecurity').classList.remove('hidden');
        } else {
            alert(result.message || 'Có lỗi xảy ra!');
        }
    } catch (error) {
        alert('Lỗi hệ thống, vui lòng thử lại!');
    }
});

// Nút Hủy
document.getElementById('cancelEditSecurity').addEventListener('click', function() {
    document.getElementById('tabEditSecurity').classList.add('hidden');
    document.getElementById('tabSecurity').classList.remove('hidden');
});

// Nút Đổi mật khẩu
document.getElementById('editSecurityButton').addEventListener('click', function() {
    document.getElementById('tabSecurity').classList.add('hidden');
    document.getElementById('tabEditSecurity').classList.remove('hidden');
});
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('client.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\DELL\Downloads\cẩn thận\source\resources\views/client/profile/info.blade.php ENDPATH**/ ?>