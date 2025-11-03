

<?php $__env->startSection('title', 'Danh sách giao dịch'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <h2>Danh sách giao dịch</h2>
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>Ngân hàng</th>
                <th>Số tài khoản</th>
                <th>Nội dung</th>
                <th>Số tiền</th>
                <th>Thời gian giao dịch</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($transaction->id); ?></td>
                    <td><?php echo e($transaction->gateway); ?></td>
                    <td><?php echo e($transaction->account_number); ?></td>
                    <td><?php echo e($transaction->content); ?></td>
                    <td><?php echo e(number_format($transaction->transfer_amount, 0, ',', '.')); ?> đ</td>
                    <td><?php echo e($transaction->transaction_date); ?></td>
                    <td><?php echo e($transaction->email); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7" class="text-center">Chưa có giao dịch nào</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="d-flex justify-content-center">
        <?php echo e($transactions->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\DELL\Downloads\cẩn thận\source\resources\views/admin/transaction/index.blade.php ENDPATH**/ ?>