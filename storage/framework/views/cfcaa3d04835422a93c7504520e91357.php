

<?php $__env->startSection('title', $product->title); ?>

<?php $__env->startSection('content'); ?>

<div class="grid mt-5 grid-cols-8 gap-4 mb-12">
    <!-- Phần sản phẩm -->
    <div class="col-span-8 lg:col-span-6">
        <!-- Khối thông tin sản phẩm -->
        <div class="py-6 px-4 bg-white shadow rounded-lg">
            <div class="grid grid-cols-8 gap-5">
                <!-- Slider hình ảnh sản phẩm -->
                <div class="col-span-8 lg:col-span-3">
                    <div class="swiper mySwiper2 border rounded-lg">
                        <div id="lightgallery" class="swiper-wrapper">
                            <!-- Ảnh chính -->
                            <div class="swiper-slide swiper-slide-1" data-src="<?php echo e(asset($product->cover_image)); ?>">
                                <img data-responsive="<?php echo e(asset($product->cover_image)); ?> 375, <?php echo e(asset($product->cover_image)); ?> 480, <?php echo e(asset($product->cover_image)); ?> 800"
                                    src="<?php echo e(asset($product->cover_image)); ?>" alt="<?php echo e($product->title); ?>"
                                    title="<?php echo e($product->title); ?>" />
                            </div>
                            <!-- Các ảnh phụ nếu có -->
                            <?php if(is_array($product->extra_images) && count($product->extra_images)): ?>
                            <?php $__currentLoopData = $product->extra_images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $extra): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="swiper-slide swiper-slide-1" data-src="<?php echo e(asset($extra)); ?>">
                                <img data-responsive="<?php echo e(asset($extra)); ?> 375, <?php echo e(asset($extra)); ?> 480, <?php echo e(asset($extra)); ?> 800"
                                    src="<?php echo e(asset($extra)); ?>" alt="<?php echo e($product->title); ?>"
                                    title="<?php echo e($product->title); ?>" />
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php endif; ?>
                        </div>
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                    </div>
                    <!-- Slider thumbnail -->
                    
                    <div class="flex justify-center w-full mt-3">
                        <a href="<?php echo e($product->demo); ?>" target="_blank"
                            class="bg-red-500 text-white px-4 py-3 rounded-lg text-sm" title="Xem thực tế"
                            data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="Xem thực tế">
                            <i class="fas fa-tv mr-1"></i> Xem Live Demo
                        </a>
                    </div>
                </div>
                <!-- Thông tin sản phẩm -->
                <div class="col-span-8 lg:col-span-5">
                    <div class="text-3xl font-semibold">
                        <?php echo e($product->title); ?>

                    </div>
                    <div class="flex flex-row items-center mt-3 justify-between">
                        <span class="text-base text-gray-500 flex items-center space-x-2">
                            <i class="far fa-calendar-alt"></i>
                            <span><?php echo e($product->created_at->format('d/m/Y')); ?></span>
                        </span>
                        <span class="text-base text-black flex items-center space-x-2">
                            <span>(<?php echo e($product->rating_count); ?> đánh giá)</span>
                            <div class="flex items-center">
                                <?php
                                $rating = $product->reviews;
                                ?>

                                <?php for($i = 1; $i <= 5; $i++): ?> <?php $starPercentage=min(max($rating - ($i - 1), 0), 1) *
                                    100; // 🎯 Tính phần trăm màu cho mỗi sao ?> <div class="relative w-6 h-6">
                                    
                                    <i class="fa-solid fa-star text-gray-300 absolute inset-0"></i>

                                    
                                    <div class="absolute inset-0 overflow-hidden"
                                        style="width: <?php echo e($starPercentage); ?>%;">
                                        <i class="fa-solid fa-star text-yellow-400 absolute inset-0"></i>
                                    </div>
                            </div>
                            <?php endfor; ?>

                            <span class="text-gray-500 ml-2 text-xs">(<?php echo e(number_format($rating, 1)); ?> sao)</span>
                    </div>

                    </span>
                </div>
                <div class="flex flex-row items-center mt-4 justify-between">
                    <div
                        class="flex flex-col md:flex-row items-start md:items-center space-y-1 md:space-y-0 md:space-x-5">
                        <div class="font-semibold text-2xl text-red-500">
                            <?php echo e(number_format($product->price, 0, ',', '.')); ?>đ
                        </div>
                    </div>
                    <div class="flex items-center space-x-2 text-base text-gray-500">
                        <div class="flex items-center space-x-1">
                            <span><?php echo e($product->downloads); ?></span>
                            <i class="fas fa-download"></i>
                        </div>
                        <div class="flex items-center space-x-1">
                            <span><?php echo e($product->views); ?></span>
                            <i class="fas fa-eye"></i>
                        </div>
                    </div>
                </div>
                <div class="mt-4 flex items-center space-x-4">
                    <div class="text-black text-sm lg:text-base">
                        Giảm giá:<span data-sales2="0">0 %</span>
                    </div>
                    <div class="text-black text-sm lg:text-base">
                        Giá phải trả: <?php echo e(number_format($product->price, 0, ',', '.')); ?>đ
                    </div>
                </div>
                <div class="flex flex-col space-y-3 mt-2">
                    <div class="flex items-center space-x-2">
                        <span>Thể loại:</span>
                        <a href="/search?type=<?php echo e($product->type); ?>"
                            class="text-red-500"><?php echo e(App\Actions\Type::$list[$product->type]); ?>

                        </a>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span>Danh mục:</span>
                        <a href="/search?category=<?php echo e($product->category); ?>"
                            class="text-blue-500"><?php echo e(App\Actions\Categorys::$list[$product->category]); ?></a>
                    </div>
                    <div class="flex items-center space-x-8 text-red-500">
                        <button class="flex items-center space-x-1" data-modal="#copyrightModal">
                            <i class="fas fa-exclamation-triangle"></i>
                            <span>Báo vi phạm bản quyền</span>
                        </button>
                        <button class="flex items-center space-x-1" data-modal="#bugModal">
                            <i class="fas fa-bug"></i>
                            <span>Báo code bị lỗi</span>
                        </button>
                    </div>
                </div>
                <div class="mt-4 px-4 py-3 border border-gray-300 rounded-lg">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <div class="col-span-1">
                            <div class="flex flex-row items-center space-x-3">
                                <a href="/store/<?php echo e($product->user->id); ?>">
                                    <img 
    src="<?php echo e($product->user && $product->user->avatar ? asset('storage/' . $product->user->avatar) : asset('assets/img/default.png')); ?>" 
    class="rounded-full h-[43px] w-[43px] object-cover" 
    height="63" width="63" 
/>

                                </a>
                                <div class="flex flex-col items-start space-y-2">
                                    <a href="/store/<?php echo e($product->user->id); ?>">
                                        <span class="text-base font-semibold"><?php echo e($product->user->fullname); ?></span></a>
                                    <div>
                                        <?php if(auth()->check()): ?>

                                        <?php
                                        $authUser = auth()->user();
                                        $isFollowing = $authUser && in_array($product->user->id,
                                        $authUser->following ?? []);
                                        ?>

                                        <form method="POST"
                                            action="/api/store/<?php echo e($product->user->id); ?>/<?php echo e(auth()->user()->isFollowing($product->user->id) ? 'unfollow' : 'follow'); ?>"
                                            submit-ajax="true">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit"
                                                class="border <?php echo e($isFollowing ? 'border-red-500 text-red-500 hover:bg-red-500 hover:text-white' : 'border-blue-500 text-blue-500 hover:bg-blue-500 hover:text-white'); ?> px-6 text-sm py-1.5 rounded-md">
                                                <?php echo e($isFollowing ? 'Bỏ theo dõi' : 'Theo dõi'); ?>

                                            </button>
                                        </form>
                                        <?php else: ?>
                                        <a href="<?php echo e(route('login')); ?>"
                                            class="bg-green-500 text-white text-base px-4 py-2 rounded-lg">Đăng
                                            nhập</a>

                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-span-1 border-t border-gray-300 py-4 md:py-0 md:border-none">
                            <div class="grid grid-cols-2 gap-0">
                                <div class="col-span-1 md:border-l px-3">
                                    <div
                                        class="flex flex-col items-center justify-center md:text-sm lg:text-base text-xs">
                                        <div class="text-gray-500">
                                            <i class="text-center fas fa-laptop-code"></i>
                                        </div>
                                        <div class="text-center text-gray-500">Source code</div>
                                        <div class="text-center text-blue-500"><?php echo e($product->user->product_upload); ?>

                                        </div>
                                    </div>
                                </div>
                                <div class="col-span-1">
                                    <div
                                        class="flex flex-col border-l pl-3 items-center justify-center md:text-sm lg:text-base text-xs">
                                        <div class="text-center text-gray-500">
                                            <i class="far fa-newspaper"></i>
                                        </div>
                                        <div class="text-center text-gray-500">Theo dõi</div>
                                        <div class="text-center text-blue-500"><?php echo e($product->user->follow_total); ?>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <form class="mt-4 flex items-center" method="POST" id="add-voucher" action="/api/voucher/check">
                    <?php echo csrf_field(); ?>
                    <input class="px-4 py-3 w-full bg-gray-200 outline-0 placeholder:text-gray-400"
                        placeholder="Nhập mã giảm giá" type="text" name="code" />
                    <button class="bg-blue-500 text-white py-3 px-5 w-2/3 lg:w-1/3 " type="submit">Áp dụng</button>
                </form>
                <div class="mt-4 flex-col space-y-3">
                    <button class="w-full py-3.5 rounded font-semibold bg-blue-500 text-white"
                        data-modal="#BuyModal">Mua ngay</button>
                    <?php if(Auth::check()): ?>
                    <?php
                    $saved = Auth::user()->hasSavedProduct($product->id);
                    ?>

                    <form method="POST"
                        action="<?php echo e($saved ? route('api.product.remove', $product->id) : route('api.product.save', $product->id)); ?>"
                        submit-ajax="true">
                        <?php echo csrf_field(); ?>

                        <?php if($saved): ?>
                        <button class="w-full py-3.5 rounded font-semibold bg-red-500 border text-white">
                            Xóa khỏi danh sách lưu
                        </button>
                        <?php else: ?>
                        <button class="w-full py-3.5 rounded font-semibold border-red-500 border text-red-500">
                            Lưu code
                        </button>
                        <?php endif; ?>
                    </form>
                    <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>"
                        class="w-full py-3.5 rounded font-semibold border-blue-500 border text-blue-500">
                        Đăng nhập để sử dụng
                    </a>
                    <?php endif; ?>


                </div>
            </div>
        </div>
    </div>
    <!-- Tab chi tiết sản phẩm -->
    <div class="py-6 px-4 bg-white shadow rounded-lg my-3">
        <div class="tabs">
            <ul class="flex flex-wrap space-x-4 mb-4 justify-start">
                <li class="tab cursor-pointer text-base hover:text-blue-500 text-blue-500">Mô tả</li>
                <li class="tab cursor-pointer text-base text-gray-400 hover:text-blue-500">Hướng dẫn cài đặt</li>
                <li class="tab cursor-pointer text-base text-gray-400 hover:text-blue-500">Hình ảnh demo</li>
                <li class="tab cursor-pointer text-base text-gray-400 hover:text-blue-500">Đánh giá</li>
            </ul>
            <div class="tab-content">
                <!-- Tab Mô tả -->
                <div class="content active">
                    <p>
                        <?php echo $product->detailed_description; ?>

                    </p>
                </div>
               
                <div class="content">
                    <h2 class="text-xl">Hướng Dẫn Cài Đặt:</h2>
                    <p><?php echo $product->installation_guide; ?></p>
                </div>
                <!-- Tab Hình ảnh Demo -->
                <div class="content">
                    <h2 class="text-xl mb-3">Hình Ảnh Demo:</h2>
                    <p>
                        <?php if(is_array($product->extra_images) && count($product->extra_images)): ?>
                        <?php $__currentLoopData = $product->extra_images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $extra): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <img src="<?php echo e(asset($extra)); ?>" alt="<?php echo e($product->title); ?>" class="w-full rounded-lg mb-3" />
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php else: ?>
                        Chưa có hình ảnh demo.
                        <?php endif; ?>
                    </p>
                </div>
                <!-- Tab Đánh giá -->
                <div class="content">
                    <div class="p-5 bg-white rounded-3xl border border-gray-200 space-y-8">
                        <?php if($reviews->count() > 0): ?>
                        <div id="review-container">
                            <?php echo $__env->make('client.product.reviews', ['reviews' => $reviews], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                        </div>
                        <div class="mt-6 flex justify-center">
                            <button id="load-more-reviews" data-page="2"
                                class="px-4 py-1.5 text-xs rounded-full border border-gray-300 text-gray-700 hover:bg-gray-100 transition">
                                Xem thêm đánh giá
                            </button>
                        </div>
                        <?php else: ?>
                        <p class="text-center text-gray-600 text-base">🚫 Chưa có đánh giá nào.</p>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<div class="col-span-8 lg:col-span-2">
    <div class="bg-white shadow rounded-lg mb-5">
        <div
            class="py-3 px-3 w-full items-center flex justify-center font-semibold text-white rounded-t-lg bg-green-500">
            Top tìm kiếm
        </div>
        <div class="py-3 px-3">
            <div class="grid grid-cols-[repeat(auto-fit,minmax(120px,1fr))] gap-2">
                <?php $__currentLoopData = App\Models\Keyword::getTopSearchKeywords(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="/search?keyword=<?php echo e(urlencode($key->keyword)); ?>"
                    class="px-3 py-1 bg-gray-200 text-gray-700 text-sm font-medium rounded-lg">
                    #<?php echo e($key->keyword); ?>

                </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
    <div class="bg-white shadow rounded-lg mb-5">
        <div
            class="py-3 px-3 w-full items-center flex justify-center font-semibold text-white rounded-t-lg bg-blue-500">
            Code mới nhất
        </div>
        <div class="py-3 px-3">
            <div class="flex flex-col space-y-3">
                <?php $__currentLoopData = $latestProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $get): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('product.show', $get->id)); ?>">
                    <div class="bg-white px-3 py-2 rounded-lg border border-gray-300 flex flex-col">
                        <div class="flex flex-row items-center">
                            <div class="w-[7rem]">
                                <img src="<?php echo e(asset($get->cover_image)); ?>" alt="<?php echo e($get->title); ?>"
                                    class="w-full h-15 rounded-lg object-cover" />
                            </div>
                            <div class="flex flex-col ml-3 w-full">
                                <div class="text-sm overflow-hidden text-ellipsis line-clamp-2">
                                    <?php echo e($get->title); ?>

                                </div>
                                <div class="flex items-center justify-between mt-5 w-full">
                                    <p class="font-semibold text-red-700 text-sm">
                                        <?php echo e(number_format($get->price, 0, ',', '.')); ?> đ
                                    </p>
                                    <div class="flex items-center text-gray-500 space-x-1 text-sm">
                                        <span><?php echo e($get->views); ?></span>
                                        <i class="fas fa-eye texr-xs"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex text-sm w-full items-center justify-between py-2">
                            <a href="/search?category=<?php echo e($get->category); ?>"
                                class="text-sm flex items-center text-blue-500 space-x-2">
                                <i class="fa-solid fa-tag"></i>
                                <span><?php echo e(App\Actions\Categorys::$list[$get->category]); ?></span>
                            </a>
                            <div class="flex items-center">
                                <?php
                                $rating = $get->reviews;
                                ?>

                                <?php for($i = 1; $i <= 5; $i++): ?> <?php $starPercentage=min(max($rating - ($i - 1), 0), 1) *
                                    100; // 🎯 Tính phần trăm màu cho mỗi sao ?> <div class="relative w-4 h-4">
                                    
                                    <i class="fa-solid fa-star text-gray-300 absolute inset-0"></i>

                                    
                                    <div class="absolute inset-0 overflow-hidden"
                                        style="width: <?php echo e($starPercentage); ?>%;">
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
</div>

<div>
    <!-- Copyright Violation Modal -->
    <div id="copyrightModal"
        class="fixed z-[1000] inset-0 flex items-center justify-center bg-black bg-opacity-50 px-6  hidden  transition-opacity duration-300 modal-app">
        <form method="POST"
            class="bg-white p-6 rounded-lg shadow-2xl scale-90 opacity-0  w-full lg:w-[700px] transform translate-y-10 scale-90 transition-all duration-300 "
            action="/api/store/<?php echo e($product->id); ?>/report" submit-ajax="true">
            <?php echo csrf_field(); ?>

            <div class="flex justify-between items-center border-b pb-3">
                <h2 class="text-xl font-semibold text-gray-800">Báo vi phạm bản quyền</h2>
                <span class="closeModal text-gray-500 hover:text-gray-700 transition text-xl">&times;</span>
            </div>
            <p class="mt-3 text-gray-600">Vui lòng mô tả chi tiết vi phạm.</p>
            <textarea
                class="w-full mt-3 border rounded-lg p-2 text-sm focus:outline-none outline-0 focus:ring-2 focus:ring-blue-500"
                rows="6" name="content"></textarea>
            <div class="mt-4 flex justify-end space-x-2">
                <span type="button"
                    class="closeModal px-4 py-2 bg-gray-400 text-white rounded hover:bg-gray-500 transition">Đóng</span>
                <button type="submit"
                    class="px-4 ml-2 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">Gửi</button>
            </div>
        </form>
    </div>
    <!-- Bug Report Modal -->
    <div id="bugModal"
        class="fixed inset-0 z-[1000] flex items-center justify-center bg-black bg-opacity-50 hidden px-6 transition-opacity duration-300 modal-app">
        <form method="POST"
            class="bg-white p-6 rounded-lg shadow-2xl w-full lg:w-[700px] transform translate-y-10 scale-90 opacity-0  transition-all duration-300"
            action="/api/product/<?php echo e($product->id); ?>/report" submit-ajax="true">
            <?php echo csrf_field(); ?>
            <div class="flex justify-between items-center border-b pb-3">
                <h2 class="text-xl font-semibold text-gray-800">Báo lỗi code</h2>
                <span class="closeModal text-gray-500 hover:text-gray-700 transition text-xl">&times;</span>
            </div>
            <p class="mt-3 text-gray-600">Vui lòng mô tả chi tiết lỗi.</p>
            <textarea class="w-full mt-3 border rounded-lg text-sm p-2 focus:ring-2 focus:ring-red-500 outline-0"
                rows="6" name="content"></textarea>
            <div class="mt-4 flex justify-end space-x-2">
                <span type="button"
                    class="closeModal px-4 py-2 bg-gray-400 text-white rounded hover:bg-gray-500 transition">Đóng</span>
                <button type="submit"
                    class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 transition">Gửi</button>
            </div>
        </form>
    </div>

    <div id="BuyModal"
        class="fixed inset-0 z-[1000] flex items-center justify-center bg-black bg-opacity-50 hidden px-6 transition-opacity duration-300 modal-app">
        <form method="POST" id="buy-product" action="/api/product/<?php echo e($product->id); ?>/buy"
            class="bg-white py-6 rounded-xl shadow-2xl w-full lg:w-[700px] transform translate-y-10 scale-90 opacity-0  transition-all duration-300">
            <?php echo csrf_field(); ?>
            <div class="flex px-6 justify-between items-center border-b pb-3">
                <h2 class="text-lg font-semibold text-gray-900">Xác nhận thanh toán</h2>
                <span class="closeModal text-gray-500 hover:text-gray-700 transition text-xl">&times;</span>
            </div>
            <div class="mt-4 px-6 space-y-3 text-gray-700 text-sm">
                <p>
                    <strong>Tên sản phẩm:</strong>
                    <span id="productName" class="text-gray-900 font-medium">
                        <?php echo e($product->title); ?></span>
                </p>
                <p>
                    <strong>Mã sản phẩm:</strong>
                    <span id="productCode" class="text-gray-900 font-medium"
                        data-id="<?php echo e($product->id); ?>"><?php echo e($product->id); ?></span>
                </p>
                <p>
                    <strong>Thể loại:</strong>
                    <span id="productCategory"
                        class="text-gray-900 font-medium"><?php echo e(App\Actions\Type::$list[$product->type]); ?></span>
                </p>
                <p>
                    <strong>Danh mục:</strong>
                    <span id="productType"
                        class="text-gray-900 font-medium"><?php echo e(App\Actions\Categorys::$list[$product->category]); ?></span>
                </p>
                <p>
                    <strong>Giá gốc:</strong>
                    <span id="originalPrice" class="line-through text-red-500"
                        data-price="<?php echo e($product->price); ?>"><?php echo e(number_format($product->price, 0, ',', '.')); ?>đ</span>
                </p>
                <p>
                    <strong>Giảm giá:</strong>
                    <span id="discount" class="text-blue-500 font-medium" data-sales="0">0%</span>
                </p>
                <p>
                    <strong>Tổng thanh toán:</strong>
                    <span id="totalPrice" class="text-green-600 font-medium"
                        data-total="0"><?php echo e(number_format($product->price, 0, ',', '.')); ?>đ</span>
                </p>
            </div>
            <div class="mt-6 px-6 flex justify-end space-x-2">
                <span
                    class="closeModal px-4 py-3 bg-gray-300 text-gray-800 rounded-lg text-sm font-medium hover:bg-gray-400 transition">Hủy</span>
                <button class="px-5 py-3 bg-blue-500 text-white rounded-lg text-sm font-semibold transition">Xác nhận
                    mua</button>
            </div>


        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<script>
$(document).ready(function() {

    let currentPath = window.location.pathname;
    let form = $("#add-voucher");
    let savedData = $.cookie("voucher_data");

    if (savedData && form.length) {
        try {
            savedData = JSON.parse(savedData);
            let input = form.find("input[name=code]");
            let button = form.find("button[type=submit]");
            let token = form.find("input[name=_token]").val(); // Lấy CSRF token
            let apiUrl = form.attr("action");
            let apiMethod = form.attr("method") || "POST"; // Lấy method từ form, mặc định POST

            // Gửi API kiểm tra mã trước khi hiển thị
            $.ajax({
                url: apiUrl,
                type: apiMethod,
                data: {
                    code: savedData.voucher,
                    _token: token
                }, // Gửi kèm _token
                dataType: "json",
                success: (res) => {
                    if (res?.status === "success") {

                        var discount = res.sales;
                        var product = $("[data-price]");
                        var originalPrice = parseFloat(product.attr("data-price")) || 0;
                        var newPrice = originalPrice * (1 - discount / 100);

                        $("[data-total]").attr("data-price", newPrice).text(number_format(newPrice,
                            0, ',', '.') + "đ");
                        $("[data-sales]").attr("data-sales", discount).text(discount + "%");
                        $("[data-sales2]").attr("data-sales2", discount).text(discount + "%");

                        input.val(savedData.voucher).prop("disabled", savedData.disabled);

                        if (savedData.disabled) {
                            button
                                .text("Đổi mã")
                                .attr("type", "button")
                                .addClass("change-code bg-red-500")
                                .removeClass("bg-blue-500");


                        }
                    } else {
                        $.removeCookie("voucher_data", {
                            path: currentPath
                        });
                    }
                },
                error: () => {
                    $.removeCookie("voucher_data", {
                        path: currentPath
                    });
                },
            });
        } catch (error) {
            console.error("Lỗi parse JSON:", error);
            $.removeCookie("voucher_data", {
                path: currentPath
            });
        }
    }
});

$(document).ready(function() {
    $(document).on("click", "#load-more-reviews", function(e) {
        e.preventDefault();
        const button = $(this);
        let page = button.data("page") || 2; // Mặc định page = 2 nếu chưa có

        const formData = {
            page: page
        };
        _AjaxHandler.setLoadingState(button, null, true);

        $.ajax({
            url: '/api/product/<?php echo e($product->id); ?>/reviews',
            type: "GET",
            data: formData,
            dataType: "json",
            success: (res) => {
                let status = res?.status || "error";
                let msg = res?.message || "Lỗi dữ liệu từ API";

                _AjaxHandler.toast.fire({
                    icon: status,
                    title: msg,
                    iconColor: _AjaxHandler.getIconColor(status),
                });
                _AjaxHandler.setLoadingState(button, null, false);

                if (status === "success" && res.html) {
                    const $reviewContainer = $("#review-container");
                    const newContent = $(res.html);

                    // 🔍 Kiểm tra trùng lặp dựa trên review ID
                    newContent.each(function() {
                        const reviewId = $(this).data("review-id");
                        if ($reviewContainer.find(`[data-review-id='${reviewId}']`)
                            .length === 0) {
                            $reviewContainer.append($(this));
                        }
                    });

                    // 📉 Thu gọn: Nếu không còn trang tiếp theo thì xóa nút
                    if (!res.hasMorePages) button.remove();
                    else {
                        button.data("url", res.nextPageUrl);
                        button.data("page", page + 1); // Tăng page sau mỗi lần tải
                    }
                }
            },
            error: (req) => {
                let status = "error",
                    msg = "Lỗi không xác định";

                if (req.status === 404) msg = "Lỗi 404: Không tìm thấy tài nguyên";
                else if (req.status === 500) msg = "Lỗi máy chủ (500)";
                else if (req.responseText) {
                    try {
                        let err = JSON.parse(req.responseText);
                        status = err?.status || "error";
                        msg = err?.message || msg;
                    } catch {}
                }

                _AjaxHandler.toast.fire({
                    icon: status,
                    title: msg,
                    iconColor: _AjaxHandler.getIconColor(status),
                });

                _AjaxHandler.setLoadingState(button, null, false);
            },
        });
    });
});



$(document).on("submit", "#buy-product", function(e) {
    e.preventDefault();

    let form = $(e.currentTarget);
    let voucher = $("#add-voucher").find("input[name=code]").val();
    let button = form.find("button[type=submit]");

    // Create FormData object from form
    let formData = new FormData(form[0]);
    formData.append('voucher', voucher); // Add voucher to FormData

    // Set loading state on button
    _AjaxHandler.setLoadingState(button, form, true);

    // Determine if formData is an instance of FormData
    let isFormData = formData instanceof FormData;

    $.ajax({
        url: form.attr("action"),
        type: form.attr("method"),
        data: formData,
        processData: false, // Important to set this to false when using FormData
        contentType: false, // Important to set this to false for FormData
        dataType: "json",
        success: (res) => {
            let status = res?.status || "error";
            let msg = res?.message || "Lỗi dữ liệu từ API";

            // Show toast message for success/error
            _AjaxHandler.toast.fire({
                icon: status,
                title: msg,
                iconColor: _AjaxHandler.getIconColor(status),
            });
            _AjaxHandler.setLoadingState(button, form, false);

            if (status === "success") {
                if (res?.redirect) {
                    if (res.redirect === "RELOAD") {
                        window.location.reload();
                    } else {
                        setTimeout(() => {
                            window.location.href = encodeURI(res.redirect);
                        }, 700);
                    }
                }
            }
        },
        error: (req) => {
            let status = "error",
                msg = "Lỗi không xác định";

            if (req.status === 404) msg = "Lỗi 404: Không tìm thấy tài nguyên";
            else if (req.status === 500) msg = "Lỗi máy chủ (500)";
            else if (req.responseText) {
                try {
                    let err = JSON.parse(req.responseText);
                    status = err?.status || "error";
                    msg = err?.message || msg;
                } catch {}
            }

            // Show toast message for error
            _AjaxHandler.toast.fire({
                icon: status,
                title: msg,
                iconColor: _AjaxHandler.getIconColor(status),
            });

            _AjaxHandler.setLoadingState(button, form, false);
        },
    });
});


$(document).on("click", ".change-code", function(e) {
    e.preventDefault();
    let form = $("#add-voucher");
    let button = $(this);
    let input = form.find("input[name=code]");

    input.prop("disabled", false);
    button
        .text("Áp dụng")
        .attr("type", "submit")
        .removeClass("bg-red-500 change-code")
        .addClass("bg-blue-500");

    $.removeCookie("voucher_data", {
        path: window.location.pathname
    });
});

$(document).on("submit", "#add-voucher", function(e) {
    e.preventDefault();

    let form = $(e.currentTarget);
    let button = form.find("button[type=submit]");
    let input = form.find("input[name=code]");
    let formData = new FormData(form[0]);

    _AjaxHandler.setLoadingState(button, form, true);
    let isFormData = formData instanceof FormData;

    $.ajax({
        url: form.attr("action"),
        type: form.attr("method"),
        data: formData,
        processData: !isFormData,
        contentType: isFormData ? false : "application/x-www-form-urlencoded; charset=UTF-8",
        dataType: "json",
        success: (res) => {
            let status = res?.status || "error";
            let msg = res?.message || "Lỗi dữ liệu từ API";

            _AjaxHandler.toast.fire({
                icon: status,
                title: msg,
                iconColor: _AjaxHandler.getIconColor(status),
            });
            _AjaxHandler.setLoadingState(button, form, false);

            if (status === "success") {
                if (res?.redirect) {
                    if (res.redirect === "RELOAD") {
                        window.location.reload();
                    } else {
                        setTimeout(() => {
                            window.location.href = encodeURI(res.redirect);
                        }, 700);
                    }
                }


                let voucherCode = input.val();
                let dataToSave = JSON.stringify({
                    voucher: voucherCode,
                    disabled: true
                });

                $.cookie("voucher_data", dataToSave, {
                    path: window.location.pathname,
                    expires: 1
                });

                input.prop("disabled", true);

                var discount = res.sales;
                var product = $("[data-price]");
                var originalPrice = parseFloat(product.attr("data-price")) || 0;
                var newPrice = originalPrice - (originalPrice * (discount / 100));
                $("[data-total]").attr("data-total", newPrice).text(number_format(newPrice, 0, ',',
                    '.') + "đ");
                $("[data-sales]").attr("data-sales", discount).text(discount + "%");
                $("[data-sales2]").attr("data-sales2", discount).text(discount + "%");

                button
                    .text("Đổi mã")
                    .attr("type", "button")
                    .addClass("change-code bg-red-500")
                    .removeClass("bg-blue-500");
            }
        },
        error: (req) => {
            let status = "error",
                msg = "Lỗi không xác định";

            if (req.status === 404) msg = "Lỗi 404: Không tìm thấy tài nguyên";
            else if (req.status === 500) msg = "Lỗi máy chủ (500)";
            else if (req.responseText) {
                try {
                    let err = JSON.parse(req.responseText);
                    status = err?.status || "error";
                    msg = err?.message || msg;
                } catch {}
            }

            _AjaxHandler.toast.fire({
                icon: status,
                title: msg,
                iconColor: _AjaxHandler.getIconColor(status),
            });

            _AjaxHandler.setLoadingState(button, form, false);
        },
    });
});

$(document).ready(function() {


    // Mở modal khi nhấn vào nút có data-modal
    $("button[data-modal]").click(function() {
        const modalId = $(this).attr("data-modal");
        const $modal = $(modalId);

        if (!$modal.hasClass("active")) { // Chỉ mở nếu chưa mở
            $modal.removeClass("hidden").addClass("active");

            setTimeout(() => {
                $modal.find("form").removeClass("scale-90 opacity-0").addClass(
                    "scale-100 opacity-100");
            }, 10);
        }
    });

    // Đóng modal khi nhấn vào nút closeModal
    $(".closeModal").click(function() {
        closeModal($(this).closest(".modal-app"));
    });

    // Đóng modal khi click ra ngoài nội dung modal
    $(document).click(function(e) {
        if (!$(e.target).closest(".modal-app form, .closeModal, [data-modal]").length) {
            closeModal($(".modal-app.active"));
        }
    });

    // Hàm đóng modal
    function closeModal($modal) {
        if ($modal.length) {
            $modal.find("form").removeClass("scale-100 opacity-100").addClass("scale-90 opacity-0");

            setTimeout(() => {
                $modal.addClass("hidden").removeClass("active");
            }, 300);
        }
    }
});
var swiper = new Swiper(".mySwiper", {
    loop: true,
    spaceBetween: 10,
    slidesPerView: 6,
    freeMode: true,
    watchSlidesProgress: true,
});
var swiper2 = new Swiper(".mySwiper2", {
    loop: true,
    spaceBetween: 10,
    autoplay: {
        delay: 2500,
        disableOnInteraction: false,
    },
    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
    },
    thumbs: {
        swiper: swiper,
    },
});

$(document).ready(function() {
    $(".tab").click(function() {
        var index = $(this).index();

        $(".tab").removeClass("text-blue-500").addClass("text-gray-400");
        $(this).removeClass("text-gray-400").addClass("text-blue-500");

        $(".content").removeClass("active").hide();
        $(".content").eq(index).addClass("active").show();
    });

    // Hiển thị nội dung đầu tiên
    $(".content").hide();
    $(".content.active").show();
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('client.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\DELL\Downloads\cẩn thận\source\resources\views/client/product/view.blade.php ENDPATH**/ ?>