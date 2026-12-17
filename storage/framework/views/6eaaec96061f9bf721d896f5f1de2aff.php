<?php $__env->startSection('title','Login'); ?>
<?php $__env->startSection('content'); ?>
<h3 class="mb-1">Welcome back 👋</h3><p class="text-secondary mb-4">Login to continue to your dashboard.</p>
<form method="POST" action="<?php echo e(url('/login')); ?>"><?php echo csrf_field(); ?>
    <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" value="<?php echo e(old('email')); ?>" class="form-control" placeholder="you@example.com" required autofocus></div>
    <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" placeholder="••••••••" required></div>
    <div class="form-check mb-4"><input type="checkbox" name="remember" class="form-check-input" id="rem"><label for="rem" class="form-check-label">Remember me</label></div>
    <button class="btn btn-primary w-100 py-2">Login</button>
</form>
<p class="mt-4 mb-0 text-center text-secondary">New here? <a href="<?php echo e(route('register')); ?>" class="fw-semibold text-decoration-none">Create an account</a></p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\hotel-booking\resources\views/auth/login.blade.php ENDPATH**/ ?>