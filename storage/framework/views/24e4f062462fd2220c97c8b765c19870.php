<?php $__env->startSection('title','Register'); ?>
<?php $__env->startSection('content'); ?>
<h3 class="mb-1">Create account ✨</h3><p class="text-secondary mb-4">It takes less than a minute.</p>
<form method="POST" action="<?php echo e(url('/register')); ?>"><?php echo csrf_field(); ?>
    <div class="mb-3"><label class="form-label">Full Name</label><input name="name" value="<?php echo e(old('name')); ?>" class="form-control" required autofocus></div>
    <div class="row">
        <div class="col-md-7 mb-3"><label class="form-label">Email</label><input type="email" name="email" value="<?php echo e(old('email')); ?>" class="form-control" required></div>
        <div class="col-md-5 mb-3"><label class="form-label">Contact</label><input name="phone" value="<?php echo e(old('phone')); ?>" class="form-control" required></div>
        <div class="col-md-6 mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
        <div class="col-md-6 mb-3"><label class="form-label">Confirm</label><input type="password" name="password_confirmation" class="form-control" required></div>
    </div>
    <button class="btn btn-primary w-100 py-2">Register</button>
</form>
<p class="mt-4 mb-0 text-center text-secondary">Already registered? <a href="<?php echo e(route('login')); ?>" class="fw-semibold text-decoration-none">Login</a></p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\hotel-booking\resources\views/auth/register.blade.php ENDPATH**/ ?>