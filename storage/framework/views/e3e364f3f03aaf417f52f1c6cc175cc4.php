<!DOCTYPE html>
<html>
<?php
$setting = App\Models\Setting::first();
?>

<head>
  <meta charset="UTF-8" />
  <meta name="referrer" content="no-referrer">
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <script src="https://cdn.tailwindcss.com"></script>
  <meta name="description" content="<?php echo e($setting->site_description ?? ''); ?>">
  <meta name="keywords" content="<?php echo e($setting->site_keywords ?? ''); ?>">

  <title><?php echo e($setting->site_title ?? 'Trang web của bạn'); ?> - <?php echo $__env->yieldContent('title'); ?></title>

  <?php if($setting && $setting->site_favicon): ?>
  <link rel="icon" href="<?php echo e(asset($setting->site_favicon)); ?>" type="image/x-icon">
  <?php endif; ?>

  <?php if($setting && $setting->site_logo): ?>
  <link rel="apple-touch-icon" href="<?php echo e(asset($setting->site_logo)); ?>">
  <?php endif; ?>

  <?php if(!empty($setting->google_analytics)): ?>
  <?php echo $setting->google_analytics; ?>

  <?php endif; ?>


  <link
    href="https://fonts.cdnfonts.com/css/harmonyos-sans"
    rel="stylesheet" />
  <link
    rel="stylesheet"
    href="https://site-assets.fontawesome.com/releases/v6.7.2/css/all.css" />
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/19.2.14/css/intlTelInput.css" />
  <?php echo $__env->yieldContent('css'); ?>

  <style>
    body {
      font-family: "HarmonyOS Sans", sans-serif;
    }

    .iti {
      width: 100%;
    }
  </style>
  <style>
    .circles {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      overflow: hidden;
    }

    .circles li {
      position: absolute;
      display: block;
      list-style: none;
      width: 20px;
      height: 20px;
      background: rgba(255, 255, 255, 0.2);
      animation: animate 25s linear infinite;
      bottom: -150px;
    }

    .circles li:nth-child(1) {
      left: 25%;
      width: 80px;
      height: 80px;
      animation-delay: 0s;
    }

    .circles li:nth-child(2) {
      left: 10%;
      width: 20px;
      height: 20px;
      animation-delay: 2s;
      animation-duration: 12s;
    }

    .circles li:nth-child(3) {
      left: 70%;
      width: 20px;
      height: 20px;
      animation-delay: 4s;
    }

    .circles li:nth-child(4) {
      left: 40%;
      width: 60px;
      height: 60px;
      animation-delay: 0s;
      animation-duration: 18s;
    }

    .circles li:nth-child(5) {
      left: 65%;
      width: 20px;
      height: 20px;
      animation-delay: 0s;
    }

    .circles li:nth-child(6) {
      left: 75%;
      width: 110px;
      height: 110px;
      animation-delay: 3s;
    }

    .circles li:nth-child(7) {
      left: 35%;
      width: 150px;
      height: 150px;
      animation-delay: 7s;
    }

    .circles li:nth-child(8) {
      left: 50%;
      width: 25px;
      height: 25px;
      animation-delay: 15s;
      animation-duration: 45s;
    }

    .circles li:nth-child(9) {
      left: 20%;
      width: 15px;
      height: 15px;
      animation-delay: 2s;
      animation-duration: 35s;
    }

    .circles li:nth-child(10) {
      left: 85%;
      width: 150px;
      height: 150px;
      animation-delay: 0s;
      animation-duration: 11s;
    }

    @keyframes animate {
      0% {
        transform: translateY(0) rotate(0deg);
        opacity: 1;
        border-radius: 0;
      }

      100% {
        transform: translateY(-1000px) rotate(720deg);
        opacity: 0;
        border-radius: 50%;
      }
    }
  </style>
</head>

<body class="bg-[#f7f9fc]">
  <div class="min-h-screen w-full">
    <div class="grid grid-cols-1 lg:grid-cols-2 h-screen">
      <div class="relative w-full h-full max-h-screen left-0 top-0 bg-cover bg-center bg-[#4080ff] overflow-hidden bg-[url('/assets/img/wave.svg')]">
        <ul class="circles">
          <li></li>
          <li></li>
          <li></li>
          <li></li>
          <li></li>
          <li></li>
          <li></li>
          <li></li>
          <li></li>
          <li></li>
        </ul>
      </div>
      <div class="px-5 md:px-12 bg-white lg:px-26 xl:px-36 flex lg:mt-0 mt-8 lg:items-center justify-center">
        <div class="w-full md:px-36 lg:px-8 xl:px-12">
          <?php echo $__env->yieldContent('content'); ?>
        </div>
      </div>
    </div>
  </div>


  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/19.2.14/js/intlTelInput.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/19.2.14/js/utils.js"></script>
  <script src="/assets/js/api.js"></script>
  <script src="/assets/js/auth.js?v=<?= time(); ?>"></script>

  <?php echo $__env->yieldContent('script'); ?>

</body>

</html><?php /**PATH C:\Users\DELL\Downloads\cẩn thận\source\resources\views/client/auth.blade.php ENDPATH**/ ?>