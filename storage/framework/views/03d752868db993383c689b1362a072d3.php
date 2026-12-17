<form class="row g-2 mb-3" method="GET">
    <div class="col-md-4"><input name="guest_name" value="<?php echo e(request('guest_name')); ?>" class="form-control" placeholder="Search guest name"></div>
    <div class="col-md-3"><input type="date" name="check_in" value="<?php echo e(request('check_in')); ?>" class="form-control" title="Check-in date"></div>
    <div class="col-md-3">
        <select name="status" class="form-select"><option value="">All status</option>
            <?php $__currentLoopData = \App\Models\Booking::STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php echo e(request('status') === $s ? 'selected' : ''); ?>><?php echo e($s); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <div class="col-md-2 d-grid d-md-flex gap-1"><button class="btn btn-primary">Filter</button><a href="<?php echo e(url()->current()); ?>" class="btn btn-outline-secondary">Reset</a></div>
</form>
<?php /**PATH C:\laragon\www\hotel-booking\resources\views/partials/booking_filter.blade.php ENDPATH**/ ?>