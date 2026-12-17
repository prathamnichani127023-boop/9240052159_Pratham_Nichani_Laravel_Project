<?php $__env->startSection('title','Booking History'); ?>
<?php $__env->startSection('content'); ?>
<h3 class="mb-3">Booking History</h3>
<div class="card"><div class="table-responsive"><table class="table mb-0">
<thead><tr><th>#</th><th>Room</th><th>Dates</th><th>Total</th><th>Status</th><th>Payment</th></tr></thead><tbody>
<?php $__empty_1 = true; $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
<tr><td><?php echo e($b->id); ?></td><td><?php echo e($b->room->room_number); ?></td><td><?php echo e($b->check_in->format('d M Y')); ?> → <?php echo e($b->check_out->format('d M Y')); ?></td><td>₹<?php echo e(number_format($b->total_cost,2)); ?></td>
<td><span class="badge text-bg-<?php echo e($b->badge()); ?>"><?php echo e($b->status); ?></span></td><td><?php echo e($b->payment ? $b->payment->payment_method.' — '.$b->payment->payment_status : '—'); ?></td></tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="6" class="text-center text-muted">No previous bookings.</td></tr><?php endif; ?>
</tbody></table></div></div>
<div class="mt-3"><?php echo e($bookings->links('pagination::bootstrap-5')); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\hotel-booking\resources\views/user/bookings/history.blade.php ENDPATH**/ ?>