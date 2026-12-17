<?php $__env->startSection('title','Dashboard'); ?>
<?php $__env->startSection('content'); ?>
<h3 class="mb-4">Welcome, <?php echo e(auth()->user()->name); ?> 👋</h3>
<div class="stats stagger mb-4">
    <div class="stat-card" style="--g1:#6366f1;--g2:#8b5cf6;--i:0"><div class="k">Total Bookings</div><div class="v"><?php echo e($total); ?></div><span class="ico">📅</span></div>
    <div class="stat-card" style="--g1:#10b981;--g2:#14b8a6;--i:1"><div class="k">Upcoming Stays</div><div class="v"><?php echo e($upcoming); ?></div><span class="ico">🧳</span></div>
    <a href="<?php echo e(route('user.payments.index')); ?>" class="stat-card text-decoration-none" style="--g1:#0ea5e9;--g2:#06b6d4;--i:2"><div class="k">Amount due</div><div class="v">₹<?php echo e(number_format($due,2)); ?></div><span class="ico">💳</span></a>
    <a href="<?php echo e(route('user.bookings.create')); ?>" class="stat-card text-decoration-none" style="--g1:#f97316;--g2:#ec4899;--i:3"><div class="k">Quick action</div><div class="v">+ Book a Room</div><span class="ico">🛎️</span></a>
</div>
<?php echo $__env->make('partials.chart_assets', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<div class="row g-4 mb-4">
    <div class="col-lg-6"><div class="card h-100"><div class="card-header">My spending — last 7 days</div>
        <div class="card-body"><div style="position:relative;height:260px"><canvas data-chart="<?php echo e(json_encode($charts['spending'])); ?>"></canvas></div></div></div></div>
    <div class="col-lg-6"><div class="card h-100"><div class="card-header">Bookings I made — last 7 days</div>
        <div class="card-body"><div style="position:relative;height:260px"><canvas data-chart="<?php echo e(json_encode($charts['bookings'])); ?>"></canvas></div></div></div></div>
</div>
<div class="card"><div class="card-header">Upcoming Bookings</div><ul class="list-group list-group-flush">
<?php $__empty_1 = true; $__currentLoopData = $next; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><li class="list-group-item d-flex justify-content-between align-items-center bg-transparent py-3"><span><b>Room <?php echo e($b->room->room_number); ?></b> <span class="text-secondary ms-2"><?php echo e($b->check_in->format('d M')); ?> → <?php echo e($b->check_out->format('d M Y')); ?></span></span><span class="badge text-bg-<?php echo e($b->badge()); ?>"><?php echo e($b->status); ?></span></li>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><li class="list-group-item text-muted bg-transparent py-4 text-center">No upcoming bookings.</li><?php endif; ?></ul></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\hotel-booking\resources\views/user/dashboard.blade.php ENDPATH**/ ?>