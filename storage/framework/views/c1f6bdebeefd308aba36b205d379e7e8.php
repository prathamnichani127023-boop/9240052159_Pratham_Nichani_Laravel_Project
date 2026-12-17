<?php $__env->startSection('title','Reports'); ?>
<?php $__env->startSection('content'); ?>
<h3 class="mb-3">Reports</h3>
<form class="row g-2 mb-4" method="GET">
    <div class="col-md-3"><input type="date" name="from" value="<?php echo e($from); ?>" class="form-control"></div>
    <div class="col-md-3"><input type="date" name="to" value="<?php echo e($to); ?>" class="form-control"></div>
    <div class="col-md-3"><button class="btn btn-primary">Generate</button> <a href="<?php echo e(route('admin.reports')); ?>" class="btn btn-outline-secondary">Reset</a> <button type="button" onclick="window.print()" class="btn btn-outline-dark">Print</button></div>
</form>
<?php echo $__env->make('partials.chart_assets', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<div class="row g-4 mb-4">
    <div class="col-lg-6"><div class="card h-100"><div class="card-header">Bookings per day <small class="text-muted ms-2"><?php echo e($graphRange); ?></small></div>
        <div class="card-body"><div style="position:relative;height:260px"><canvas data-chart="<?php echo e(json_encode($charts['bookings'])); ?>"></canvas></div></div></div></div>
    <div class="col-lg-6"><div class="card h-100"><div class="card-header">Revenue per day (Paid) <small class="text-muted ms-2"><?php echo e($graphRange); ?></small></div>
        <div class="card-body"><div style="position:relative;height:260px"><canvas data-chart="<?php echo e(json_encode($charts['revenue'])); ?>"></canvas></div></div></div></div>
</div>
<div class="row g-4">
<div class="col-md-6"><div class="card"><div class="card-header">Booking Report — Total: <?php echo e($totalBookings); ?></div>
<table class="table mb-0"><thead><tr><th>Status</th><th>Count</th><th>Value</th></tr></thead><tbody>
<?php $__currentLoopData = $byStatus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr><td><?php echo e($r->status); ?></td><td><?php echo e($r->c); ?></td><td>₹<?php echo e(number_format($r->s,2)); ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tbody></table></div></div>
<div class="col-md-6"><div class="card"><div class="card-header">Payment Report</div>
<table class="table mb-0"><thead><tr><th>Status</th><th>Count</th><th>Amount</th></tr></thead><tbody>
<?php $__currentLoopData = $payByStatus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr><td><?php echo e($r->payment_status); ?></td><td><?php echo e($r->c); ?></td><td>₹<?php echo e(number_format($r->s,2)); ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tbody></table></div></div>
<div class="col-12"><div class="card"><div class="card-header">Room Availability Today (<?php echo e(now()->format('d M Y')); ?>)</div>
<div class="card-body d-flex flex-wrap gap-2">
<?php $__currentLoopData = $rooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><span class="badge fs-6 text-bg-<?php echo e(['Available'=>'success','Occupied'=>'danger','Maintenance'=>'secondary'][$r->state]); ?>"><?php echo e($r->room_number); ?> · <?php echo e($r->category->category_name); ?> · <?php echo e($r->state); ?></span><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div></div></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\hotel-booking\resources\views/admin/reports.blade.php ENDPATH**/ ?>