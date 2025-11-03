

<?php $__env->startSection('title', $news->title); ?>

<?php $__env->startSection('css'); ?>
<style>
    .content-post p {
        margin-top: 20px;
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<div class="mt-5 w-full">
    <nav class="bg-white px-6 shadow py-4 my-4 rounded-lg">
        <ol class="list-none p-0 inline-flex text-sm">
            <li class="flex items-center">
                <a href="#" class="text-blue-500"><i class="fa-solid fa-house"></i></a>
                <span class="mx-2">/</span>
            </li>
            <li class="flex items-center">
                <a href="#" class="text-blue-500">Tin tức</a>
                <span class="mx-2">/</span>
            </li>
            <li class="flex items-center">
                <a href="#" class="text-gray-700 hover:text-blue-500"><?php echo e($news->title); ?></a>
            </li>
        </ol>
    </nav>
    <div class="grid grid-cols-8 mt-5 gap-4">
        <div class="col-span-8 lg:col-span-6">
            <div class="bg-white px-5 py-5 rounded-2xl mb-6">
                <div class="font-semibold text-xl lg:text-2xl xl:text-3xl">
                    <?php echo e($news->title); ?>

                </div>
               <img src="<?php echo e($news->thumbnail ? asset('storage/' . $news->thumbnail) : asset('images/fallback.jpg')); ?>" alt="<?php echo e($news->title); ?>" class="mt-5 aspect-[16/9] w-full rounded-lg">
                <div class="py-2 mb-3 content-post">
                    <?php echo $news->content; ?>

                </div>
            </div>
        </div>
        <div class="col-span-8 lg:col-span-2">
            <div class="bg-white mt-6 shadow rounded-lg">
                <div class="py-3 px-3 w-full items-center flex justify-center font-semibold text-white rounded-t-lg bg-red-500">
                    Bài biết mới nhất
                </div>
                <div class="p-4 space-y-3">
                    <?php $__currentLoopData = App\Models\Post::latest()->take(10)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $news): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                    <div class="border-b pb-3 last:border-b-0">
                        <a href="<?php echo e(route('news.post', $news->id)); ?>">
                            <div class="block font-medium text-gray-900 hover:text-red-500 line-clamp-2">
                                🔥 <?php echo e($news->title); ?>

                            </div>
                            <div class="text-sm text-gray-500 flex items-center space-x-3 mt-1">
                                <span>📅 <?php echo e($news->created_at->format('m/Y')); ?></span>
                            </div>
                        </a>
                    </div>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
    </div>
</div>


<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('client.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\DELL\Downloads\cẩn thận\source\resources\views/client/news/post.blade.php ENDPATH**/ ?>