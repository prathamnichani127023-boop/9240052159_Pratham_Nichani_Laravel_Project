<!doctype html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title', 'Hotel Booking'); ?> · Hotel Booking System</title>
    <script>try{var t=localStorage.getItem('theme')||(matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light');document.documentElement.setAttribute('data-bs-theme',t)}catch(e){}</script>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo e(asset('css/hotel.css')); ?>" rel="stylesheet">
</head>
<body>
<?php
    $isAdmin = auth()->user()->isAdmin();
    $menu = $isAdmin ? [
        ['admin.dashboard', 'admin.dashboard', '📊', 'Dashboard'],
        ['admin.rooms.index', 'admin.rooms.*', '🛏️', 'Rooms'],
        ['admin.categories.index', 'admin.categories.*', '🏷️', 'Categories'],
        ['admin.customers.index', 'admin.customers.*', '👥', 'Customers'],
        ['admin.bookings.index', 'admin.bookings.*', '📅', 'Bookings'],
        ['admin.payments.index', 'admin.payments.*', '💳', 'Payments'],
        ['admin.reports', 'admin.reports', '📈', 'Reports'],
    ] : [
        ['user.dashboard', 'user.dashboard', '🏠', 'Dashboard'],
        ['user.rooms.index', 'user.rooms.*', '🛏️', 'View Rooms'],
        ['user.bookings.create', 'user.bookings.create', '➕', 'Book Room'],
        ['user.bookings.index', 'user.bookings.index', '📅', 'My Bookings'],
        ['user.bookings.history', 'user.bookings.history', '🕘', 'History'],
        ['user.payments.index', 'user.payments.*', '💳', 'Payments'],
        ['user.profile', 'user.profile*', '👤', 'Profile'],
    ];
?>
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <a class="brand" href="<?php echo e(url('/')); ?>"><i>🏨</i> Hotel Booking</a>
        <div class="nav-label"><?php echo e($isAdmin ? 'Administration' : 'Menu'); ?></div>
        <?php $__currentLoopData = $menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$route, $pattern, $icon, $label]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route($route)); ?>" class="side-link <?php echo e(request()->routeIs($pattern) ? 'active' : ''); ?>"><span class="ic"><?php echo e($icon); ?></span><?php echo e($label); ?></a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <div class="side-foot">
            <div class="d-flex align-items-center gap-2 mb-3">
                <div class="avatar"><?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?></div>
                <div class="lh-sm overflow-hidden"><div class="text-white fw-semibold text-truncate"><?php echo e(auth()->user()->name); ?></div><small class="opacity-75 text-capitalize"><?php echo e(auth()->user()->role); ?></small></div>
            </div>
            <form method="POST" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?><button class="btn btn-sm w-100 btn-outline-light">Logout</button></form>
        </div>
    </aside>
    <div class="main">
        <header class="topbar">
            <button class="icon-btn menu-btn" id="menuBtn" aria-label="Menu">☰</button>
            <h1><?php echo $__env->yieldContent('title'); ?></h1>
            <button class="icon-btn ms-auto" id="themeBtn" aria-label="Toggle theme">🌙</button>
        </header>
        <main class="content">
            <?php if(session('success')): ?><div class="alert alert-success alert-dismissible fade show"><?php echo e(session('success')); ?><button class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
            <?php if(session('error')): ?><div class="alert alert-danger alert-dismissible fade show"><?php echo e(session('error')); ?><button class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
            <?php if($errors->any()): ?><div class="alert alert-danger"><ul class="mb-0 ps-3"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div><?php endif; ?>
            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo e(asset('js/hotel.js')); ?>"></script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\hotel-booking\resources\views/layouts/app.blade.php ENDPATH**/ ?>