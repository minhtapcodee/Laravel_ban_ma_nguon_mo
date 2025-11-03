

<?php $__env->startSection('title', 'Xác minh email'); ?>

<?php $__env->startSection('content'); ?>
<div class="text-center">
    <h2 class="text-xl font-bold">Xác minh email của bạn</h2>
    <p class="mt-2 text-gray-600">
        Chúng tôi đã gửi một email xác minh đến <b><?php echo e(Auth::user()->email); ?></b>.
        Vui lòng kiểm tra hộp thư và nhấp vào liên kết để hoàn tất đăng ký.
    </p>

    <form method="POST" action="<?php echo e(route('verification.send')); ?>" class="mt-4">
        <?php echo csrf_field(); ?>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
            Gửi lại email xác minh
        </button>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('client.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\DELL\Downloads\cẩn thận\source\resources\views/client/auth/verify-email.blade.php ENDPATH**/ ?>