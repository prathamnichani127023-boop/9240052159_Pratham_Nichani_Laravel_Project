<?php $__env->startSection('title','Categories'); ?>
<?php $__env->startSection('content'); ?>
<div class="row g-4">
<div class="col-md-4"><div class="card"><div class="card-header">Add Category</div><div class="card-body">
    <form method="POST" action="<?php echo e(route('admin.categories.store')); ?>"><?php echo csrf_field(); ?>
        <div class="mb-3"><label class="form-label">Name</label><input name="category_name" value="<?php echo e(old('category_name')); ?>" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3"><?php echo e(old('description')); ?></textarea></div>
        <button class="btn btn-primary">Add</button>
    </form></div></div></div>
<div class="col-md-8"><div class="card"><div class="card-header">Categories</div>
<table class="table mb-0 align-middle"><thead><tr><th>Name</th><th>Description</th><th>Rooms</th><th></th></tr></thead><tbody>
<?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<tr><td><?php echo e($c->category_name); ?></td><td><?php echo e($c->description); ?></td><td><?php echo e($c->rooms_count); ?></td>
<td class="text-nowrap"><a href="<?php echo e(route('admin.categories.edit',$c)); ?>" class="btn btn-sm btn-outline-primary">Edit</a>
<form class="d-inline" method="POST" action="<?php echo e(route('admin.categories.destroy',$c)); ?>" onsubmit="return confirm('Delete this category?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tbody></table></div>
<div class="mt-3"><?php echo e($categories->links('pagination::bootstrap-5')); ?></div></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\hotel-booking\resources\views/admin/categories/index.blade.php ENDPATH**/ ?>