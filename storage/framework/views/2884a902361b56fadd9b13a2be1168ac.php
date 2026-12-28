<?php if($order->status === 'dibatalkan' && $order->cancel_reason): ?>
    <div class="rounded-xl bg-red-50 text-red-700 p-3 mb-3 text-sm">
        <b>Dibatalkan pembeli.</b> Alasan: <?php echo e($order->cancel_reason); ?><br>
        <?php if($order->no_refund): ?>
            Uang tidak dikembalikan (pesanan custom sudah siap).
        <?php elseif(in_array($order->payment_status, ['lunas', 'verifikasi'])): ?>
            <b>Cek pembayaran, mungkin perlu dikembalikan.</b>
        <?php endif; ?>
    </div>
<?php endif; ?>
<?php /**PATH D:\BunStory_App\toko-takeaway\resources\views/admin/cancel-info.blade.php ENDPATH**/ ?>