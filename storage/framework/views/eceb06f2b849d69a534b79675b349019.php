<div
    id="sidebar"
    class="fixed  overflow-auto pb-12 lg:hidden transition-all duration-300 left-[-140rem] top-0 pt-[5rem] sm:w-[25rem] md:w-[22rem] w-[22rem] bg-white shadow-lg h-full z-[500]">
    <form class="flex items-center mt-3 px-5 border-b pb-5 " action="<?php echo e(route('search')); ?>" autocomplete="off">
        <select class="bg-white text-center text-sm border text-base py-3 px-1  focus:outline-none"
            name="category">
            <option value="all">Tất cả</option>
            <?php $__currentLoopData = \App\Actions\Categorys::$list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($key); ?>"><?php echo e($value); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <input type="text" name="keyword"
            class="bg-white text-sm border text-gray-700 py-3 px-2 w-full focus:outline-none"
            placeholder="Tìm kiếm source code" />

        <div class="relative">
            <button class="bg-green-500 text-white text-sm py-3 px-4  focus:outline-none" type="submit">
                <i class="fas fa-search"></i>
            </button>
        </div>
    </form>
    <ul class="px-3 py-2 space-y-3">
        <!-- Mục đơn -->
        <li>
            <a
                href="<?php echo e(route('home')); ?>"
                class="flex items-center space-x-2 p-2 rounded-md text-gray-700 hover:bg-gray-100 transition menu-icon">
                <span>Trang chủ</span>
            </a>
        </li>
        <li>
            <a
                href="<?php echo e(route('news.list')); ?>"
                class="flex items-center space-x-2 p-2 rounded-md text-gray-700 hover:bg-gray-100 transition menu-icon">
                <span>Tin tức</span>
            </a>
        </li>
        <li>
            <a
                href="<?php echo e(route('payment')); ?>"
                class="flex items-center space-x-2 p-2 rounded-md text-gray-700 hover:bg-gray-100 transition menu-icon">
                <span>Nạp tiền</span>
            </a>
        </li>
        <li>
            <a
                href="<?php echo e(route('profile.upload')); ?>"
                class="flex items-center space-x-2 p-2 rounded-md text-gray-700 hover:bg-gray-100 transition menu-icon">
                <span>Tải lên</span>
            </a>
        </li>

        <li>
            <button
                class="w-full flex items-center justify-between space-x-2 p-2 rounded-md text-gray-700 hover:bg-gray-100 transition dropdown-toggle menu-icon">
                <div class="flex space-x-2 items-center">
                    <span>Danh mục</span>
                </div>
                <i class="fas fa-chevron-right text-xs"></i>
            </button>
            <ul class="mt-1 hidden pl-2 space-y-1">

                <?php $__currentLoopData = App\Actions\Categorys::$list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chunk => $key): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li>
                    <a
                        href="/search?category=<?php echo e($chunk); ?>"
                        class="block p-2 rounded-md text-gray-600 hover:bg-gray-100 transition">
                        <?php echo e($key); ?>

                    </a>
                </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </li>
<li>
    <button
        class="w-full flex items-center justify-between space-x-2 p-2 rounded-md text-gray-700 hover:bg-gray-100 transition dropdown-toggle menu-icon">
        <div class="flex space-x-2 items-center">
            <span>Thể loại</span>
        </div>
        <i class="fas fa-chevron-right text-xs"></i>
    </button>
    <ul class="mt-1 hidden pl-2 space-y-1">
        <?php $__currentLoopData = App\Actions\Type::$list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <li>
            <a
                href="/search?type=<?php echo e($key); ?>"
                class="block p-2 rounded-md text-gray-600 hover:bg-gray-100 transition">
                <?php echo e($value); ?>

            </a>
        </li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
</li>

    </ul>
    </li>

    </ul>
</div><?php /**PATH C:\Users\DELL\Downloads\cẩn thận\source\resources\views/client/layouts/sidebar.blade.php ENDPATH**/ ?>