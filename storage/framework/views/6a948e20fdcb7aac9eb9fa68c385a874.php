<?php $__env->startSection('title','Booking #'.$booking->id); ?>
<?php $__env->startSection('content'); ?>
<div class="card col-md-8"><div class="card-header d-flex justify-content-between">Booking #<?php echo e($booking->id); ?> <span class="badge text-bg-<?php echo e($booking->badge()); ?>"><?php echo e($booking->status); ?></span></div>
<div class="card-body"><dl class="row mb-0">
    <dt class="col-sm-4">Guest</dt><dd class="col-sm-8"><?php echo e($booking->guest_name); ?> (<?php echo e($booking->contact); ?>)</dd>
    <dt class="col-sm-4">Room</dt><dd class="col-sm-8"><?php echo e($booking->room->room_number); ?> (<?php echo e($booking->room->category->category_name); ?>)</dd>
    <dt class="col-sm-4">Stay</dt><dd class="col-sm-8"><?php echo e($booking->check_in->format('d M Y')); ?> → <?php echo e($booking->check_out->format('d M Y')); ?> (<?php echo e($booking->nights); ?> nights)</dd>
    <dt class="col-sm-4">Guests</dt><dd class="col-sm-8"><?php echo e($booking->guests); ?></dd>
    <dt class="col-sm-4">Total Cost</dt><dd class="col-sm-8">₹<?php echo e(number_format($booking->total_cost,2)); ?></dd>
    <dt class="col-sm-4">Payment</dt><dd class="col-sm-8"><?php echo e($booking->payment ? $booking->payment->payment_method.' — '.$booking->payment->payment_status : '—'); ?></dd>
</dl></div>
<div class="card-footer">
<?php if($booking->payment && $booking->payment->isPayable()): ?><a href="<?php echo e(route('user.payments.show',$booking->payment)); ?>" class="btn btn-success">Pay now</a>
<?php elseif($booking->payment): ?><a href="<?php echo e(route('user.payments.show',$booking->payment)); ?>" class="btn btn-outline-success">Payment details</a><?php endif; ?>
<?php if(in_array($booking->status,['Pending','Confirmed'])): ?><a href="<?php echo e(route('user.bookings.edit',$booking)); ?>" class="btn btn-primary">Edit</a>
<form class="d-inline" method="POST" action="<?php echo e(route('user.bookings.cancel',$booking)); ?>" onsubmit="return confirm('Cancel this booking?')"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?><button class="btn btn-danger">Cancel Booking</button></form><?php endif; ?>
<a href="<?php echo e(route('user.bookings.index')); ?>" class="btn btn-outline-secondary">Back</a></div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\hotel-booking\resources\views/user/bookings/show.blade.php ENDPATH**/ ?>