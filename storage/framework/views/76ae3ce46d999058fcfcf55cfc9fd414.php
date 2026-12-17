<?php $__env->startSection('title','Payments'); ?>
<?php $__env->startSection('content'); ?>
<h3 class="mb-3">My Payments</h3>
<div class="stats mb-4">
    <div class="stat-card" style="--g1:#f97316;--g2:#f59e0b"><div class="k">Amount due</div><div class="v">₹<?php echo e(number_format($due,2)); ?></div><span class="ico">⏳</span></div>
    <div class="stat-card" style="--g1:#10b981;--g2:#14b8a6"><div class="k">Total paid</div><div class="v">₹<?php echo e(number_format($paid,2)); ?></div><span class="ico">✅</span></div>
</div>
<form class="row g-2 mb-3" method="GET"><div class="col-md-3">
    <select name="payment_status" class="form-select" onchange="this.form.submit()">
        <option value="">All statuses</option>
        <?php $__currentLoopData = ['Pending','Paid','Failed','Refunded']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php echo e(request('payment_status') === $s ? 'selected' : ''); ?>><?php echo e($s); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select></div></form>
<div class="card"><div class="table-responsive"><table class="table mb-0 align-middle">
<thead><tr><th>Booking</th><th>Room</th><th>Amount</th><th>Method</th><th>Status</th><th>Date</th><th></th></tr></thead><tbody>
<?php $__empty_1 = true; $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
<tr><td><a href="<?php echo e(route('user.bookings.show',$p->booking)); ?>" class="fw-semibold text-decoration-none">#<?php echo e($p->booking_id); ?></a></td>
<td><?php echo e($p->booking->room->room_number); ?></td><td class="fw-semibold">₹<?php echo e(number_format($p->amount,2)); ?></td><td><?php echo e($p->payment_method); ?></td>
<td><span class="badge text-bg-<?php echo e($p->badge()); ?>"><?php echo e($p->payment_status); ?></span></td>
<td><?php echo e($p->payment_date ? $p->payment_date->format('d M Y') : '—'); ?></td>
<td class="text-nowrap">
<?php if($p->isPayable()): ?><a href="<?php echo e(route('user.payments.show',$p)); ?>" class="btn btn-sm btn-primary">Pay now</a>
<?php else: ?><a href="<?php echo e(route('user.payments.show',$p)); ?>" class="btn btn-sm btn-outline-secondary"><?php echo e($p->payment_status === 'Paid' ? 'Receipt' : 'View'); ?></a><?php endif; ?></td></tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="7" class="text-center text-muted py-4">No payments found.</td></tr><?php endif; ?>
</tbody></table></div></div>
<div class="mt-3"><?php echo e($payments->links('pagination::bootstrap-5')); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/claude/hotel-booking/resources/views/user/payments/index.blade.php ENDPATH**/ ?>