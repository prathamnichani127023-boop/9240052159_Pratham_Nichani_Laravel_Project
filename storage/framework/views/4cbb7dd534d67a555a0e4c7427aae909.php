<?php $__env->startSection('title','Payments'); ?>
<?php $__env->startSection('content'); ?>
<h3 class="mb-3">Payments</h3>
<form class="row g-2 mb-3" method="GET"><div class="col-md-3"><select name="payment_status" class="form-select"><option value="">All status</option><?php $__currentLoopData = ['Pending','Paid','Failed','Refunded']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php echo e(request('payment_status')===$s?'selected':''); ?>><?php echo e($s); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div><div class="col-md-2"><button class="btn btn-secondary">Filter</button></div></form>
<div class="card"><div class="table-responsive"><table class="table mb-0 align-middle">
<thead><tr><th>#</th><th>Booking</th><th>Guest</th><th>Amount</th><th>Method</th><th>Status</th><th>Date</th><th></th></tr></thead><tbody>
<?php $__empty_1 = true; $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
<tr>
<td><?php echo e($p->id); ?></td><td><a href="<?php echo e(route('admin.bookings.show',$p->booking_id)); ?>">#<?php echo e($p->booking_id); ?></a></td><td><?php echo e($p->booking->guest_name); ?></td><td>₹<?php echo e(number_format($p->amount,2)); ?></td>
<td><select form="pf<?php echo e($p->id); ?>" name="payment_method" class="form-select form-select-sm"><?php $__currentLoopData = ['Cash','UPI','Card']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php echo e($p->payment_method===$m?'selected':''); ?>><?php echo e($m); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></td>
<td><select form="pf<?php echo e($p->id); ?>" name="payment_status" class="form-select form-select-sm"><?php $__currentLoopData = ['Pending','Paid','Failed','Refunded']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php echo e($p->payment_status===$s?'selected':''); ?>><?php echo e($s); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></td>
<td><?php echo e(optional($p->payment_date)->format('d M Y') ?? '—'); ?></td><td><form id="pf<?php echo e($p->id); ?>" method="POST" action="<?php echo e(route('admin.payments.update',$p)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?><button class="btn btn-sm btn-primary">Save</button></form></td></tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="8" class="text-center text-muted">No payments.</td></tr><?php endif; ?>
</tbody></table></div></div>
<div class="mt-3"><?php echo e($payments->links('pagination::bootstrap-5')); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\hotel-booking\resources\views/admin/payments/index.blade.php ENDPATH**/ ?>