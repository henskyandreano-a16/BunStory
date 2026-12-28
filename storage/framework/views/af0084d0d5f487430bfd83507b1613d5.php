<?php $__env->startSection('content'); ?>
<?php $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.'); ?>

<a href="<?php echo e(route('home')); ?>" class="underline">&larr; Kembali ke Menu</a>

<div class="card my-4">
    <h1 class="text-2xl font-bold">Pesanan <?php echo e($order->code); ?></h1>
    <p><?php echo e($order->customer_name); ?> &middot; <?php echo e(\App\Models\Order::DELIVERY[$order->delivery_method]); ?></p>

    <div class="grid grid-cols-4 gap-1 my-4">
        <?php $__currentLoopData = ['Diterima', 'Diproses', 'Siap / Dikirim', 'Selesai']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="step <?php echo e($i <= $order->step() ? 'on' : ''); ?>" data-step="<?php echo e($i); ?>"><?php echo e($label); ?></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <p>Status pesanan: <b data-status><?php echo e(\App\Models\Order::STATUS[$order->status]); ?></b></p>
    <p>Pembayaran: <b data-payment><?php echo e(\App\Models\Order::PAYMENT_STATUS[$order->payment_status]); ?></b></p>
    <hr class="my-3">
    <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="flex justify-between">
            <span><?php echo e($item->qty); ?>x <?php echo e($item->product_name); ?></span>
            <span><?php echo e($rp($item->price * $item->qty)); ?></span>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php if($order->custom): ?>
        <p class="text-sm mt-2">Custom: <?php echo e(implode(', ', $order->custom)); ?></p>
    <?php endif; ?>
    <div class="flex justify-between font-bold text-xl text-pink-600 mt-3">
        <span>Total</span><span><?php echo e($rp($order->total)); ?></span>
    </div>
</div>

<?php if($order->payment_status !== 'lunas' && $order->status !== 'dibatalkan'): ?>
    <div class="card mb-4" data-paycard>
        <div class="rounded-xl bg-red-50 text-red-700 p-3 mb-3" data-rejected <?php if($order->payment_status !== 'ditolak'): ?> hidden <?php endif; ?>>
            <b>Bukti pembayaran ditolak admin.</b>
            <p>Alasan: <span data-reason><?php echo e($order->reject_reason); ?></span></p>
            <p class="text-sm">Silakan upload ulang bukti yang benar.</p>
        </div>
        <h2 class="font-bold text-xl mb-2">Cara Bayar: <?php echo e(\App\Models\Order::PAYMENT[$order->payment_method]); ?></h2>

        <?php if($order->payment_method === 'cash'): ?>
            <p>Tunjukkan kode <b><?php echo e($order->code); ?></b> dan bayar <?php echo e($rp($order->total)); ?> di kasir.</p>
        <?php else: ?>
            <?php if($order->payment_method === 'qris'): ?>
                <?php if($qris = \App\Support\Media::url('qris')): ?>
                    <img src="<?php echo e($qris); ?>" alt="QRIS" class="mx-auto max-w-xs w-full">
                    <p class="text-center text-sm">Scan lalu bayar tepat <?php echo e($rp($order->total)); ?></p>
                <?php else: ?>
                    <p class="text-red-600">QRIS belum diupload. Silakan chat admin.</p>
                <?php endif; ?>
            <?php else: ?>
                <p>Transfer <?php echo e($rp($order->total)); ?> ke:</p>
                <p class="text-lg"><?php echo e($toko['bank']); ?> <b id="rekening"><?php echo e($toko['rekening']); ?></b></p>
                <p>a.n. <?php echo e($toko['atas_nama']); ?></p>
                <button type="button" class="btn-light mt-2" id="copy">Salin Nomor Rekening</button>
            <?php endif; ?>

            <p class="mt-3 text-amber-600 font-bold" data-waiting <?php if($order->payment_status !== 'verifikasi'): ?> hidden <?php endif; ?>>Bukti sudah terkirim, menunggu dicek admin.</p>

            <form method="POST" action="<?php echo e(route('order.proof', $order)); ?>" enctype="multipart/form-data" class="mt-4">
                <?php echo csrf_field(); ?>
                <label><?php echo e($order->payment_proof ? 'Ganti bukti pembayaran' : 'Upload bukti pembayaran'); ?></label>
                <input type="file" name="proof" accept="image/*" class="input" required>
                <button class="btn w-full">Kirim Bukti</button>
            </form>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php echo $__env->make('wa-help', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php echo $__env->make('chat', ['url' => route('order.chat', $order), 'me' => 'pembeli', 'title' => 'Chat Admin'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php if($order->canCancel()): ?>
    <details class="card mb-4" data-cancel <?php if($errors->has('cancel_reason') || $errors->has('agree')): ?> open <?php endif; ?>>
        <summary class="font-bold text-red-600 cursor-pointer">Batalkan Pesanan</summary>
        <div class="rounded-xl bg-amber-50 text-amber-800 p-3 my-3 text-sm">
            <b>Peringatan:</b> pembatalan tidak bisa diurungkan.
            <p>Uang <b>tidak dapat dikembalikan</b> jika pesanan custom sudah siap.</p>
        </div>
        <form method="POST" action="<?php echo e(route('order.cancel', $order)); ?>" onsubmit="return confirm(this.agree.required ? 'Uang Anda TIDAK dikembalikan. Tetap batalkan pesanan?' : 'Yakin ingin membatalkan pesanan ini?')">
            <?php echo csrf_field(); ?>
            <label>Alasan membatalkan *</label>
            <textarea name="cancel_reason" maxlength="200" class="input" required><?php echo e(old('cancel_reason')); ?></textarea>
            <label class="block rounded-xl bg-red-50 text-red-700 p-3 mb-3" data-norefund <?php if(! $order->noRefundIfCancelled()): ?> hidden <?php endif; ?>>
                <input type="checkbox" name="agree" value="1" <?php if($order->noRefundIfCancelled()): echo 'required'; endif; ?>>
                Pesanan custom saya sudah siap. Saya setuju uang tidak dikembalikan.
            </label>
            <button class="btn !bg-red-600 w-full">Batalkan Pesanan</button>
        </form>
    </details>
<?php endif; ?>

<?php if($order->status === 'dibatalkan' && $order->cancel_reason): ?>
    <div class="card mb-4 !bg-red-50 text-red-700">
        <b>Pesanan dibatalkan.</b>
        <p>Alasan: <?php echo e($order->cancel_reason); ?></p>
        <p><?php echo e($order->no_refund ? 'Uang tidak dapat dikembalikan.' : 'Jika sudah membayar, hubungi admin lewat chat untuk pengembalian dana.'); ?></p>
    </div>
<?php endif; ?>

<p class="text-sm">Catat kode <b><?php echo e($order->code); ?></b>. Pesanan bisa dilacak dari halaman utama dengan kode dan no. HP.</p>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>
    const copy = document.getElementById('copy');
    if (copy) copy.onclick = async () => {
        try {
            await navigator.clipboard.writeText(document.getElementById('rekening').textContent.replace(/\D/g, ''));
            copy.textContent = 'Tersalin!';
        } catch (e) {
            copy.textContent = 'Gagal, salin manual ya';
        }
    };
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\BunStory_App\toko-takeaway\resources\views/payment.blade.php ENDPATH**/ ?>