

<?php $__env->startSection('title', 'Yêu cầu rút tiền'); ?>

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
            <a href="<?php echo e(route('profile.withdraw')); ?>" class="text-gray-700 hover:text-blue-500">Yêu cầu rút tiền</a>
        </li>
    </ol>
</nav>
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-16">
    <?php echo $__env->make('client.profile.menu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <!-- NỘI DUNG CHÍNH -->
    <section class="md:col-span-3 space-y-6">
        <div class="bg-white border border-gray-200 rounded-md shadow-sm p-6">
            <h2 class="text-lg font-semibold text-gray-800">
                YÊU CẦU RÚT TIỀN
            </h2>

            
            <form class="mt-3" method="POST" action="/api/profile/withdraw"  submit-ajax="true">
                <?php echo csrf_field(); ?>
                <div class="mb-3">
                    <label class="block text-black mb-2">Họ và tên</label>
                    <input type="text" name="fullname" autocomplete="on" class="w-full rounded-lg border px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="mb-3">
                    <label class="block text-black mb-2">Ngân hàng</label>
                    <input type="text" name="bank" autocomplete="on" class="w-full rounded-lg border px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">

                </div>
                <div class="mb-3">
                    <label class="block text-black mb-2">Số tài khoản</label>
                    <input type="text" name="account" autocomplete="on" class="w-full rounded-lg border px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="mb-3">
                    <label class="block text-black mb-2">Số tiền rút</label>
                    <input type="text" name="balance" autocomplete="on" class="w-full rounded-lg border px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="mb-3">
                    <label class="block text-black mb-2">Nội dung</label>
                    <textarea id="content" name="note" class="w-full rounded-lg border px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
                <div class="mb-3">
                    <button type="submit" class="bg-blue-500 py-3 rounded-lg px-5 w-full text-white">
                        Gửi yêu cầu
                    </button>
                </div>
            </form>
        </div>
        <div class="bg-white border border-gray-200 rounded-md shadow-sm p-6">
            <div class="mb-5 font-semibold text-lg lg:text-xl">
                Lịch sử rút tiền
            </div>
            <div class="relative overflow-x-auto">
                <table id="example" class="display w-full text-nowrap">
                    <thead>
                        <tr>
                            <th>#ID</th>                            
                            <th>Họ và tên</th>
                            <th>Ngân hàng</th>
                            <th>Số tài khoản</th>
                            <th>Số tiền rút</th>
                            <th>Ghi chú</th>
                            <th>Trạng thái</th>
                            <th>Thời gian</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = App\Models\Withdraw::where(['UserID'=>Auth::user()->id])->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($key->id); ?></td>
                            <td><?php echo e($key->fullname); ?></td>
                            <td><?php echo e($key->bank); ?></td>
                            <td><?php echo e($key->account); ?></td>
                            <td><?php echo e($key->balance); ?></td>
                            <td><?php echo e($key->note); ?></td>
                            <td><?php
                    echo match($key->status) {
                        'active'  => 'Hoạt động',
                        'success' => 'Thành công',
                        'pending' => 'Chờ duyệt',
                        'cancel'  => 'Từ chối',
                        'lock'    => 'Tạm khóa',
                        default   => 'Không xác định',
                    };
                ?></td>
                            <td><?php echo e($key->time_since_joined); ?></td>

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
<script src=" https://cdn.datatables.net/2.2.1/js/dataTables.tailwindcss.js"></script>
<script src=" /assets/js/menu.js"></script>

<script>
    $(document).ready(function() {
        var table = $("#example").DataTable();
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('client.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\DELL\Downloads\cẩn thận\source\resources\views/client/profile/withdraw.blade.php ENDPATH**/ ?>