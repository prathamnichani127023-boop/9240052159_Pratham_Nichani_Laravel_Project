<?php $__env->startSection('title','Add Customer'); ?>
<?php $__env->startSection('content'); ?>
<div class="card col-md-6"><div class="card-header">Add Customer</div><div class="card-body">
<form method="POST" action="<?php echo e(route('admin.customers.store')); ?>"><?php echo csrf_field(); ?>
    <div class="mb-3"><label class="form-label">Name</label><input name="name" value="<?php echo e(old('name')); ?>" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" value="<?php echo e(old('email')); ?>" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Phone</label><input name="phone" value="<?php echo e(old('phone')); ?>" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" minlength="8" autocomplete="new-password" required><div class="form-text">Minimum 8 characters. Share it with the customer so they can log in.</div></div>
    <div class="mb-3"><label class="form-label">Confirm Password</label><input type="password" name="password_confirmation" class="form-control" minlength="8" autocomplete="new-password" required></div>
    <button class="btn btn-primary">Add Customer</button> <a href="<?php echo e(route('admin.customers.index')); ?>" class="btn btn-outline-secondary">Back</a>
</form></div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\hotel-booking\resources\views/admin/customers/create.blade.php ENDPATH**/ ?>