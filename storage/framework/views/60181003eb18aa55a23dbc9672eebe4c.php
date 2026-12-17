<?php $__env->startSection('title','My Bookings'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between mb-3"><h3>My Bookings</h3><a href="<?php echo e(route('user.bookings.create')); ?>" class="btn btn-primary">+ New Booking</a></div>
<?php echo $__env->make('partials.booking_filter', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<div class="card"><div class="table-responsive"><table class="table mb-0 align-middle">
<thead><tr><th>#</th><th>Guest</th><th>Room</th><th>Check-in</th><th>Check-out</th><th>Total</th><th>Status</th><th></th></tr></thead><tbody>
<?php $__empty_1 = true; $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
<tr><td><?php echo e($b->id); ?></td><td><?php echo e($b->guest_name); ?></td><td><?php echo e($b->room->room_number); ?></td><td><?php echo e($b->check_in->format('d M Y')); ?></td><td><?php echo e($b->check_out->format('d M Y')); ?></td>
<td>₹<?php echo e(number_format($b->total_cost,2)); ?></td><td><span class="badge text-bg-<?php echo e($b->badge()); ?>"><?php echo e($b->status); ?></span></td>
<td class="text-nowrap"><a href="<?php echo e(route('user.bookings.show',$b)); ?>" class="btn btn-sm btn-outline-secondary">View</a>
<?php if($b->payment && $b->payment->isPayable()): ?><a href="<?php echo e(route('user.payments.show',$b->payment)); ?>" class="btn btn-sm btn-success">Pay</a><?php endif; ?>
<?php if(in_array($b->status,['Pending','Confirmed'])): ?>
<a href="<?php echo e(route('user.bookings.edit',$b)); ?>" class="btn btn-sm btn-outline-primary">Edit</a>
<form class="d-inline" method="POST" action="<?php echo e(route('user.bookings.cancel',$b)); ?>" onsubmit="return confirm('Cancel this booking?')"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?><button class="btn btn-sm btn-outline-danger">Cancel</button></form><?php endif; ?></td></tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="8" class="text-center text-muted">No bookings found.</td></tr><?php endif; ?>
</tbody></table></div></div>
<div class="mt-3"><?php echo e($bookings->links('pagination::bootstrap-5')); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/claude/hotel-booking/resources/views/user/bookings/index.blade.php ENDPATH**/ ?>