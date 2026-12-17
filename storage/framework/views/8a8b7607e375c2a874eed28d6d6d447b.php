<?php $__env->startSection('title','Profile'); ?>
<?php $__env->startSection('content'); ?>
<div class="row g-4">
<div class="col-md-6"><div class="card"><div class="card-header">Profile</div><div class="card-body">
<form method="POST" action="<?php echo e(route('user.profile.update')); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
    <div class="mb-3"><label class="form-label">Name</label><input name="name" value="<?php echo e(old('name',$user->name)); ?>" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" value="<?php echo e(old('email',$user->email)); ?>" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Phone</label><input name="phone" value="<?php echo e(old('phone',$user->phone)); ?>" class="form-control" required></div>
    <button class="btn btn-primary">Update Profile</button>
</form></div></div></div>
<div class="col-md-6"><div class="card"><div class="card-header">Change Password</div><div class="card-body">
<form method="POST" action="<?php echo e(route('user.profile.password')); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
    <div class="mb-3"><label class="form-label">Current Password</label><input type="password" name="current_password" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">New Password</label><input type="password" name="password" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Confirm New Password</label><input type="password" name="password_confirmation" class="form-control" required></div>
    <button class="btn btn-warning">Change Password</button>
</form></div></div></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\hotel-booking\resources\views/user/profile/edit.blade.php ENDPATH**/ ?>