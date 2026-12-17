<!doctype html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title'); ?> · Hotel Booking System</title>
    <script>try{var t=localStorage.getItem('theme')||(matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light');document.documentElement.setAttribute('data-bs-theme',t)}catch(e){}</script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo e(asset('css/hotel.css')); ?>" rel="stylesheet">
</head>
<body>
<div class="auth">
    <section class="auth-hero">
        <span class="blob b1"></span><span class="blob b2"></span>
        <div class="position-relative">
            <div class="fs-1 mb-3">🏨</div>
            <h1>Book your perfect stay.</h1>
            <p class="mt-3">Browse rooms, check live availability and manage every reservation in one place.</p>
        </div>
    </section>
    <section class="auth-panel">
        <div class="auth-card">
            <?php if(session('success')): ?><div class="alert alert-success"><?php echo e(session('success')); ?></div><?php endif; ?>
            <?php if($errors->any()): ?><div class="alert alert-danger"><ul class="mb-0 ps-3"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div><?php endif; ?>
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </section>
</div>
</body>
</html>
<?php /**PATH C:\laragon\www\hotel-booking\resources\views/layouts/auth.blade.php ENDPATH**/ ?>