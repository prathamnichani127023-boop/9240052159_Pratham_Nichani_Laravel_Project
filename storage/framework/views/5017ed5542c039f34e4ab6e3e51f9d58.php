<?php $__env->startSection('title','Add Booking'); ?>
<?php $__env->startSection('content'); ?>
<div class="card col-md-9"><div class="card-header">Add Booking</div><div class="card-body">
<?php echo $__env->make('partials.booking_form', ['action'=>route('admin.bookings.store'),'method'=>'POST','admin'=>true,'isNew'=>true], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\hotel-booking\resources\views/admin/bookings/create.blade.php ENDPATH**/ ?>