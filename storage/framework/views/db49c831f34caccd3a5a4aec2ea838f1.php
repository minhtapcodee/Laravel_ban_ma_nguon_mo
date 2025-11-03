

<?php $__env->startSection('title', 'Welcome'); ?>

<?php $__env->startSection('content'); ?>
<div x-data="{ openModal: false, selectedProduct: {} }" class="card pb-4 mt-8">
    <div class="my-3 flex h-5 items-center justify-between px-4 sm:px-5">
        <h1 class="font-medium tracking-wide text-slate-700 line-clamp-1 dark:text-navy-100 lg:text-base">
            Danh sách sản phẩm
        </h1>
    </div>
    <div class="px-6">
        <div
            x-init="$el._x_grid = new Gridjs.Grid({
                from: $refs.table,
                sort: true,
                search: true,
                pagination: {
                    limit: 10,
                    enabled: true
                }
            }).render($refs.wrapper);">
            <div class="is-scrollbar-hidden min-w-full overflow-x-auto">
                <table x-ref="table" class="w-full text-left">
                    <thead>
                        <tr>
                            <th class="px-4 py-3">#</th>
                            <th class="px-4 py-3">Tài khoản</th>
                            <th class="px-4 py-3">Tiêu đề</th>
                            <th class="px-4 py-3">Demo</th>
                            <th class="px-4 py-3">Tải xuống</th>
                            <th class="px-4 py-3">Thể loại</th>
                            <th class="px-4 py-3">Danh mục</th>
                            <th class="px-4 py-3">Lượt tải</th>
                            <th class="px-4 py-3">Lượt xem</th>
                            <th class="px-4 py-3">Đánh giá</th>
                            <th class="px-4 py-3">Trạng thái</th>
                            <th class="px-4 py-3">Thời gian</th>
                            <th class="px-4 py-3">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $products = ($status == "ALL") 
                                ? App\Models\Product::all() 
                                : App\Models\Product::where('status', $status)->get();
                        ?>

                        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td class="px-4 py-3"><?php echo e($key->id); ?></td>
                            <td class="px-4 py-3">
                                <?php
                                    $user = App\Models\User::find($key->UserID);
                                ?>
                                <?php echo e($user->fullname); ?> (<?php echo e($user->phone); ?>)
                            </td>
                            <td class="px-4 py-3 max-w-[200px] truncate" title="<?php echo e($key->title); ?>">
                                <?php echo e($key->title); ?>

                            </td>
                            <td class="px-4 py-3">
                                <?php if($key->demo): ?>
                                    <a href="<?php echo e($key->demo); ?>" target="_blank" class="text-blue-600 hover:underline">Xem Demo</a>
                                <?php else: ?>
                                    <span class="text-gray-400">Không có</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3">
                                <?php if($key->link): ?>
                                    <a href="<?php echo e($key->link); ?>" target="_blank" class="text-green-600 hover:underline">Tải xuống</a>
                                <?php else: ?>
                                    <span class="text-gray-400">Không có</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3"><?php echo e(App\Actions\Categorys::$list[$key->category]); ?></td>
                            <td class="px-4 py-3"><?php echo e(App\Actions\Type::$list[$key->type]); ?></td>
                            <td class="px-4 py-3"><?php echo e($key->downloads); ?></td>
                            <td class="px-4 py-3"><?php echo e($key->views); ?></td>
                            <td class="px-4 py-3">
                                <?php echo e($key->reviews == 0 ? '0' : $key->reviews); ?> sao
                                (<?php echo e($key->rating_count); ?> đánh giá)
                            </td>
                            <td class="p-2 border"><?php
                    echo match($key->status) {
                        'active'  => 'Hoạt động',
                        'success' => 'Thành công',
                        'pending' => 'Chờ duyệt',
                        'cancel'  => 'Từ chối',
                        'lock'    => 'Tạm khóa',
                        default   => 'Không xác định',
                    };
                ?></td>
                            <td class="p-2 border"><?php echo e($key->time_since_created); ?></td>
                            <td class="px-4 py-3">
                                <div class="flex flex-col space-y-1">
                                    
                                    <button 
                                        type="button"
                                        class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600"
                                        @click="openModal = true; selectedProduct = <?php echo e($key->toJson()); ?>">
                                        Xem chi tiết
                                    </button>

                                    
                                    <div class="flex space-x-2">
                                        <?php if($status != "active"): ?>
                                        <form method="POST" action="/api/admin/product/<?php echo e($key->id); ?>/done" submit-ajax="true">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="btn w-full px-3 py-1 text-success bg-success/10 ">
                                                Duyệt
                                            </button>
                                        </form>
                                        <?php endif; ?>
                                        <?php if($status != "cancel"): ?>
                                        <form method="POST" action="/api/admin/product/<?php echo e($key->id); ?>/cancel" submit-ajax="true">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="btn w-full px-3 py-1 text-error bg-error/10 ">
                                                Từ chối
                                            </button>
                                        </form>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            <div>
                <div x-ref="wrapper"></div>
            </div>
        </div>
    </div>

    
    <div 
        x-show="openModal"
        x-cloak
        class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50"
    >
        <div class="bg-white dark:bg-navy-800 rounded-lg shadow-lg w-11/12 md:w-2/3 lg:w-1/2 p-6 relative">
            <button 
                class="absolute top-3 right-3 text-gray-600 hover:text-gray-800"
                @click="openModal = false">
                ✕
            </button>

            <h2 class="text-xl font-semibold mb-4">Chi tiết sản phẩm</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                
               

                
                <div class="space-y-3">
                    <p><strong>Tiêu đề:</strong> <span x-text="selectedProduct.title"></span></p>
                    <p><strong>Thể loại:</strong> <span x-text="selectedProduct.category"></span></p>
                    <p><strong>Danh mục:</strong> <span x-text="selectedProduct.type"></span></p>
                    <p><strong>Lượt xem:</strong> <span x-text="selectedProduct.views"></span></p>
                    <p><strong>Lượt tải:</strong> <span x-text="selectedProduct.downloads"></span></p>
                    <p><strong>Trạng thái:</strong> <span x-text="selectedProduct.status"></span></p>
                </div>
            </div>

            
            <div class="mt-4">
                <p class="font-semibold mb-1">Mô tả:</p>
                <div class="p-3 border rounded bg-slate-50 dark:bg-navy-700 max-h-40 overflow-y-auto" 
                     x-text="selectedProduct.description">
                </div>
            </div>

            <div class="mt-6 text-right">
                <button 
                    class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600"
                    @click="openModal = false">
                    Đóng
                </button>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\DELL\Downloads\cẩn thận\source\resources\views/admin/product/list.blade.php ENDPATH**/ ?>