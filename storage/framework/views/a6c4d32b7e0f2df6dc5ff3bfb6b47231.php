<?php $__env->startSection('title', $booking->exists ? 'Edit Booking' : 'Book Room'); ?>
<?php $__env->startSection('content'); ?>
<div class="card col-md-9"><div class="card-header"><?php echo e($booking->exists ? 'Edit Booking #'.$booking->id : 'Book a Room'); ?></div><div class="card-body">
<?php echo $__env->make('partials.booking_form', [
    'action' => $booking->exists ? route('user.bookings.update',$booking) : route('user.bookings.store'),
    'method' => $booking->exists ? 'PUT' : 'POST', 'admin' => false, 'isNew' => !$booking->exists], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\hotel-booking\resources\views/user/bookings/form.blade.php ENDPATH**/ ?>