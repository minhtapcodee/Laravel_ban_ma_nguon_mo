

<?php $__env->startSection('title', 'QR SePay'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-5xl mx-auto bg-white shadow-md rounded-lg p-6 mt-10">
    <h2 class="text-xl font-bold text-center mb-6">Quét QR để nạp tiền Source House</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
        
        <div class="text-center">
            <img src="<?php echo e($qrUrl); ?>" alt="QR SePay" class="mx-auto mb-4 rounded-lg shadow-lg border w-72">

            <div class="text-left bg-gray-50 p-4 rounded-lg shadow-sm"> Nội dung chuyển khoản:
                <p><strong>Số tài khoản:</strong> <?php echo e($account); ?></p>
                <p><strong>Ngân hàng:</strong> <?php echo e($bank); ?> (ViettinBank)</p>
                <p><strong>Số tiền:</strong> <?php echo e(number_format($amount)); ?> VND</p>
                <p><strong>Nội dung:</strong> <?php echo e($des); ?> </p>
            </div>
        </div>

        
        <div class="flex justify-center">
            <img src="<?php echo e(asset('assets/img/thanktopay.png')); ?>" 
                 alt="Cảm ơn quý khách" 
           class="rounded-lg shadow-lg w-full md:w-96 lg:w-[420px]">
        </div>
    </div>

    
    <div class="text-center mt-6">
        <a href="<?php echo e(url()->previous()); ?>" 
           class="inline-block bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            Quay lại
        </a>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('client.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\DELL\Downloads\cẩn thận\source\resources\views/client/payment/payment-qr.blade.php ENDPATH**/ ?>