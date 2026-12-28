<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Closing <?php echo e($date); ?></title>
    <style>
        body { font-family: monospace; max-width: 320px; margin: 10px auto; }
        table { width: 100%; }
        td:last-child { text-align: right; }
    </style>
</head>
<body onload="window.print()">
    <?php $rp = fn ($n) => number_format($n, 0, ',', '.'); ?>
    <h2 style="text-align:center">Bun Story<br>Closing Harian</h2>
    <p style="text-align:center"><?php echo e($label); ?></p>
    <hr>
    <table>
        <?php $__currentLoopData = $sold; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $name => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr><td><?php echo e($row['qty']); ?>x <?php echo e($name); ?></td><td><?php echo e($rp($row['total'])); ?></td></tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </table>
    <hr>
    <table>
        <?php $__currentLoopData = \App\Models\Order::PAYMENT; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr><td><?php echo e($name); ?></td><td><?php echo e($rp($methods[$key])); ?></td></tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <tr><td><b>TOTAL PENJUALAN</b></td><td><b><?php echo e($rp($total)); ?></b></td></tr>
        <tr><td>Pesanan masuk</td><td><?php echo e($orders->count()); ?></td></tr>
        <tr><td>Selesai</td><td><?php echo e($done); ?></td></tr>
        <tr><td>Dibatalkan</td><td><?php echo e($cancelled); ?></td></tr>
        <tr><td>Belum dibayar</td><td><?php echo e($rp($unpaid)); ?></td></tr>
        <?php if($closing): ?>
            <tr><td>Modal awal</td><td><?php echo e($rp($closing->opening_cash)); ?></td></tr>
            <tr><td>Pengeluaran</td><td><?php echo e($rp($closing->expense)); ?></td></tr>
            <tr><td>Uang dihitung</td><td><?php echo e($rp($closing->counted_cash)); ?></td></tr>
            <tr><td>Selisih</td><td><?php echo e($rp($closing->difference)); ?></td></tr>
        <?php endif; ?>
    </table>
    <?php if($closing?->note): ?>
        <p>Catatan: <?php echo e($closing->note); ?></p>
    <?php endif; ?>
    <p style="margin-top:50px">Kasir: ______________</p>
</body>
</html>
<?php /**PATH D:\BunStory_App\toko-takeaway\resources\views/admin/closing-print.blade.php ENDPATH**/ ?>