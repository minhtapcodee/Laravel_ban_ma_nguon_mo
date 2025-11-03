

<?php $__env->startSection('title', 'Mã nguồn đang bán'); ?>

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
        <li class="flex items-center">
            <a href="<?php echo e(route('profile.withdraw')); ?>" class="text-gray-700 hover:text-blue-500">Mã nguồn đang bán</a>
        </li>
    </ol>
</nav>
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-16">
    <?php echo $__env->make('client.profile.menu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <!-- NỘI DUNG CHÍNH -->
    <section class="md:col-span-3 space-y-6">

        <div class="bg-white border border-gray-200 rounded-md shadow-sm p-6">
            <div class="mb-5 font-semibold text-lg lg:text-xl">
                Mã nguồn đang bán
            </div>
            <div class="relative overflow-x-auto">
                <table id="example" class="w-full border-collapse">
                    <thead>
                        <tr class="bg-gray-200">
                            <th class="p-2 border">#ID</th>
                            <th class="p-2 border">Tiêu đề</th>
                            <th class="p-2 border">Thể loại</th>
                            <th class="p-2 border">Danh mục</th>
                            <th class="p-2 border">Lượt tải</th>
                            <th class="p-2 border">Lượt xem</th>
                            <th class="p-2 border">Đánh giá</th>
                            <th class="p-2 border">Trạng thái</th>
                            <th class="p-2 border">Thời gian</th>
                            <th class="p-2 border">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = App\Models\Product::where('UserID', Auth::user()->id)->where('downloads', '>', 0)
                        ->where('status','active')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td class="p-2 border"><?php echo e($product->id); ?></td>
                            <td class="p-2 border"><?php echo e($product->title); ?></td>
                            <td class="p-2 border"><?php echo e(App\Actions\Type::$list[$product->type]); ?></td>
                            <td class="p-2 border"><?php echo e(App\Actions\Categorys::$list[$product->category]); ?></td>
                            <td class="p-2 border"><?php echo e($product->downloads); ?></td>
                            <td class="p-2 border"><?php echo e($product->views); ?></td>
                            <td class="p-2 border">
                                <div class="flex flex-row items-center">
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
            (<?php echo e($product->rating_count); ?> đánh giá)
            </td>
            <td class="p-2 border"><?php
                    echo match($product->status) {
                        'active'  => 'Hoạt động',
                        'success' => 'Thành công',
                        'pending' => 'Chờ duyệt',
                        'cancel'  => 'Từ chối',
                        'lock'    => 'Tạm khóa',
                        default   => 'Không xác định',
                    };
                ?></td>
            <td class="p-2 border"><?php echo e($product->time_since_created); ?></td>
            <td class="p-2 border">
                <div class="flex items-center space-x-2">
                    <a href="/profile/product/<?php echo e($product->id); ?>/edit"
                        class="bg-blue-500/10 text-blue-500 px-3 py-2 rounded-lg ">
                        Chi tiết
                    </a>
                    <form method="POST" action="/api/profile/product/<?php echo e($product->id); ?>/delete" submit-ajax="true">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="bg-red-500/10 text-red-500 px-3 py-2 rounded-lg ">
                            Xóa
                        </button>
                    </form>

                </div>

            </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
            </table>

        </div>
</div>
</section>

</div>


<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script src="https://cdn.datatables.net/2.2.1/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.2.1/js/dataTables.tailwindcss.js"></script>
<script src="https://cdn.ckeditor.com/ckeditor5/38.1.0/classic/ckeditor.js"></script>
<script src=" /assets/js/menu.js"></script>

<script>
    $(document).ready(function() {
        var table = $("#example").DataTable();
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('client.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\DELL\Downloads\cẩn thận\source\resources\views/client/profile/product/sell.blade.php ENDPATH**/ ?>