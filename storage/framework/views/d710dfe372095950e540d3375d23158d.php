
<form method="POST" action="<?php echo e($action); ?>" data-booking-form><?php echo csrf_field(); ?> <?php if($method !== 'POST'): ?> <?php echo method_field($method); ?> <?php endif; ?>
<div class="row">
    <?php if($admin && $isNew): ?>
    <div class="col-md-12 mb-3">
        <label class="form-label">Customer</label>
        <select name="user_id" class="form-select" required data-customer-select>
            <option value="">-- select customer --</option>
            <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($c->id); ?>" data-name="<?php echo e($c->name); ?>" data-phone="<?php echo e($c->phone); ?>" <?php echo e(old('user_id') == $c->id ? 'selected' : ''); ?>><?php echo e($c->name); ?> (<?php echo e($c->phone); ?>)</option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <div class="form-text">The booking is linked to this customer's account. <a href="<?php echo e(route('admin.customers.create')); ?>">+ Add a new customer</a></div>
    </div>
    <?php endif; ?>
    <div class="col-md-6 mb-3">
        <label class="form-label">Room</label>
        <select name="room_id" class="form-select" required>
            <option value="">-- select room --</option>
            <?php $__currentLoopData = $rooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($r->id); ?>" data-price="<?php echo e($r->price); ?>" data-cap="<?php echo e($r->capacity); ?>" <?php echo e(old('room_id', $booking->room_id) == $r->id ? 'selected' : ''); ?>>
                    Room <?php echo e($r->room_number); ?> — <?php echo e($r->category->category_name ?? ''); ?> (₹<?php echo e(number_format($r->price)); ?>/night, max <?php echo e($r->capacity); ?>)
                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <div class="col-md-6 mb-3"><label class="form-label">Guest Name</label><input name="guest_name" class="form-control" value="<?php echo e(old('guest_name', $booking->guest_name)); ?>" required></div>
    <div class="col-md-6 mb-3"><label class="form-label">Contact</label><input name="contact" class="form-control" value="<?php echo e(old('contact', $booking->contact)); ?>" required></div>
    <div class="col-md-6 mb-3"><label class="form-label">Number of Guests</label><input type="number" min="1" name="guests" class="form-control" value="<?php echo e(old('guests', $booking->guests ?? 1)); ?>" required></div>
    <div class="col-md-6 mb-3"><label class="form-label">Check-in</label><input type="date" name="check_in" class="form-control" value="<?php echo e(old('check_in', optional($booking->check_in)->format('Y-m-d') ?? request('check_in'))); ?>" required></div>
    <div class="col-md-6 mb-3"><label class="form-label">Check-out</label><input type="date" name="check_out" class="form-control" value="<?php echo e(old('check_out', optional($booking->check_out)->format('Y-m-d') ?? request('check_out'))); ?>" required></div>
    <?php if($admin): ?>
        <div class="col-md-6 mb-3"><label class="form-label">Status</label>
            <select name="status" class="form-select"><?php $__currentLoopData = ($isNew ? ['Pending','Confirmed','Checked In'] : \App\Models\Booking::STATUSES); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php echo e(old('status', $booking->status ?? ($isNew ? 'Confirmed' : null)) === $s ? 'selected' : ''); ?>><?php echo e($s); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
        </div>
        <?php if($isNew): ?>
        <div class="col-md-6 mb-3"><label class="form-label">Payment Method</label>
            <select name="payment_method" class="form-select"><?php $__currentLoopData = ['Cash','UPI','Card']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php echo e(old('payment_method') === $m ? 'selected' : ''); ?>><?php echo e($m); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
        </div>
        <?php endif; ?>
    <?php elseif($isNew): ?>
        <div class="col-md-6 mb-3"><label class="form-label">Payment Method</label>
            <select name="payment_method" class="form-select"><?php $__currentLoopData = ['Cash','UPI','Card']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php echo e(old('payment_method') === $m ? 'selected' : ''); ?>><?php echo e($m); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
        </div>
    <?php endif; ?>
</div>
<div class="summary"><div>Nights<br><b id="sumNights">—</b></div><div>Estimated total<br><b id="sumTotal">—</b></div><div class="err" id="sumErr" hidden></div></div>
<button class="btn btn-primary">Save</button>
<a href="<?php echo e(url()->previous()); ?>" class="btn btn-outline-secondary">Back</a>
</form>
<?php /**PATH C:\laragon\www\hotel-booking\resources\views/partials/booking_form.blade.php ENDPATH**/ ?>