<?php $__env->startSection('title','Bookings'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3"><h3 class="mb-0">All Bookings</h3><a href="<?php echo e(route('admin.bookings.create')); ?>" class="btn btn-primary">+ Add Booking</a></div>
<?php echo $__env->make('partials.booking_filter', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<div class="card"><div class="table-responsive"><table class="table mb-0 align-middle">
<thead><tr><th>#</th><th>Guest</th><th>Contact</th><th>Room</th><th>Check-in</th><th>Check-out</th><th>Guests</th><th>Total</th><th>Status</th><th></th></tr></thead><tbody>
<?php $__empty_1 = true; $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
<tr><td><?php echo e($b->id); ?></td><td><?php echo e($b->guest_name); ?></td><td><?php echo e($b->contact); ?></td><td><?php echo e($b->room->room_number); ?></td>
<td><?php echo e($b->check_in->format('d M Y')); ?></td><td><?php echo e($b->check_out->format('d M Y')); ?></td><td><?php echo e($b->guests); ?></td><td>₹<?php echo e(number_format($b->total_cost,2)); ?></td>
<td><span class="badge text-bg-<?php echo e($b->badge()); ?>"><?php echo e($b->status); ?></span></td>
<td class="text-nowrap"><a href="<?php echo e(route('admin.bookings.show',$b)); ?>" class="btn btn-sm btn-outline-secondary">View</a>
<a href="<?php echo e(route('admin.bookings.edit',$b)); ?>" class="btn btn-sm btn-outline-primary">Edit</a>
<?php if($b->status==='Pending'): ?><form class="d-inline" method="POST" action="<?php echo e(route('admin.bookings.status',$b)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?><input type="hidden" name="status" value="Confirmed"><button class="btn btn-sm btn-success">Confirm</button></form><?php endif; ?>
<?php if(in_array($b->status,['Pending','Confirmed'])): ?><form class="d-inline" method="POST" action="<?php echo e(route('admin.bookings.status',$b)); ?>" onsubmit="return confirm('Cancel this booking?')"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?><input type="hidden" name="status" value="Cancelled"><button class="btn btn-sm btn-warning">Cancel</button></form><?php endif; ?>
<form class="d-inline" method="POST" action="<?php echo e(route('admin.bookings.destroy',$b)); ?>" onsubmit="return confirm('Permanently delete?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="10" class="text-center text-muted">No bookings found.</td></tr><?php endif; ?>
</tbody></table></div></div>
<div class="mt-3"><?php echo e($bookings->links('pagination::bootstrap-5')); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\hotel-booking\resources\views/admin/bookings/index.blade.php ENDPATH**/ ?>