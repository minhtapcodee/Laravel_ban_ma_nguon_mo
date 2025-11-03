<div class="fixed w-full top-0 z-[1000] h-[5rem] lg:h-[8.5rem]">
    <div class="w-full h-[5rem]" style="background-color: rgb(3 29 70);">
        <div class="px-3 lg:px-26 flex items-center h-full justify-between">
           <div class="flex items-center space-x-3">
    <!-- Nút menu (mobile) -->
    <button id="toggle-menu" class="bg-none border-none lg:hidden block bg-white px-4 py-2 rounded-lg">
        <i class="fa-regular fa-bars"></i>
    </button>

    <!-- Logo + Tiêu đề -->
    <a href="/" class="flex items-center text-white text-xl font-semibold space-x-2">
        <?php
            $setting = App\Models\Setting::first();
        ?>

        <!-- Logo hình tròn -->
        <?php if($setting && $setting->site_logo): ?>
            <img src="<?php echo e(asset($setting->site_logo)); ?>" alt="Site Logo"
                class="w-10 h-10 rounded-full object-cover">
        <?php else: ?>
            <img src="<?php echo e(asset('assets/img/logo1.png')); ?>" alt="Default Logo"
                class="h-[70px] w-[70px] rounded-full object-cover">
        <?php endif; ?>

       <span id="sourceHouse" class="website-name font-serif text-4xl font-extrabold bg-gradient-to-r from-blue-500 via-purple-500 to-pink-500 text-transparent bg-clip-text animate-gradient bg-[length:200%_auto] tracking-wide drop-shadow-lg">
    Source House
</span>
    </a>
</div>

            <div class="hidden lg:flex items-center space-x-3">
                <div class="relative group rounded-lg px-3 py-2" style="background-color: rgb(10, 50, 100);">
                    <div class="flex flex-col items-center space-y-1 justify-center">
                        <i class="fa-solid fa-headset text-xs text-white"></i>
                        <span class="text-white font-semibold text-sm">Liên Hệ</span>
                    </div>
                    <div
                        class="hidden z-[20] shadow-lg group-hover:block absolute top-[60px] h-auto border text-base bg-white border-white rounded-lg min-w-[12rem] after:block after:w-[12px] after:h-[12px] after:absolute after:z-[-1] after:top-[-11px] after:left-1/4 after:transform after:-translate-x-1/2 after:translate-y-1/2 after:rotate-[-135deg] after:bg-white after:rounded-tl-[4px] after:border-b-white after:border-t-white after:border after:border-l-white after:border-r-white transform translate-x-[-15%] before:content-[''] before:absolute before:top-[-33px] before:p-5 before:w-full w-max px-3">
                        <ul class="flex flex-col space-y-2 text-sm">
                            <li>
                                <a href="https://web.facebook.com/anh.minh.179311" target="_blank" class="flex flex-row px-6 rounded-lg hover:bg-gray-200 py-3 space-x-3">
                                    <div>
                                        <img src="/assets/img/messager.png" width="20" height="20" />
                                    </div>
                                    <div class="flex flex-col">
                                        <div class="text-black font-semibold">
                                            Liên Hệ Facebook
                                        </div>
                                    </div>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none"
                                        viewBox="0 0 16 16"
                                        class="opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                        <path fill="#0E59F0" fill-rule="evenodd"
                                            d="M11.875 8.667 8.77 11.77l.943.943L14.428 8 9.714 3.285l-.943.943 3.105 3.105H1.666v1.334z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                </a>
                            </li>
                            <li>
                                <a href="#" class="flex flex-row px-6 rounded-lg hover:bg-gray-200 py-3 space-x-3">
                                    <div>
                                        <img src="/assets/img/zalo.png" width="20" height="20" />
                                    </div>
                                    <div class="flex flex-col">
                                        <div class="text-black font-semibold">Liên Hệ Zalo</div>
                                    </div>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none"
                                        viewBox="0 0 16 16"
                                        class="opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                        <path fill="#0E59F0" fill-rule="evenodd"
                                            d="M11.875 8.667 8.77 11.77l.943.943L14.428 8 9.714 3.285l-.943.943 3.105 3.105H1.666v1.334z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <form class="flex items-center bg-white rounded-md" action="<?php echo e(route('search')); ?>" autocomplete="off">
                    <select
                        class="bg-white text-center text-base border-none text-base py-3 px-2 rounded-l-md focus:outline-none"
                        name="category">
                        <option value="all">Tất cả</option>
                        <?php $__currentLoopData = \App\Actions\Categorys::$list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($key); ?>"><?php echo e($value); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <input type="text" name="keyword"
                        class="bg-white text-base border-none text-gray-700 py-3 px-3 w-full focus:outline-none"
                        placeholder="Tìm kiếm source code" />

                    <div class="relative">
                        <button class="bg-green-500 text-white py-3 px-6 rounded-r-md focus:outline-none" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
            </div>
            <div class="hidden md:flex items-center space-x-2">
                <?php if(!Auth::check()): ?>
                <a href="<?php echo e(route('login')); ?>" class="bg-white text-black text-base px-4 py-2 rounded-lg">Đăng nhập</a>
                <a href="<?php echo e(route('register')); ?>" class="bg-green-500 text-white text-base px-4 py-2 rounded-lg">Tạo tài
                    khoản</a>
                <?php else: ?>
                <div class="relative dropdown-container">
                    <div
                        class="dropdown-btn flex items-center space-x-2 py-2 rounded-lg px-3 cursor-pointer" style="background-color: rgb(10, 50, 100);">
                        <img 
    src="<?php echo e(Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : asset('assets/img/default.png')); ?>" 
    class="rounded-full h-[43px] w-[43px] object-cover" 
    height="43" width="43" 
/>

<div class="flex items-center space-x-3">
    <div class="flex flex-col space-y-1">
        <div class="font-semibold text-white text-sm">
            <?php echo e(Auth::user()->fullname); ?>

        </div>
                                <div class="flex items-center space-x-1">
                                    <span class="font-semibold text-blue-200 text-xs">
                                        Số dư:
                                    </span>
                                    <span
                                        class="font-semibold text-yellow-300 text-xs"><?php echo e(number_format(Auth::user()->balance, 0, ',', '.')); ?>đ
                                    </span>
                                </div>

                            </div>
                            <i class="fa-regular fa-angle-down text-white"></i>
                        </div>
                    </div>
                    <div
                        class="dropdown-menu absolute right-0 z-[20] mt-2 w-48 bg-white border border-gray-200 rounded-lg shadow-lg hidden">
                        <ul class="py-2 text-base text-gray-700 px-2">

        <?php if(Auth::check() && Auth::user()->role === 'admin'): ?>
            <li>
                <a href="<?php echo e(route('admin')); ?>" class="flex flex-row px-2 py-2 space-x-3 text-blue-600 font-semibold">Trang quản trị</a>
            </li>
        <?php endif; ?>
                            <li>
                                <a href="<?php echo e(route('profile')); ?>" class="flex flex-row px-2 py-2 space-x-3">Hồ sơ</a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('payment')); ?>" class="flex flex-row px-2 py-2 space-x-3">Nạp tiền</a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('profile.orders')); ?>" class="flex flex-row px-2 py-2 space-x-3">Code đã
                                    mua</a>
                            </li>
     
                            <li>
                                <hr class="w-full" />
                            </li>
                            <li>
                                <a href="<?php echo e(route('logout')); ?>" class="flex flex-row px-2 py-2 space-x-3">Đăng xuất</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <div class="flex md:hidden items-center space-x-3">
                <div class="relative dropdown-container">
                    <button
                        class="dropdown-btn bg-white text-black text-base px-4 py-2 rounded-lg flex items-center gap-2">
                        Tài khoản <i class="fa-regular fa-angle-down"></i>
                    </button>
                    <div
                        class="dropdown-menu absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-lg shadow-lg hidden">
                        <ul class="py-2 text-base text-gray-700 px-2">
                            <?php if(!Auth::check()): ?>
                            <li>
                                <a href="<?php echo e(route('login')); ?>" class="flex flex-row px-2 py-2 space-x-3">Đăng nhập</a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('register')); ?>" class="flex flex-row px-2 py-2 space-x-3">Tạo tài
                                    khoản</a>
                            </li>
                            <?php else: ?>
                            <li>
                                <a href="<?php echo e(route('profile')); ?>" class="flex flex-row px-2 py-2 space-x-3">Hồ sơ</a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('payment')); ?>" class="flex flex-row px-2 py-2 space-x-3">Nạp tiền</a>
                            </li>
                            <li>
                                <a href="<?php echo e(route('profile.orders')); ?>" class="flex flex-row px-2 py-2 space-x-3">Code đã
                                    mua</a>
                            </li>

                            <li>
                                <hr class="w-full" />
                            </li>
                            <li>
                                <a href="<?php echo e(route('logout')); ?>" class="flex flex-row px-2 py-2 space-x-3">Đăng xuất</a>
                            </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="hidden lg:block w-full bg-white border-b border-gray-300 h-[3.5rem]">
        <div class="px-3 md:px-12 lg:px-26 xl:px-36 flex items-center h-full justify-between">
            <ul class="flex items-center space-x-12">
                <li>
                    <a href="<?php echo e(route('home')); ?>" class="flex items-center space-x-2 text-blue-500 hover:text-blue-500">
                        <i class="fa-duotone fa-solid fa-house"></i>
                        <span>Trang chủ</span></a>
                </li>
                <li class="relative group">
                    <a href="#" class="flex items-center space-x-2 text-gray-600 hover:text-blue-500">
                        <i class="fa-duotone fa-solid fa-table-layout"></i>
                        <span>Ngôn ngữ</span>
                        <i class="fa-regular fa-angle-right"></i>
                    </a>
                    <div
                        class="hidden group-hover:block absolute top-[40px] h-auto border text-base bg-white border-gray-300 rounded-lg min-w-[12rem] after:block after:w-[12px] after:h-[12px] after:absolute after:z-[-1] after:top-[-11px] after:left-1/4 after:transform after:-translate-x-1/2 after:translate-y-1/2 after:rotate-[-135deg] after:bg-white after:rounded-tl-[4px] after:border-b-gray-300 after:border-t-white after:border after:border-l-white after:border-r-gray-300 transform translate-x-[-2%] before:content-[''] before:absolute before:top-[-33px] before:p-5 before:w-full w-max px-3">
                        <div class="font-semibold text-gray-600 ml-3">
                            Tất cả danh mục
                        </div>
                        <div class="grid mt-2 grid-cols-2 w-full gap-4 w-full">

                            <?php
                            $chunks = array_chunk(App\Actions\Categorys::$list, 6);
                            ?>

                            <?php $__currentLoopData = $chunks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chunk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <ul class="flex flex-col space-y-2 text-sm">
                                <?php $__currentLoopData = $chunk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=> $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li>
                                    <a href="/search?category=<?php echo e($key); ?>"
                                        class="flex flex-row px-6 rounded-lg hover:bg-gray-200 py-2 space-x-3">
                                        <div class="flex flex-col">
                                            <div class="text-black"><?php echo e($category); ?></div>
                                        </div>
                                    </a>
                                </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        </div>
                    </div>
                </li>
                <li class="relative group">
    <a href="#" class="flex items-center space-x-2 text-gray-600 hover:text-blue-500">
        <i class="fa-duotone fa-solid fa-layer-group"></i>
        <span>Thể loại</span>
        <i class="fa-regular fa-angle-right"></i>
    </a>
    <div
        class="hidden group-hover:block absolute top-[40px] h-auto border text-base bg-white border-gray-300 rounded-lg min-w-[12rem] after:block after:w-[12px] after:h-[12px] after:absolute after:z-[-1] after:top-[-11px] after:left-1/4 after:transform after:-translate-x-1/2 after:translate-y-1/2 after:rotate-[-135deg] after:bg-white after:rounded-tl-[4px] after:border-b-gray-300 after:border-t-white after:border after:border-l-white after:border-r-gray-300 transform translate-x-[-2%] before:content-[''] before:absolute before:top-[-33px] before:p-5 before:w-full w-max px-3">
        <div class="font-semibold text-gray-600 ml-3">
            Tất cả thể loại
        </div>
        <div class="grid mt-2 grid-cols-2 w-full gap-4 w-full">
            <?php
            $typeChunks = array_chunk(App\Actions\Type::$list, 4);
            ?>
            <?php $__currentLoopData = $typeChunks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chunk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <ul class="flex flex-col space-y-2 text-sm">
                <?php $__currentLoopData = $chunk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li>
                    <a href="/search?type=<?php echo e($key); ?>"
                        class="flex flex-row px-6 rounded-lg hover:bg-gray-200 py-2 space-x-3">
                        <div class="flex flex-col">
                            <div class="text-black"><?php echo e($type); ?></div>
                        </div>
                    </a>
                </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</li>

                <li class="relative group">
                    <a href="<?php echo e(route('news.list')); ?>"
                        class="flex items-center space-x-2 text-gray-600 hover:text-blue-500">
                        <i class="fa-duotone fa-solid fa-newspaper"></i>
                        <span>Bài viết</span>
                    </a>
                </li>
            </ul>
            <ul class="flex items-center space-x-12">
                <li>
                    <a href="<?php echo e(route('payment')); ?>"
                        class="flex items-center space-x-2 text-gray-600 hover:text-blue-500">
                        <i class="fa-duotone fa-regular fa-money-bill"></i>
                        <span>Nạp tiền</span></a>
                </li>
                <li>
                    <a href="<?php echo e(route('profile.upload')); ?>"
                        class="flex items-center space-x-2 text-gray-600 hover:text-blue-500">
                        <i class="fa-duotone fa-solid fa-cloud-arrow-up"></i>
                        <span>Tải lên</span></a>
                </li>
            </ul>
        </div>
    </div>
</div> 
<?php $__env->startSection('style'); ?>
<link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">

<?php $__env->stopSection(); ?>
<?php /**PATH C:\Users\DELL\Downloads\cẩn thận\source\resources\views/client/layouts/navbar.blade.php ENDPATH**/ ?>