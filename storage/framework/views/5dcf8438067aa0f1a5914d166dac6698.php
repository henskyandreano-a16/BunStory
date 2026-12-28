<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk <?php echo e($order->code); ?></title>
    <style>
        body { font-family: monospace; max-width: 280px; margin: 10px auto; }
        td:last-child { text-align: right; }
        table { width: 100%; }
    </style>
</head>
<body onload="window.print()">
    <h2 style="text-align:center">Bun Story</h2>
    <p><?php echo e($order->code); ?><br><?php echo e($order->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i')); ?><br><?php echo e($order->customer_name); ?></p>
    <hr>
    <table>
        <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr><td><?php echo e($i->qty); ?>x <?php echo e($i->product_name); ?></td><td><?php echo e(number_format($i->price * $i->qty, 0, ',', '.')); ?></td></tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <tr><td><b>TOTAL</b></td><td><b><?php echo e(number_format($order->total, 0, ',', '.')); ?></b></td></tr>
    </table>
    <?php if($order->custom): ?>
        <p>Custom: <?php echo e(implode(', ', $order->custom)); ?></p>
    <?php endif; ?>
    <hr>
    <p><?php echo e(\App\Models\Order::PAYMENT[$order->payment_method]); ?> - <?php echo e(\App\Models\Order::PAYMENT_STATUS[$order->payment_status]); ?></p>
    <p style="text-align:center">Terima kasih!</p>
</body>
</html>
<?php /**PATH D:\BunStory_App\toko-takeaway\resources\views/admin/receipt.blade.php ENDPATH**/ ?>