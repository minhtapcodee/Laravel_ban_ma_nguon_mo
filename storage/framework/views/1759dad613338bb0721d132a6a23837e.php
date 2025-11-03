<?php $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<hr class="border-0 h-px bg-gradient-to-r from-transparent via-gray-300 to-transparent my-3">


<div class="flex space-x-4 items-start w-full review-item">
    <img src="<?php echo e($review->user->avatar); ?>" alt="Avatar"
        class="w-12 h-12 rounded-full object-cover border border-gray-300">

    <div class="flex-1">
        <div class="flex justify-between items-center">
            <h3 class="font-semibold text-base text-gray-900"><?php echo e($review->user->fullname); ?></h3>
            <span class="text-gray-500 text-xs">
                <?php echo e(\Carbon\Carbon::parse($review->updated_at)->format('H:i d-m-Y')); ?>

            </span>
        </div>

        <div class="flex items-center mt-1 space-x-1 text-sm text-yellow-500">
            <?php
            $rating = $product->reviews;
            ?>

            <?php for($i = 1; $i <= 5; $i++): ?> <?php $starPercentage=min(max($rating - ($i - 1), 0), 1) * 100; 
            // 🎯 Tính phầntrăm màu cho mỗi sao 
            ?> <div class="relative w-4 h-4">

                
                <i class="fa-solid fa-star text-gray-300 absolute inset-0"></i>

                
                <div class="absolute inset-0 overflow-hidden" style="width: <?php echo e($starPercentage); ?>%;">
                    <i class="fa-solid fa-star text-yellow-400 absolute inset-0"></i>
                </div>
        </div>
        <?php endfor; ?></span>
    </div>

    <?php if(!empty($review->review_note)): ?>
    <p class="text-gray-700 mt-2 leading-relaxed text-sm">
        <?php echo e($review->review_note); ?>

    </p>
    <?php endif; ?>
</div>
</div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php /**PATH C:\Users\DELL\Downloads\cẩn thận\source\resources\views/client/product/reviews.blade.php ENDPATH**/ ?>