<?php $__env->startSection('title', $room->exists ? 'Edit Room' : 'Add Room'); ?>
<?php $__env->startSection('content'); ?>
<div class="card col-md-8"><div class="card-header"><?php echo e($room->exists ? 'Edit' : 'Add'); ?> Room</div><div class="card-body">
<form method="POST" action="<?php echo e($room->exists ? route('admin.rooms.update',$room) : route('admin.rooms.store')); ?>"><?php echo csrf_field(); ?> <?php if($room->exists): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
<div class="row">
    <div class="col-md-6 mb-3"><label class="form-label">Category</label><select name="category_id" class="form-select" required>
        <option value="">-- select --</option><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($c->id); ?>" <?php echo e(old('category_id',$room->category_id)==$c->id?'selected':''); ?>><?php echo e($c->category_name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
    <div class="col-md-6 mb-3"><label class="form-label">Room Number</label><input name="room_number" value="<?php echo e(old('room_number',$room->room_number)); ?>" class="form-control" required></div>
    <div class="col-md-4 mb-3"><label class="form-label">Price per Night (₹)</label><input type="number" step="0.01" name="price" value="<?php echo e(old('price',$room->price)); ?>" class="form-control" required></div>
    <div class="col-md-4 mb-3"><label class="form-label">Capacity</label><input type="number" name="capacity" value="<?php echo e(old('capacity',$room->capacity ?? 2)); ?>" class="form-control" required></div>
    <div class="col-md-4 mb-3"><label class="form-label">Status</label><select name="status" class="form-select"><?php $__currentLoopData = ['Available','Maintenance']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php echo e(old('status',$room->status)===$s?'selected':''); ?>><?php echo e($s); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
    <div class="col-12 mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3"><?php echo e(old('description',$room->description)); ?></textarea></div>
</div>
<button class="btn btn-primary">Save</button> <a href="<?php echo e(route('admin.rooms.index')); ?>" class="btn btn-outline-secondary">Back</a>
</form></div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\hotel-booking\resources\views/admin/rooms/form.blade.php ENDPATH**/ ?>