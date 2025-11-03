

<?php $__env->startSection('title', 'Giao dịch của tôi'); ?>

<?php $__env->startSection('content'); ?>
<!-- Breadcrumb -->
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
        <li class="flex items-center">
            <a href="<?php echo e(route('profile.orders')); ?>" class="text-gray-700 hover:text-blue-500">Giao dịch của tôi</a>
        </li>
    </ol>
</nav>

<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-16">
    <?php echo $__env->make('client.profile.menu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <!-- Nội dung chính -->
    <section class="md:col-span-3 space-y-6">
        <div class="bg-white border border-gray-200 rounded-md shadow-sm p-6">
            <div class="mb-5 font-semibold text-lg lg:text-xl">Đơn hàng đã mua</div>
            <div class="relative overflow-x-auto">
                <table id="example" class="display w-full text-nowrap border-collapse ">
                    <thead>
                        <tr class="bg-gray-200">
                            <th class="p-2 border">#ID</th>
                            <th class="p-2 border">Cửa hàng</th>
                            <th class="p-2 border">Sản phẩm</th>
                            <th class="p-2 border">Giá gốc</th>
                            <th class="p-2 border">Giảm giá</th>
                            <th class="p-2 border">Giá cuối</th>
                            <th class="p-2 border">Đánh giá</th>
                            <th class="p-2 border">Tải xuống</th>
                            <th class="p-2 border">Chi tiết</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = App\Models\Orders::where(["user_id" => Auth::user()->id])->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td class="p-2 border"><?php echo e($order->id); ?></td> 
                            <td class="p-2 border flex w-max">
                                    <div class="flex items-center space-x-2 cursor-pointer">
                                     <img 
    src="<?php echo e($order->getProductInfo->user->avatar ? asset('storage/' . $order->getProductInfo->user->avatar) : asset('assets/img/default.png')); ?>" 
    class="rounded-full h-[43px] w-[43px] object-cover" 
    height="43" width="43" 
/>

                                        <div class="flex flex-col">
                                            <div class="font-semibold text-black text-sm truncate">
                                                <?php echo e($order->getProductInfo->user->fullname); ?>

                                            </div>
                                        </div>
                                    </div>

                            </td>
                            <td class="p-2 border text-ellipsis overflow-hidden whitespace-nowrap">
                                <span><?php echo e($order->getProductInfo->title ?? 'Sản phẩm không tồn tại'); ?></span>
                            </td>
                            <td class="p-2 border text-ellipsis overflow-hidden whitespace-nowrap">
                                <?php echo e(number_format($order->original_price)); ?>

                            </td>
                            <td class="p-2 border text-ellipsis overflow-hidden whitespace-nowrap">
                                <?php echo e(number_format($order->discount_price)); ?> (<?php echo e($order->discount); ?>%)
                            </td>
                            <td class="p-2 border text-ellipsis overflow-hidden whitespace-nowrap">
                                <?php echo e(number_format($order->final_price)); ?>

                            </td>
                            <td class="p-2 border">
                                <?php if(!$order->is_reviewed): ?>
                                <button class="bg-green-500 text-white px-3 py-2 rounded reviewBtn"
                                    data-order-id="<?php echo e($order->id); ?>">
                                    Đánh giá
                                </button>
                                <?php else: ?>
                                <div class="flex flex-col">
                                    <div class="flex items-center space-x-1">
                                        <span class="font-semibold">Số sao:</span>
                                        <?php for($i = 1; $i <= 5; $i++): ?> <?php if($i <=$order->rating): ?>
                                            <i class="fa-solid fa-star text-yellow-500"></i>
                                            <?php else: ?>
                                            <i class="fa-regular fa-star text-gray-400"></i>
                                            <?php endif; ?>
                                            <?php endfor; ?>
                                    </div>
                                    <div class="text-sm">
                                        <span class="font-semibold">Nhận xét:</span> <?php echo e(empty($order->review_note) ? 'Không có':  $order->review_note); ?>

                                    </div>
                                </div>
                                <?php endif; ?>
                            </td>
                            <td class="p-2 border">
                                <a href="<?php echo e($order->download_path); ?>" class="bg-blue-500 text-white px-3 py-2 rounded"
                                    target="_blank">
                                    Tải xuống
                                </a>
                            </td>
                            <td class="p-2 border">
                                <a href="/product/<?php echo e($order->getProductInfo->id); ?>"
                                    class="text-blue-500 bg-blue-500/20 px-3 py-2 rounded" target="_blank">
                                    Xem trực tiếp
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<!-- Modal gửi đánh giá -->
<div id="reviewModal"
    class="fixed inset-0 z-[1000] flex items-center justify-center bg-black bg-opacity-50 hidden px-6 transition-opacity duration-300 modal-app">
    <form method="POST" action=""
        class="bg-white p-6 rounded-xl shadow-2xl w-full lg:w-[500px] transform translate-y-10 scale-90 opacity-0 transition-all duration-300"
        submit-ajax="true">
        <?php echo csrf_field(); ?>
        <div class="flex justify-between items-center border-b pb-3">
            <h2 class="text-xl font-semibold text-gray-800">Đánh giá sản phẩm</h2>
            <span class="closeModal text-gray-500 hover:text-gray-700 transition text-xl cursor-pointer">&times;</span>
        </div>
        <div class="mt-3">
            <label class="block text-gray-700 mb-1">Chọn số sao đánh giá:</label>
            <div class="rating-stars text-2xl">
                <i class="fa-thin fa-star cursor-pointer" data-rating="1"></i>
                <i class="fa-thin fa-star cursor-pointer" data-rating="2"></i>
                <i class="fa-thin fa-star cursor-pointer" data-rating="3"></i>
                <i class="fa-thin fa-star cursor-pointer" data-rating="4"></i>
                <i class="fa-thin fa-star cursor-pointer" data-rating="5"></i>
            </div>
            <!-- Input ẩn lưu giá trị rating -->
            <input type="hidden" name="rating" id="rating" value="0" required>
        </div>
        <div class="mt-3">
            <label class="block text-gray-700 mb-1">Nhận xét:</label>
            <textarea name="note" rows="4"
                class="w-full border rounded p-2 focus:ring-2 focus:ring-green-500 outline-0" ></textarea>
        </div>
        <div class="mt-4 flex justify-end space-x-2">
            <span
                class="closeModal px-4 py-2 bg-gray-400 text-white rounded hover:bg-gray-500 transition cursor-pointer">Đóng</span>
            <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded transition">Gửi
                đánh giá</button>
        </div>
    </form>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script src=" /assets/js/menu.js"></script>
<script src="https://cdn.datatables.net/2.2.1/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.2.1/js/dataTables.tailwindcss.js"></script>
<script>
$(document).ready(function() {
    // Khởi tạo DataTable
    var table = $("#example").DataTable();

    // Xử lý hover cho rating stars: di chuột vào icon thay đổi thành solid và tô màu vàng
    $('.rating-stars i').on('mouseenter', function() {
        var rating = $(this).data('rating');
        $('.rating-stars i').each(function() {
            if ($(this).data('rating') <= rating) {
                $(this).removeClass('fa-thin').addClass('fa-solid text-yellow-500');
            } else {
                $(this).removeClass('fa-solid text-yellow-500').addClass('fa-thin');
            }
        });
    });

    // Khi di chuột ra khỏi khu vực rating, hiển thị lại trạng thái dựa trên giá trị đã chọn
    $('.rating-stars').on('mouseleave', function() {
        var selectedRating = $('#rating').val();
        $('.rating-stars i').each(function() {
            if ($(this).data('rating') <= selectedRating) {
                $(this).removeClass('fa-regular').addClass('fa-solid text-yellow-500');
            } else {
                $(this).removeClass('fa-solid text-yellow-500').addClass('fa-regular');
            }
        });
    });

    // Lưu giá trị rating khi click vào icon
    $('.rating-stars i').on('click', function() {
        var rating = $(this).data('rating');
        $('#rating').val(rating);
    });

    // Mở modal đánh giá khi nhấn nút "Đánh giá"
    $(document).on("click",".reviewBtn", function(e) {  
        e.preventDefault();
        var orderId = $(this).data('order-id');
        // Cập nhật action của form trong modal, ví dụ: /api/order/{orderId}/review
        var formAction = '/api/profile/orders/' + orderId + '/review';
        $('#reviewModal form').attr('action', formAction);

        var $modal = $('#reviewModal');
        if (!$modal.hasClass("active")) {
            $modal.removeClass("hidden").addClass("active");
            setTimeout(function() {
                $modal.find("form").removeClass("scale-90 opacity-0").addClass(
                    "scale-100 opacity-100");
            }, 10);
        }
    });

    // Đóng modal khi nhấn nút closeModal
    $(".closeModal").on("click", function() {
        closeModal($(this).closest(".modal-app"));
    });

    // Đóng modal khi click ra ngoài nội dung modal
    $(document).on("click", function(e) {
        if (!$(e.target).closest(".modal-app form, .closeModal, .reviewBtn, .rating-stars").length) {
            closeModal($(".modal-app.active"));
        }
    });

    // Hàm đóng modal
    function closeModal($modal) {
        if ($modal.length) {
            $modal.find("form").removeClass("scale-100 opacity-100").addClass("scale-90 opacity-0");
            setTimeout(function() {
                $modal.addClass("hidden").removeClass("active");
            }, 300);
        }
    }
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('client.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\DELL\Downloads\cẩn thận\source\resources\views/client/profile/orders.blade.php ENDPATH**/ ?>