    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

    <div class="bg-white rounded-lg shadow-md overflow-hidden group">
        <div class="relative group">
            <a href="<?php echo e(route('product.show', $product->id)); ?>" class="w-full">
                <img src="<?php echo e($product->cover_image); ?>" alt="<?php echo e($product->title); ?>" class="w-full h-40 object-cover" />
            </a>
            <div
                class="w-full flex-row items-center absolute bottom-0 flex transition-all duration-300 group-hover:h-[2.3rem] h-0 overflow-hidden">
                <?php if(Auth::check()): ?>
                <?php
                $saved = Auth::user()->hasSavedProduct($product->id);
                ?>

                <form method="POST"
                    action="<?php echo e($saved ? route('api.product.remove', $product->id) : route('api.product.save', $product->id)); ?>"
                    submit-ajax="true" class="w-full">
                    <?php echo csrf_field(); ?>
                    <button class=" <?php echo e($saved ? 'bg-red-500' : 'bg-blue-500'); ?> w-full h-[2.3rem] text-white text-xs cursor-pointer">
                        <?php echo e($saved ? 'Bỏ lưu' : 'Lưu code'); ?>

                    </button>
                </form>
                <?php else: ?>
                <a href="<?php echo e(route('login')); ?>"
                    class="bg-gray-500 w-full h-[2.3rem] text-white text-xs cursor-pointer rounded flex items-center justify-center">
                    Đăng nhập để sử dụng
                </a>
                <?php endif; ?>
                <a href="<?php echo e(route('product.show', $product->id)); ?>"
                    class="bg-green-500 w-full h-[2.3rem] text-white text-xs cursor-pointer text-center flex items-center justify-center">Xem
                    chi tiết</a>
            </div>
        </div>
        <div class="p-4">
            <a href="/search?category=<?php echo e($product->category); ?>" class="mb-2 text-sm flex items-center text-blue-500 space-x-2">
                <i class="fa-solid fa-tag"></i>
                <span><?php echo e(App\Actions\Categorys::$list[$product->category]); ?></span>
            </a>
            <a href="<?php echo e(route('product.show', $product->id)); ?>" class="w-full">

                <div class="font-semibold text-sm overflow-hidden text-ellipsis line-clamp-2"><?php echo e($product->title); ?>

                </div>
                <p class="font-semibold mt-1 text-red-700 text-base"><?php echo e(number_format($product->price, 0, ',', '.')); ?> đ
                </p>
                <div class="mt-2 flex flex-row items-center text-xs justify-between">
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
                <span><?php echo e($product->rating_count); ?> đánh giá</span>
        </div>
        </a>
        <hr class="w-full mt-4 mb-3" />
        <a href="/store/<?php echo e($product->user->id); ?>">
            <div class="flex items-center w-full justify-between">
                <div class="flex flex-row items-center space-x-1">
                    <img src="<?php echo e($product->user->avatar); ?>" width="20" height="20" />
                    <span class="text-xs"><?php echo e($product->user->fullname); ?></span>
                </div>
                <div class="text-gray-400 text-xs"><i class="fas fa-download"></i> <?php echo e($product->downloads); ?></div>
            </div>
        </a>
    </div>
    </a>
    </div>

    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php /**PATH C:\Users\DELL\Downloads\cẩn thận\source\resources\views/client/store/partials/product.blade.php ENDPATH**/ ?>