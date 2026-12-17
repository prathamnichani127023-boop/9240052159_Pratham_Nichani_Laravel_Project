<?php $__env->startSection('title','Rooms'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between mb-3"><h3>Rooms</h3><a href="<?php echo e(route('admin.rooms.create')); ?>" class="btn btn-primary">+ Add Room</a></div>
<form class="row g-2 mb-3" method="GET">
    <div class="col-md-4"><input name="q" value="<?php echo e(request('q')); ?>" class="form-control" placeholder="Room number"></div>
    <div class="col-md-3"><select name="category_id" class="form-select"><option value="">All categories</option><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($c->id); ?>" <?php echo e(request('category_id')==$c->id?'selected':''); ?>><?php echo e($c->category_name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
    <div class="col-md-2"><button class="btn btn-secondary">Search</button></div>
</form>
<div class="card"><div class="table-responsive"><table class="table mb-0 align-middle">
<thead><tr><th>Room</th><th>Category</th><th>Price/Night</th><th>Capacity</th><th>Status</th><th></th></tr></thead><tbody>
<?php $__currentLoopData = $rooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<tr><td><?php echo e($r->room_number); ?></td><td><?php echo e($r->category->category_name); ?></td><td>₹<?php echo e(number_format($r->price,2)); ?></td><td><?php echo e($r->capacity); ?></td>
<td><span class="badge text-bg-<?php echo e($r->status==='Available'?'success':'secondary'); ?>"><?php echo e($r->status); ?></span></td>
<td class="text-nowrap">
<form class="d-inline" method="POST" action="<?php echo e(route('admin.rooms.toggle',$r)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?><button class="btn btn-sm btn-outline-secondary">Toggle</button></form>
<a href="<?php echo e(route('admin.rooms.edit',$r)); ?>" class="btn btn-sm btn-outline-primary">Edit</a>
<form class="d-inline" method="POST" action="<?php echo e(route('admin.rooms.destroy',$r)); ?>" onsubmit="return confirm('Delete this room?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tbody></table></div></div>
<div class="mt-3"><?php echo e($rooms->links('pagination::bootstrap-5')); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\hotel-booking\resources\views/admin/rooms/index.blade.php ENDPATH**/ ?>