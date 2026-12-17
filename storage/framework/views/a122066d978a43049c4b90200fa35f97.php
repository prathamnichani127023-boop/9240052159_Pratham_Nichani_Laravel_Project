<?php $__env->startSection('title','Room '.$room->room_number); ?>
<?php $__env->startSection('content'); ?>
<div class="card col-md-8"><div class="card-body">
    <h4>Room <?php echo e($room->room_number); ?> <span class="badge text-bg-<?php echo e($room->status==='Available'?'success':'secondary'); ?>"><?php echo e($room->status); ?></span></h4>
    <p class="text-muted"><?php echo e($room->category->category_name); ?> · up to <?php echo e($room->capacity); ?> guests · ₹<?php echo e(number_format($room->price,2)); ?> / night</p>
    <p><?php echo e($room->description); ?></p>
    <h6>Already booked dates</h6>
    <?php $__empty_1 = true; $__currentLoopData = $booked; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><div class="small"><?php echo e($b->check_in->format('d M Y')); ?> → <?php echo e($b->check_out->format('d M Y')); ?></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><div class="small text-muted">No upcoming bookings — fully free.</div><?php endif; ?>
    <div class="mt-3"><?php if($room->status==='Available'): ?><a href="<?php echo e(route('user.bookings.create',['room_id'=>$room->id])); ?>" class="btn btn-primary">Book this room</a><?php endif; ?>
    <a href="<?php echo e(route('user.rooms.index')); ?>" class="btn btn-outline-secondary">Back</a></div>
</div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\hotel-booking\resources\views/user/rooms/show.blade.php ENDPATH**/ ?>