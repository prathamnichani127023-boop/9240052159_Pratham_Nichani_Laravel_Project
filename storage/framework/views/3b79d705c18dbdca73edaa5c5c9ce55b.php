<?php $__env->startSection('title','Customers'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3"><h3 class="mb-0">Customers</h3><a href="<?php echo e(route('admin.customers.create')); ?>" class="btn btn-primary">+ Add Customer</a></div>
<form class="row g-2 mb-3" method="GET"><div class="col-md-5"><input name="q" value="<?php echo e(request('q')); ?>" class="form-control" placeholder="Search name, email or phone"></div><div class="col-md-2"><button class="btn btn-secondary">Search</button></div></form>
<div class="card"><div class="table-responsive"><table class="table mb-0 align-middle">
<thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Bookings</th><th>Joined</th><th></th></tr></thead><tbody>
<?php $__empty_1 = true; $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
<tr><td><?php echo e($c->name); ?></td><td><?php echo e($c->email); ?></td><td><?php echo e($c->phone); ?></td><td><?php echo e($c->bookings_count); ?></td><td><?php echo e($c->created_at->format('d M Y')); ?></td>
<td class="text-nowrap"><a href="<?php echo e(route('admin.customers.edit',$c)); ?>" class="btn btn-sm btn-outline-primary">Edit</a>
<form class="d-inline" method="POST" action="<?php echo e(route('admin.customers.destroy',$c)); ?>" onsubmit="return confirm('Delete this customer?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="6" class="text-center text-muted">No customers found.</td></tr><?php endif; ?>
</tbody></table></div></div>
<div class="mt-3"><?php echo e($customers->links('pagination::bootstrap-5')); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\hotel-booking\resources\views/admin/customers/index.blade.php ENDPATH**/ ?>