

<?php $__env->startSection('title', 'Tin Tức'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mx-auto py-8">
    <div class="text-center font-semibold text-lg lg:text-xl xl:text-2xl">
        TIN TỨC - SỰ KIỆN
    </div>
    <hr class="w-full text-gray-400 my-4">

    <form action="<?php echo e(route('news.search')); ?>" method="GET" class="flex justify-center mb-6">
        <input type="text" name="query" class="px-4 py-2 border rounded-lg w-auto outline-0 lg:w-[34rem]" placeholder="Tìm kiếm bài viết..." value="<?php echo e(request('query')); ?>">
        <button type="submit" class="ml-2 px-4 py-2 bg-blue-500 text-white rounded-lg">Tìm kiếm</button>
    </form>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <a href="<?php echo e(route('news.post', $post->id)); ?>">
                <img src="<?php echo e(asset('storage/' . $post->thumbnail)); ?>" alt="<?php echo e($post->title); ?>" class="w-full h-40 object-cover">
                <div class="p-4">
                    <h2 class="font-semibold text-lg"><?php echo e($post->title); ?></h2>
                    <p class="text-gray-500 text-sm mt-1"><?php echo e($post->getTimeSinceJoinedAttribute()); ?></p>
                    <p class="text-gray-600 mt-2 line-clamp-3"><?php echo e(Str::limit(strip_tags($post->content), 150)); ?></p>
                    <span class="text-blue-500 mt-2 inline-block">Xem thêm</span>
                </div>
            </a>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <!-- Phân trang -->
    <div class="flex justify-center items-center text-sm space-x-1 p-4 mt-6">
        <?php if($posts->onFirstPage()): ?>
        <span class="px-3 py-2 text-gray-300">&lt;</span>
        <?php else: ?>
        <a href="<?php echo e($posts->previousPageUrl()); ?>" class="px-3 py-2 rounded-lg text-gray-500 hover:bg-gray-200">&lt;</a>
        <?php endif; ?>

        <?php for($i = 1; $i <= $posts->lastPage(); $i++): ?>
            <a href="<?php echo e($posts->url($i)); ?>" class="px-3 py-2 <?php echo e($i == $posts->currentPage() ? 'bg-blue-500 text-white font-bold' : 'text-gray-500 hover:bg-gray-200'); ?> rounded-lg">
                <?php echo e($i); ?>

            </a>
        <?php endfor; ?>

        <?php if($posts->hasMorePages()): ?>
        <a href="<?php echo e($posts->nextPageUrl()); ?>" class="px-3 py-2 rounded-lg text-gray-500 hover:bg-gray-200">&gt;</a>
        <?php else: ?>
        <span class="px-3 py-2 text-gray-300">&gt;</span>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('client.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\DELL\Downloads\cẩn thận\source\resources\views/client/news/list.blade.php ENDPATH**/ ?>