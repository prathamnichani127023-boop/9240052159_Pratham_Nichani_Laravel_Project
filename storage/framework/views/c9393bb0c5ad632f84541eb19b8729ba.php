<?php $__env->startSection('title','Admin Dashboard'); ?>
<?php $__env->startSection('content'); ?>
<div class="stats stagger mb-4">
    <?php $__currentLoopData = [['Rooms',$totalRooms,'🛏️','#6366f1','#8b5cf6'],['Bookings',$totalBookings,'📅','#0ea5e9','#06b6d4'],['Pending',$pending,'⏳','#f97316','#f59e0b'],['Customers',$customers,'👥','#10b981','#14b8a6'],['Revenue (Paid)','₹'.number_format($revenue,2),'💰','#ec4899','#f43f5e']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => [$l,$v,$ic,$g1,$g2]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="stat-card" style="--g1:<?php echo e($g1); ?>;--g2:<?php echo e($g2); ?>;--i:<?php echo e($i); ?>"><div class="k"><?php echo e($l); ?></div><div class="v"><?php echo e($v); ?></div><span class="ico"><?php echo e($ic); ?></span></div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php echo $__env->make('partials.chart_assets', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<div class="row g-4 mb-4">
    <div class="col-lg-6"><div class="card h-100"><div class="card-header">Revenue — last 7 days (Paid)</div>
        <div class="card-body"><div style="position:relative;height:260px"><canvas data-chart="<?php echo e(json_encode($charts['revenue'])); ?>"></canvas></div></div></div></div>
    <div class="col-lg-6"><div class="card h-100"><div class="card-header">New bookings — last 7 days</div>
        <div class="card-body"><div style="position:relative;height:260px"><canvas data-chart="<?php echo e(json_encode($charts['bookings'])); ?>"></canvas></div></div></div></div>
</div>
<div class="card"><div class="card-header d-flex justify-content-between align-items-center">Recent Bookings <a href="<?php echo e(route('admin.bookings.index')); ?>" class="btn btn-sm btn-outline-primary">View all</a></div>
<div class="table-responsive"><table class="table mb-0 align-middle">
    <thead><tr><th>#</th><th>Guest</th><th>Room</th><th>Check-in</th><th>Check-out</th><th>Total</th><th>Status</th></tr></thead>
    <tbody><?php $__empty_1 = true; $__currentLoopData = $recent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr><td><a href="<?php echo e(route('admin.bookings.show',$b)); ?>" class="fw-semibold text-decoration-none">#<?php echo e($b->id); ?></a></td><td><?php echo e($b->guest_name); ?></td><td><?php echo e($b->room->room_number); ?></td>
        <td><?php echo e($b->check_in->format('d M Y')); ?></td><td><?php echo e($b->check_out->format('d M Y')); ?></td><td class="fw-semibold">₹<?php echo e(number_format($b->total_cost,2)); ?></td>
        <td><span class="badge text-bg-<?php echo e($b->badge()); ?>"><?php echo e($b->status); ?></span></td></tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="7" class="text-center text-muted py-4">No bookings yet.</td></tr><?php endif; ?></tbody>
</table></div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\hotel-booking\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>