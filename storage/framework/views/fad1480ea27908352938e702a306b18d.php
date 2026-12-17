<?php $__env->startSection('title','Payment · Booking #'.$payment->booking_id); ?>
<?php $__env->startSection('content'); ?>
<?php $b = $payment->booking; $canPay = $payment->isPayable(); ?>
<div class="row g-4">
<div class="col-lg-5"><div class="card h-100">
    <div class="card-header d-flex justify-content-between">Booking #<?php echo e($b->id); ?> <span class="badge text-bg-<?php echo e($payment->badge()); ?>"><?php echo e($payment->payment_status); ?></span></div>
    <div class="card-body"><dl class="row mb-0">
        <dt class="col-5">Room</dt><dd class="col-7"><?php echo e($b->room->room_number); ?> (<?php echo e($b->room->category->category_name); ?>)</dd>
        <dt class="col-5">Stay</dt><dd class="col-7"><?php echo e($b->check_in->format('d M Y')); ?> → <?php echo e($b->check_out->format('d M Y')); ?> (<?php echo e($b->nights); ?> nights)</dd>
        <dt class="col-5">Booking status</dt><dd class="col-7"><span class="badge text-bg-<?php echo e($b->badge()); ?>"><?php echo e($b->status); ?></span></dd>
        <dt class="col-5">Amount</dt><dd class="col-7 fs-5 fw-bold">₹<?php echo e(number_format($payment->amount,2)); ?></dd>
        <?php if($payment->payment_status === 'Paid'): ?>
        <dt class="col-5">Method</dt><dd class="col-7"><?php echo e($payment->payment_method); ?></dd>
        <dt class="col-5">Paid on</dt><dd class="col-7"><?php echo e(optional($payment->payment_date)->format('d M Y')); ?></dd>
        <dt class="col-5">Transaction ID</dt><dd class="col-7"><code><?php echo e($payment->transaction_id ?? '—'); ?></code></dd>
        <?php endif; ?>
    </dl></div>
    <div class="card-footer">
        <?php if($payment->payment_status === 'Paid'): ?><button type="button" onclick="window.print()" class="btn btn-outline-dark">Print receipt</button><?php endif; ?>
        <a href="<?php echo e(route('user.payments.index')); ?>" class="btn btn-outline-secondary">All payments</a>
    </div>
</div></div>

<div class="col-lg-7">
<?php if($canPay): ?>
<div class="card"><div class="card-header">Make Payment</div><div class="card-body text-center py-5">
    <div class="text-secondary">Amount to pay</div>
    <div class="display-5 fw-bold mb-4">₹<?php echo e(number_format($payment->amount,2)); ?></div>
    <form method="POST" action="<?php echo e(route('user.payments.pay',$payment)); ?>" onsubmit="this.querySelector('button').disabled=true"><?php echo csrf_field(); ?>
        <button class="btn btn-success btn-lg px-5">Pay ₹<?php echo e(number_format($payment->amount,2)); ?></button>
    </form>
</div></div>
<?php elseif($payment->payment_status === 'Paid'): ?>
<div class="alert alert-success">Payment received. Thank you!</div>
<?php elseif($payment->payment_status === 'Refunded'): ?>
<div class="alert alert-secondary">This payment was refunded.</div>
<?php else: ?>
<div class="alert alert-secondary">This payment can no longer be made because the booking is <b><?php echo e($b->status); ?></b>.</div>
<?php endif; ?>
</div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\hotel-booking\resources\views/user/payments/show.blade.php ENDPATH**/ ?>