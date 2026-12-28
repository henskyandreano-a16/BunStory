<?php $__env->startSection('content'); ?>
<a href="<?php echo e(route('admin.index')); ?>" class="underline">&larr; Kembali ke Admin</a>

<div class="card my-4">
    <h1 class="text-2xl font-bold"><?php echo e($order->code); ?></h1>
    <p><?php echo e($order->customer_name); ?> &middot; <?php echo e($order->phone); ?></p>
    <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <p><?php echo e($item->qty); ?>x <?php echo e($item->product_name); ?></p>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <p class="font-bold">Total: Rp <?php echo e(number_format($order->total, 0, ',', '.')); ?></p>

    <?php echo $__env->make('admin.cancel-info', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <form method="POST" action="<?php echo e(route('admin.order.update', $order)); ?>" class="mt-3">
        <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
        <label>Status Pembayaran</label>
        <select name="payment_status" class="input">
            <?php $__currentLoopData = \App\Models\Order::PAYMENT_STATUS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($k); ?>" <?php if($order->payment_status === $k): echo 'selected'; endif; ?> <?php if($k === 'ditolak' && $order->payment_status !== $k): echo 'disabled'; endif; ?>><?php echo e($v); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <label>Status Pesanan</label>
        <select name="status" class="input">
            <?php $__currentLoopData = \App\Models\Order::STATUS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($k); ?>" <?php if($order->status === $k): echo 'selected'; endif; ?>><?php echo e($v); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <button class="btn w-full">Update Status</button>
    </form>
    <?php if($order->payment_proof): ?>
        <a href="<?php echo e(route('admin.order.proof', $order)); ?>" target="_blank" class="btn-light mt-3">Lihat Bukti</a>
    <?php endif; ?>
    <?php echo $__env->make('admin.reject', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</div>

<?php echo $__env->make('chat', ['url' => route('admin.chat', $order), 'me' => 'admin', 'title' => 'Chat dengan Pembeli'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\BunStory_App\toko-takeaway\resources\views/admin/chat.blade.php ENDPATH**/ ?>