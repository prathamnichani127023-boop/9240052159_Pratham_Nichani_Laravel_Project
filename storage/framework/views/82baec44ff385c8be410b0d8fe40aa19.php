<?php $__env->startSection('title','Rooms'); ?>
<?php $__env->startSection('content'); ?>
<form class="card card-body mb-4" method="GET"><div class="row g-2 align-items-end">
    <div class="col-md-3"><label class="form-label">Category</label><select name="category_id" class="form-select"><option value="">All categories</option><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($c->id); ?>" <?php echo e(request('category_id')==$c->id?'selected':''); ?>><?php echo e($c->category_name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
    <div class="col-md-2"><label class="form-label">Check-in</label><input type="date" name="check_in" value="<?php echo e(request('check_in')); ?>" class="form-control"></div>
    <div class="col-md-2"><label class="form-label">Check-out</label><input type="date" name="check_out" value="<?php echo e(request('check_out')); ?>" class="form-control"></div>
    <div class="col-md-2"><label class="form-label">Guests</label><input type="number" min="1" name="guests" value="<?php echo e(request('guests')); ?>" class="form-control"></div>
    <div class="col-md-3 d-flex gap-2"><button class="btn btn-primary flex-fill">Check Availability</button><a href="<?php echo e(route('user.rooms.index')); ?>" class="btn btn-outline-secondary">Reset</a></div>
</div></form>
<div class="rooms-grid stagger">
<?php $__empty_1 = true; $__currentLoopData = $rooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
<article class="room-card g<?php echo e($r->category_id % 4); ?>" style="--i:<?php echo e($loop->index); ?>">
    <div class="room-top">
        <span class="status badge text-bg-<?php echo e($r->is_free?'success':'danger'); ?>" style="background:rgb(255 255 255 / .92)!important"><?php echo e($r->is_free ? 'Available' : ($r->status==='Maintenance'?'Maintenance':'Booked')); ?></span>
        <div class="cat"><?php echo e($r->category->category_name); ?></div><div class="no">Room <?php echo e($r->room_number); ?></div>
    </div>
    <div class="room-body">
        <div class="price">₹<?php echo e(number_format($r->price)); ?> <small>/ night</small></div>
        <div class="chips"><span class="chip">👥 up to <?php echo e($r->capacity); ?></span><span class="chip"><?php echo e($r->category->category_name); ?></span></div>
        <p class="small text-secondary mb-0"><?php echo e(\Illuminate\Support\Str::limit($r->description, 90)); ?></p>
    </div>
    <div class="room-foot">
        <a href="<?php echo e(route('user.rooms.show',$r)); ?>" class="btn btn-outline-secondary btn-sm flex-fill">Details</a>
        <?php if($r->is_free): ?><a href="<?php echo e(route('user.bookings.create',['room_id'=>$r->id,'check_in'=>request('check_in'),'check_out'=>request('check_out')])); ?>" class="btn btn-primary btn-sm flex-fill">Book now</a><?php endif; ?>
    </div>
</article>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><p class="text-muted">No rooms found.</p><?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\hotel-booking\resources\views/user/rooms/index.blade.php ENDPATH**/ ?>