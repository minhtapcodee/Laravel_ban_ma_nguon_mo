

<?php $__env->startSection('title', 'Trang chủ'); ?>

<?php $__env->startSection('style'); ?>
<style>
    /* .user-avatar {
        border-radius: 80%;
    }
    .py-4{
        padding-top: 5rem !important;
    }
    @media (max-width: 768px) {
        .banner-img-wrapper {
            flex-direction: column !important;
        }
    }
    */


</style>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('css'); ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" />
    <style>
        @keyframes glow {
    0%, 100% {
        box-shadow: 0 0 10px rgba(255, 0, 0, 0.8), 0 0 20px rgba(255, 100, 0, 0.6);
        transform: translateX(0) scale(1);
    }
    25% {
        box-shadow: 0 0 15px rgba(255, 120, 0, 0.9), 0 0 25px rgba(255, 80, 0, 0.7);
        transform: translateX(-1px) scale(1.05);
    }
    50% {
        box-shadow: 0 0 20px rgba(255, 140, 0, 1), 0 0 30px rgba(255, 100, 0, 0.8);
        transform: translateX(1px) scale(1.1);
    }
    75% {
        box-shadow: 0 0 15px rgba(255, 120, 0, 0.9), 0 0 25px rgba(255, 80, 0, 0.7);
        transform: translateX(-1px) scale(1.05);
    }
}

.hot-badge {
    animation: glow 1.5s infinite ease-in-out;
        font-size: 0.75rem;
    padding: 0.25rem 0.75rem;
}
    .user-avatar {
        border-radius: 80%;
    }
    .py-4{
        padding-top: 5rem !important;
    }
    @media (max-width: 768px) {
        .banner-img-wrapper {
            flex-direction: column !important;
        }
    }
   img {
    transition: transform 0.5s ease-in-out;
}

    </style>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('content'); ?>

<!-- ✅ Banner chiếm toàn bộ width -->
<div class="w-full p-4 px-5 py-4 bg-white rounded-xl shadow">
    <div style="display: flex; flex-wrap: wrap; gap: 16px; width: 100%;">

        <!-- 🔄 Banner chuyển động (2/3 chiều ngang) -->
        <div style="flex: 2; min-width: 0;">
            <div class="swiper mySwiper banner-img" style="width: 100%; height: 415px; position: relative;  overflow: hidden;">
                <div class="swiper-wrapper" style="height: 100%;">
                    <div class="swiper-slide" style="display: flex; justify-content: center; align-items: center; background: #000;">
                        <img src=<?php echo e(asset('assets/img/banner5.png')); ?>

                             alt="Banner 1" style="width: 100%; height: 100%; object-fit: cover;" />
                    </div>
                    <div class="swiper-slide" style="display: flex; justify-content: center; align-items: center; background: #000;">
                        <img src=<?php echo e(asset('assets/img/banner2.png')); ?>

                             alt="Banner 2" style="width: 100%; height: 100%; object-fit: cover;" />
                    </div>
                    <div class="swiper-slide" style="display: flex; justify-content: center; align-items: center; background: #000;">
                      <img src=<?php echo e(asset('assets/img/banner3.png')); ?>

                             alt="Banner 3" style="width: 100%; height: 100%; object-fit: cover;" />
                    </div>
                </div>
                <div class="swiper-button-next" style="color: #fff;"></div>
                <div class="swiper-button-prev" style="color: #fff;"></div>
                <div class="swiper-pagination" style="bottom: 10px;"></div>
            </div>
        </div>

        <!-- 🖼 Banner tĩnh (1/3 chiều ngang) -->
        <div style="flex: 1; display: flex; flex-direction: column; gap: 5px;">
            <img src=<?php echo e(asset('assets/img/banner7.jpg')); ?>

                 alt="Banner tĩnh trên"
                 style="width: 100%; height: 205px; object-fit: cover; " />

             <img src=<?php echo e(asset('assets/img/banner6.png')); ?>

                 alt="Banner tĩnh dưới"
                 style="width: 100%; height: 205px; object-fit: cover; " />
        </div>

    </div>
</div>


<!-- ✅ Các phần còn lại giữ nguyên -->
<div class="mt-6 lg:block hidden" data-aos="fade-up">
    <div class="bg-white p-4 rounded-2xl shadow-md grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="group flex flex-col items-start space-y-2 hover:-translate-y-0.5 transition-transform" data-aos="fade-up" data-aos-delay="100">
            <div class="bg-gray-100 rounded-lg p-3">
                <i class="fas fa-robot text-gray-700 text-2xl group-hover:text-blue-600 transition-colors"></i>
            </div>
            <h3 class="text-gray-800 font-medium text-base group-hover:text-blue-600 transition-colors">
                THU NHẬP TỰ ĐỘNG
            </h3>
            <p class="text-gray-500 text-sm leading-snug">
                Upload code và kiếm thu nhập thụ động.
            </p>
        </div>

        <div class="group flex flex-col items-start space-y-2 hover:-translate-y-0.5 transition-transform" data-aos="fade-up" data-aos-delay="200">
            <div class="bg-gray-100 rounded-lg p-3">
                <i class="fas fa-headset text-gray-700 text-2xl group-hover:text-green-600 transition-colors"></i>
            </div>
            <h3 class="text-gray-800 font-medium text-base group-hover:text-green-600 transition-colors">
                HỖ TRỢ NHANH 24/7
            </h3>
            <p class="text-gray-500 text-sm leading-snug">
                Luôn sẵn sàng hỗ trợ mọi lúc.
            </p>
        </div>

        <div class="group flex flex-col items-start space-y-2 hover:-translate-y-0.5 transition-transform" data-aos="fade-up" data-aos-delay="300">
            <div class="bg-gray-100 rounded-lg p-3">
                <i class="fas fa-code text-gray-700 text-2xl group-hover:text-purple-600 transition-colors"></i>
            </div>
            <h3 class="text-gray-800 font-medium text-base group-hover:text-purple-600 transition-colors">
                MÃ NGUỒN ĐA DẠNG
            </h3>
            <p class="text-gray-500 text-sm leading-snug">
                Kho mã nguồn phong phú, phù hợp mọi nhu cầu.
            </p>
        </div>

        <div class="group flex flex-col items-start space-y-2 hover:-translate-y-0.5 transition-transform" data-aos="fade-up" data-aos-delay="400">
            <div class="bg-gray-100 rounded-lg p-3">
                <i class="fas fa-money-bill-wave text-gray-700 text-2xl group-hover:text-yellow-500 transition-colors"></i>
            </div>
            <h3 class="text-gray-800 font-medium text-base group-hover:text-yellow-500 transition-colors">
                GIAO DỊCH NHANH CHÓNG
            </h3>
            <p class="text-gray-500 text-sm leading-snug">
                Nạp & rút tiền an toàn, nhanh chóng.
            </p>
        </div>
    </div>
</div>

<div class="text-center mt-6 mb-6 lg:mt-8 lg:mb-8 xl:mt-12 xl:mb-12" data-aos="fade-right">
    <div class="relative inline-block">
        <!-- HOT Badge -->
        <div class="absolute -top-7 right-[-58px] px-4 py-1 bg-gradient-to-r from-red-500 to-orange-500 text-white text-sm font-bold rounded-full uppercase shadow-lg hot-badge"
            data-aos="zoom-in" data-aos-delay="100">
            🔥 HOT
        </div>

        <!-- Tiêu đề -->
        <div class="font-semibold text-lg lg:text-xl xl:text-2xl">
            TOP SOURCE CODE MỚI NHẤT
        </div>
    </div>

    <hr class="w-full text-gray-400 my-3" />
</div>



<div class="grid mb-10 grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-5">
    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="bg-white rounded-lg shadow-2xl overflow-hidden group" data-aos="zoom-in" data-aos-delay="100">
        <div class="relative group">
    <a href="<?php echo e(route('product.show', $product->id)); ?>" class="w-full block">
        <img src="<?php echo e($product->cover_image); ?>" 
             alt="<?php echo e($product->title); ?>" 
             class="w-full h-40 object-cover group-hover:scale-105 group-hover:shadow-xl group-hover:-translate-y-2 transition-all duration-300" />
    </a>
    <div class="w-full flex-row items-center absolute bottom-0 flex transition-all duration-300 group-hover:h-[2.3rem] h-0 overflow-hidden">
        <?php if(Auth::check()): ?>
            <?php
                $saved = Auth::user()->hasSavedProduct($product->id);
            ?>
            <form method="POST"
                  action="<?php echo e($saved ? route('api.product.remove', $product->id) : route('api.product.save', $product->id)); ?>"
                  submit-ajax="true" class="w-full">
                <?php echo csrf_field(); ?>
                <button class="<?php echo e($saved ? 'bg-red-500' : 'bg-blue-500'); ?> w-full h-[2.3rem] text-white text-xs cursor-pointer">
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
           class="bg-green-500 w-full h-[2.3rem] text-white text-xs cursor-pointer text-center flex items-center justify-center">
            Xem chi tiết
        </a>
    </div>
</div>
        <div class="p-4">
            <a href="/search?category=<?php echo e($product->category); ?>"
                class="mb-2 text-sm flex items-center text-blue-500 space-x-2">
                <i class="fa-solid fa-tag"></i>
                <span><?php echo e(App\Actions\Categorys::$list[$product->category]); ?></span>
            </a>
            <a href="<?php echo e(route('product.show', $product->id)); ?>" class="w-full">
                <div class="font-semibold text-sm overflow-hidden text-ellipsis line-clamp-2"><?php echo e($product->title); ?></div>
                <p class="font-semibold mt-1 text-red-700 text-base"><?php echo e(number_format($product->price, 0, ',', '.')); ?> đ</p>
                <div class="mt-2 flex flex-row items-center text-xs justify-between">
                    <div class="flex items-center">
                        <?php
                        $rating = $product->reviews;
                        ?>

                        <?php for($i = 1; $i <= 5; $i++): ?> <?php $starPercentage=min(max($rating - ($i - 1), 0), 1) * 100; ?>
                        <div class="relative w-4 h-4">
                            <i class="fa-solid fa-star text-gray-300 absolute inset-0"></i>
                            <div class="absolute inset-0 overflow-hidden">
                                <i class="fa-solid fa-star text-yellow-400 absolute inset-0"></i>
                            </div>
                        </div>
                        <?php endfor; ?>
                    </div>
                    <span><?php echo e($product->rating_count); ?> đánh giá</span>
                </div>
            </a>
            <hr class=" w-full mt-4 mb-3" />
            <a href="/store/<?php echo e($product->user->id); ?>">
                <div class="flex items-center w-full justify-between">
                    <div class="flex flex-row items-center space-x-1">
                     <img 
                        src="<?php echo e($product->user->avatar ? asset('storage/' . $product->user->avatar) : asset('assets/img/default.png')); ?>" 
                        width="20" 
                        height="20" 
                        alt="<?php echo e($product->user->fullname ?? 'Default User'); ?>'s Avatar" 
                        class="rounded-full user-avatar"
                    />
                        <span class="text-xs"><?php echo e($product->user->fullname); ?></span>
                    </div>
                    <div class="text-gray-400 text-xs"><i class="fas fa-download"></i> <?php echo e($product->downloads); ?></div>
                </div>
            </a>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="flex justify-center items-center mb-12" data-aos="fade-up">
    <div class="flex items-center text-sm space-x-1 p-2 bg-white rounded-lg">
        <a href="<?php echo e($products->previousPageUrl()); ?>"><button
                class="px-3 py-2 rounded-lg text-gray-500 hover:bg-gray-200"
                <?php echo e($products->onFirstPage() ? 'disabled' : ''); ?>>
                &lt;
            </button></a>

        <?php $__currentLoopData = $products->getUrlRange(1, $products->lastPage()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e($url); ?>"> <button
                class="px-4 py-2 <?php echo e($page == $products->currentPage() ? 'bg-blue-500 text-white font-bold' : 'text-gray-500 hover:bg-gray-200'); ?> rounded-lg">
                <?php echo e($page); ?>

            </button>
        </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <a href="<?php echo e($products->nextPageUrl()); ?>"> <button class="px-3 py-2 rounded-lg text-gray-500 hover:bg-gray-200"
                <?php echo e($products->hasMorePages() ? '' : 'disabled'); ?>>
                &gt;
            </button>
        </a>
    </div>
</div>
<!-- ✅ Danh mục sản phẩm -->
<div class="font-semibold text-lg lg:text-xl xl:text-2xl mb-4 text-center"data-aos="fade-right">
    DANH MỤC SẢN PHẨM
</div>
<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-6">
    <?php $__currentLoopData = App\Actions\Categorys::$list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="/search?category=<?php echo e($key); ?>"
           class="flex flex-col items-center justify-center p-4 rounded-lg bg-white shadow-md hover:shadow-xl hover:bg-gray-50 hover:scale-105 hover:-translate-y-2 transition-all duration-300"
           data-aos="fade-up" data-aos-delay="<?php echo e($loop->index * 100); ?>">
            <!-- Icon ảnh -->
            <div class="w-20 h-20 rounded-full bg-gray-100 flex items-center justify-center mb-2 group"
                 data-aos="zoom-in" data-aos-delay="<?php echo e($loop->index * 100 + 50); ?>">
                <img src="<?php echo e(App\Actions\Categorys::getImage($key)); ?>"
                     alt="<?php echo e($category); ?>"
                     class="w-full h-full object-cover rounded-full group-hover:brightness-110 group-hover:scale-110 transition-all duration-300">
            </div>
            <span><?php echo e($category); ?></span>
        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<div class="text-center mt-6 mb-6 lg:mt-8 lg:mb-6 xl:mt-12 xl:mb-8">
    <div class="flex justify-center space-x-6"> <!-- Thêm space-x-6 để tạo khoảng cách -->
        <!-- Banner 1: Fade từ trái vào -->
        <img src="<?php echo e(asset('assets/img/banner-domain1.jpg')); ?>" 
             alt="Banner Domain 1" 
             class="object-cover rounded-lg max-w-full" 
             data-aos="fade-right" 
             data-aos-duration="1200">

        <!-- Banner 2: Fade từ phải vào -->
        <img src="<?php echo e(asset('assets/img/banner-domain2.jpg')); ?>" 
             alt="Banner Domain 2" 
             class="object-cover rounded-lg max-w-full" 
             data-aos="fade-left" 
             data-aos-duration="1200">
    </div>
</div>
<div class="text-center mt-6 mb-6 lg:mt-8 lg:mb-8 xl:mt-12 xl:mb-12" data-aos="fade-right">
    <div class="relative inline-block">
        <!-- FREE Badge -->
        <div class="absolute -top-7 right-[-58px] px-4 py-1 bg-gradient-to-r from-green-500 to-teal-500 text-white text-sm font-bold rounded-full uppercase shadow-lg hot-badge"
            data-aos="zoom-in" data-aos-delay="100">
            🎁
        </div>

        <!-- Tiêu đề -->
        <div class="font-semibold text-lg lg:text-xl xl:text-2xl">
            TOP SOURCE CODE FREE
        </div>
    </div>

    <hr class="w-full text-gray-400 my-3" />
</div>

<div class="grid mb-10 grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-5">
    <?php $__currentLoopData = $topFreeProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="bg-white rounded-lg shadow-2xl overflow-hidden group" data-aos="zoom-in" data-aos-delay="100">
        <div class="relative group">
            <a href="<?php echo e(route('product.show', $product->id)); ?>" class="w-full block">
                <img src="<?php echo e($product->cover_image); ?>" 
                     alt="<?php echo e($product->title); ?>" 
                     class="w-full h-40 object-cover group-hover:scale-105 group-hover:shadow-xl group-hover:-translate-y-2 transition-all duration-300" />
            </a>
            <div class="w-full flex-row items-center absolute bottom-0 flex transition-all duration-300 group-hover:h-[2.3rem] h-0 overflow-hidden">
                <?php if(Auth::check()): ?>
                    <?php
                        $saved = Auth::user()->hasSavedProduct($product->id);
                    ?>
                    <form method="POST"
                          action="<?php echo e($saved ? route('api.product.remove', $product->id) : route('api.product.save', $product->id)); ?>"
                          submit-ajax="true" class="w-full">
                        <?php echo csrf_field(); ?>
                        <button class="<?php echo e($saved ? 'bg-red-500' : 'bg-blue-500'); ?> w-full h-[2.3rem] text-white text-xs cursor-pointer">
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
                   class="bg-green-500 w-full h-[2.3rem] text-white text-xs cursor-pointer text-center flex items-center justify-center">
                    Xem chi tiết
                </a>
            </div>
        </div>
        <div class="p-4">
            <a href="/search?category=<?php echo e($product->category); ?>"
                class="mb-2 text-sm flex items-center text-blue-500 space-x-2">
                <i class="fa-solid fa-tag"></i>
                <span><?php echo e(App\Actions\Categorys::$list[$product->category]); ?></span>
            </a>
            <a href="<?php echo e(route('product.show', $product->id)); ?>" class="w-full">
                <div class="font-semibold text-sm overflow-hidden text-ellipsis line-clamp-2"><?php echo e($product->title); ?></div>
                <p class="font-semibold mt-1 text-green-600 text-base">Miễn phí</p>
                <div class="mt-2 flex flex-row items-center text-xs justify-between">
                    <div class="flex items-center">
                        <?php
                        $rating = $product->reviews;
                        ?>

                        <?php for($i = 1; $i <= 5; $i++): ?> 
                            <?php 
                                $starPercentage = min(max($rating - ($i - 1), 0), 1) * 100; 
                            ?>
                            <div class="relative w-4 h-4">
                                <i class="fa-solid fa-star text-gray-300 absolute inset-0"></i>
                                <div class="absolute inset-0 overflow-hidden">
                                    <i class="fa-solid fa-star text-yellow-400 absolute inset-0"></i>
                                </div>
                            </div>
                        <?php endfor; ?>
                    </div>
                    <span><?php echo e($product->rating_count); ?> đánh giá</span>
                </div>
            </a>
            <hr class=" w-full mt-4 mb-3" />
            <a href="/store/<?php echo e($product->user->id); ?>">
                <div class="flex items-center w-full justify-between">
                    <div class="flex flex-row items-center space-x-1">
                        <img 
                            src="<?php echo e($product->user->avatar ? asset('storage/' . $product->user->avatar) : asset('assets/img/default.png')); ?>" 
                            width="20" 
                            height="20" 
                            alt="<?php echo e($product->user->fullname ?? 'Default User'); ?>'s Avatar" 
                            class="rounded-full user-avatar"
                        />
                        <span class="text-xs"><?php echo e($product->user->fullname); ?></span>
                    </div>
                    <div class="text-gray-400 text-xs"><i class="fas fa-download"></i> <?php echo e($product->downloads); ?></div>
                </div>
            </a>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="flex justify-center items-center mb-12" data-aos="fade-up">
    <div class="flex items-center text-sm space-x-1 p-2 bg-white rounded-lg">
        <a href="<?php echo e($topFreeProducts->previousPageUrl()); ?>"><button
                class="px-3 py-2 rounded-lg text-gray-500 hover:bg-gray-200"
                <?php echo e($topFreeProducts->onFirstPage() ? 'disabled' : ''); ?>>
                &lt;
            </button></a>

        <?php $__currentLoopData = $topFreeProducts->getUrlRange(1, $topFreeProducts->lastPage()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e($url); ?>"> <button
                class="px-4 py-2 <?php echo e($page == $topFreeProducts->currentPage() ? 'bg-blue-500 text-white font-bold' : 'text-gray-500 hover:bg-gray-200'); ?> rounded-lg">
                <?php echo e($page); ?>

            </button>
        </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <a href="<?php echo e($topFreeProducts->nextPageUrl()); ?>"> <button class="px-3 py-2 rounded-lg text-gray-500 hover:bg-gray-200"
                <?php echo e($topFreeProducts->hasMorePages() ? '' : 'disabled'); ?>>
                &gt;
            </button>
        </a>
    </div>
</div>


<div class="text-center mt-6 mb-6 lg:mt-8 lg:mb-6 xl:mt-12 xl:mb-8" data-aos="fade-right">
    <div class="relative inline-block">
        <!-- HOT Badge -->
        <span class="hot-badge absolute -top-7 right-[-58px] bg-gradient-to-r from-red-500 to-orange-500 text-white px-3 py-1 text-sm font-bold rounded-full shadow-lg flex items-center gap-1"
            data-aos="zoom-in" data-aos-delay="100">
            🔥 HOT
        </span>

        <!-- Tiêu đề -->
        <div class="font-semibold text-lg lg:text-xl xl:text-2xl">
            TIN TỨC - SỰ KIỆN
        </div>
    </div>

    <hr class="w-full text-gray-400 my-3" />
    <div class="text-gray-500 text-sm">
        Cập nhật ngay những tin tức, sự kiện mới nhất trong ngành IT từ đội ngũ chuyên nghiệp của Chúng tôi nhé!
    </div>
</div>


<div class="grid mb-10 grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-4 gap-5">
    <?php $__currentLoopData = App\Models\Post::latest()->take(4)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $news): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <a href="<?php echo e(route('news.post', $news->id)); ?>" class="bg-white rounded-lg shadow-md overflow-hidden group" data-aos="flip-up">
        <div class="relative group">
            <img src="<?php echo e(asset('storage/' . $news->thumbnail)); ?>" alt="<?php echo e($news->title); ?>" class="w-full h-40 object-cover group-hover:scale-105 group-hover:shadow-xl transition-all duration-300" />
            <?php if(!$news->thumbnail): ?>
                <img src="<?php echo e(asset('images/fallback.jpg')); ?>" alt="Fallback Image" class="w-full h-40 object-cover group-hover:scale-105 group-hover:shadow-xl transition-all duration-300" />
            <?php endif; ?>
        </div>
        <div class="p-4">
            <div class="font-semibold text-base overflow-hidden text-ellipsis line-clamp-2">
                <?php echo e($news->title); ?>

            </div>
            <p class="mt-1 text-gray-500 text-sm overflow-hidden text-ellipsis line-clamp-4">
                <?php echo e(Str::limit(strip_tags($news->content), 150)); ?>

            </p>
            <div class="mt-3 flex flex-row items-center text-gray-500 text-sm justify-between">
                <span class="flex items-center space-x-1">
                    <i class="fas fa-calendar-alt"></i>
                    <span><?php echo e($news->created_at->format('d-m-Y')); ?></span>
                </span>
                <span>Xem thêm</span>
            </div>
        </div>
    </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<?php if(!Auth::check()): ?>
<div class="w-full rounded-xl mb-12 sticky left-0 top-0 bg-cover bg-center bg-[#4080ff] overflow-hidden bg-[url('/assets/img/wave.svg')]" data-aos="fade-in">
    <div class="w-full flex justify-center items-center flex-col py-12 px-8">
        <div class="font-semibold text-white text-lg md:text-2xl">
            Đăng ký để cập nhật tin tức mới nhất từ chúng tôi
        </div>
        <p class="text-blue-300 text-sm md:text-base my-2">
            Để trải nghiệm những tính năng tuyệt vời mà Source code mang lại
        </p>
        <div class="flex items-center mt-4 md:mt-6 space-x-4">
            <a href="<?php echo e(route('login')); ?>" class="bg-white text-black text-base px-6 py-2 rounded-lg">Đăng nhập</a>
            <a href="<?php echo e(route('register')); ?>" class="bg-green-500 text-white text-base px-6 py-2 rounded-lg">Tạo tài khoản</a>
        </div>
    </div>
</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    var swiper = new Swiper(".mySwiper", {
        loop: true,
        autoplay: {
            delay: 2000,
            disableOnInteraction: false,
        },
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        // Tạm thời bỏ effect để kiểm tra
        // effect: "fade",
        speed: 1500
    });
});
</script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
AOS.init({
    duration: 1200,
    once: false,
    mirror: true
});

</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('client.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\DELL\Downloads\cẩn thận\source\resources\views/client/home/index.blade.php ENDPATH**/ ?>