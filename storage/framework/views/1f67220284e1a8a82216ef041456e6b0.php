

<?php $__env->startSection('title', 'Tìm kiếm'); ?>

<?php $__env->startSection('content'); ?>
<div class="grid lg:grid-cols-8 mt-6 gap-4 mb-12">
    <div class="col-span-8 lg:col-span-2">
        <div class="bg-white shadow rounded-lg mb-5">
            <div
                class="py-3 px-3 w-full items-center flex justify-center font-semibold text-white rounded-t-lg bg-blue-500">
                Code mới nhất
            </div>
            <div class="py-3 px-3">
                <div class="flex flex-col space-y-3">
                    <?php $__currentLoopData = $latestProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('product.show', $product->id)); ?>">
                        <div class="bg-white px-3 py-2 rounded-lg border border-gray-300 flex flex-col">
                            <div class="flex flex-row items-center">
                                <div class="w-[7rem]">
                                    <img src="<?php echo e(asset($product->cover_image)); ?>" alt="<?php echo e($product->title); ?>"
                                        class="w-full h-15 rounded-lg object-cover" />
                                </div>
                                <div class="flex flex-col ml-3 w-full">
                                    <div class="text-sm overflow-hidden text-ellipsis line-clamp-2">
                                        <?php echo e($product->title); ?>

                                    </div>
                                    <div class="flex items-center justify-between mt-5 w-full">
                                        <p class="font-semibold text-red-700 text-sm">
                                            <?php echo e(number_format($product->price, 0, ',', '.')); ?> đ
                                        </p>
                                        <div class="flex items-center text-gray-500 space-x-1 text-sm">
                                            <span><?php echo e($product->views); ?></span>
                                            <i class="fas fa-eye texr-xs"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex text-sm w-full items-center justify-between py-2">
                                <a href="/search?category=<?php echo e($product->category); ?>" class="text-sm flex items-center text-blue-500 space-x-2">
                                    <i class="fa-solid fa-tag"></i>
                                    <span><?php echo e(App\Actions\Categorys::$list[$product->category]); ?></span>
                                </a>
                                <div class="flex items-center">
                                    <?php
                                    $rating = $product->reviews;
                                    ?>

                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                        <?php
                                        $starPercentage=min(max($rating - ($i - 1), 0), 1) * 100;
                                        // 🎯 Tính phần trăm màu cho mỗi sao
                                        ?>
                                        <div class="relative w-4 h-4">
                                        
                                        <i class="fa-solid fa-star text-gray-300 absolute inset-0"></i>

                                        
                                        <div class="absolute inset-0 overflow-hidden" style="width: <?php echo e($starPercentage); ?>%;">
                                            <i class="fa-solid fa-star text-yellow-400 absolute inset-0"></i>
                                        </div>
                                </div>
                                <?php endfor; ?>
                            </div>
                        </div>
                </div>
                </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>


</div>
<div class="col-span-8 lg:col-span-6">
    <!-- Bộ lọc sản phẩm -->
    <div class="py-3 px-5 bg-white shadow rounded-lg">
        <div class="flex flex-col gap-4 md:flex-row md:flex-wrap md:items-center">
            <!-- Từ khóa -->
            <div class="flex flex-col w-full md:mx-1 md:flex-row md:items-center md:w-auto">
                <label for="keyword" class="mr-2 text-black mb-2 md:mb-0">Từ khóa:</label>
                <input type="text" id="keyword" placeholder="Nhập từ khóa..." value="<?php echo e($more['keyword']); ?>"
                    class="bg-gray-100 text-black rounded p-2 outline-0 w-full md:w-64">
            </div>

            <!-- Sắp xếp theo ngày đăng -->
            <div class="flex flex-col w-full md:mx-1 md:flex-row md:items-center md:w-auto">
                <label for="sort_by" class="mr-2 text-black mb-2 md:mb-0">Sắp xếp:</label>
                <select id="sort_by" class="bg-[#f0f0f0] text-black rounded p-2 outline-0 w-full md:w-auto">
                    <option value="all" selected>Tất cả</option>
                    <option value="newest">Mới nhất</option>
                    <option value="oldest">Cũ nhất</option>
                </select>
            </div>

            <!-- Sắp xếp theo tên -->
            <div class="flex flex-col w-full md:mx-1 md:flex-row md:items-center md:w-auto">
                <label for="sort_name" class="mr-2 text-black mb-2 md:mb-0">Theo tên:</label>
                <select id="sort_name" class="bg-[#f0f0f0] text-black rounded p-2 outline-0 w-full md:w-auto">
                    <option value="all" selected>Tất cả</option>
                    <option value="asc">Từ A-Z</option>
                    <option value="desc">Từ Z-A</option>
                </select>
            </div>

            <!-- Sắp xếp theo lượt xem -->
            <div class="flex flex-col w-full md:mx-1 md:flex-row md:items-center md:w-auto">
                <label for="view_sort" class="mr-2 text-black mb-2 md:mb-0">Lượt xem:</label>
                <select id="view_sort" class="bg-[#f0f0f0] text-black rounded p-2 outline-0 w-full md:w-auto">
                    <option value="all" selected>Tất cả</option>
                    <option value="most_view">Nhiều lượt xem</option>
                    <option value="least_view">Ít lượt xem</option>
                </select>
            </div>

            <!-- Sắp xếp theo giá -->
            <div class="flex flex-col w-full md:mx-1 md:flex-row md:items-center md:w-auto">
                <label for="price" class="mr-2 text-black mb-2 md:mb-0">Giá:</label>
                <select id="price" class="bg-[#f0f0f0] text-black rounded p-2 outline-0 w-full md:w-auto">
                    <option value="all" selected>Tất cả</option>
                    <option value="low-to-high">Thấp đến cao</option>
                    <option value="high-to-low">Cao đến thấp</option>
                </select>
            </div>

            <!-- Lọc theo Danh mục (render qua Blade) -->
            <div class="flex flex-col w-full md:mx-1 md:flex-row md:items-center md:w-auto">
                <label for="type" class="mr-2 text-black mb-2 md:mb-0">Thể loại:</label>
                <select id="type" class="bg-[#f0f0f0] text-black rounded p-2 outline-0 w-full md:w-auto">
                    <option value="all">Tất cả</option>
                    <?php $__currentLoopData = \App\Actions\Type::$list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($key); ?>" <?php if($more['type']==$key): ?> selected <?php endif; ?>><?php echo e($value); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="flex flex-col w-full md:mx-1 md:flex-row md:items-center md:w-auto">
                <label for="category" class="mr-2 text-black mb-2 md:mb-0">Danh mục:</label>
                <select id="category" class="bg-[#f0f0f0] text-black rounded p-2 outline-0 w-full md:w-auto">
                    <option value="all">Tất cả</option>
                    <?php $__currentLoopData = \App\Actions\Categorys::$list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($key); ?>" <?php if($more['category']==$key): ?> selected <?php endif; ?>><?php echo e($value); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <!-- Nút Áp dụng -->
            <div class="flex w-full md:w-auto">
                <button id="applyFilters" class="bg-green-500 text-white px-4 py-2 rounded w-full md:w-auto">Áp
                    dụng</button>
            </div>
        </div>
    </div>

    <!-- Danh sách sản phẩm -->
    <div class="product-grid grid mb-10 grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5 mt-6">
        <?php echo $__env->make('client.store.partials.product', ['products' => $products], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
    <div class="pagination-container">
        <?php echo $products->links(); ?>

        <!-- Đảm bảo gọi phân trang từ controller -->
    </div>
    <!-- (Có thể có phần phân trang tại đây) -->
</div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>
    $(document).ready(function() {
        // Thiết lập CSRF token cho tất cả các yêu cầu AJAX
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Xử lý sự kiện nhấn nút "Áp dụng" để filter danh sách sản phẩm
        $('#applyFilters').on('click', function(e) {
            e.preventDefault();

            // Lấy giá trị từ các input/select trong bộ lọc
            var filters = {
                keyword: $('#keyword').val(),
                sort_by: $('#sort_by').val(),
                sort_name: $('#sort_name').val(),
                view_sort: $('#view_sort').val(),
                price: $('#price').val(),
                category: $('#category').val(),
                type: $('#type').val(),
            };

            // Gửi AJAX request đến endpoint filter
            $.ajax({
                url: '/api/search/filter', // Endpoint đã định nghĩa trong routes/api.php
                method: 'GET',
                data: filters,
                success: function(response) {
                    if (response.status === 'success') {
                        // Cập nhật lại danh sách sản phẩm
                        $('.product-grid').html(response.html);
                        // Cập nhật lại phân trang
                        $('.pagination-container').html(response.pagination);
                    }
                },
                error: function() {
                    alert('Có lỗi xảy ra khi tải danh sách sản phẩm.');
                }
            });
        });
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('client.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\DELL\Downloads\cẩn thận\source\resources\views/client/search/index.blade.php ENDPATH**/ ?>