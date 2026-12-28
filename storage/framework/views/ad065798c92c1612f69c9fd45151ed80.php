<?php $__env->startSection('width', 'max-w-6xl'); ?>

<?php $__env->startSection('content'); ?>
<?php $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.'); ?>

<?php echo $__env->make('admin.header', ['tab' => 'closing'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<form method="GET" class="card mb-4 flex flex-wrap gap-2 items-center">
    <b class="flex-1"><?php echo e($label); ?></b>
    <input type="date" name="date" value="<?php echo e($date); ?>" max="<?php echo e(now('Asia/Jakarta')->toDateString()); ?>" class="border rounded-xl p-2" onchange="this.form.submit()">
    <a href="<?php echo e(route('admin.closing')); ?>" class="btn-light">Hari Ini</a>
    <a href="<?php echo e(route('admin.closing.print', ['date' => $date])); ?>" target="_blank" class="btn">Cetak Closing</a>
</form>

<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
    <div class="card">Total Penjualan<div class="text-2xl font-bold text-pink-600"><?php echo e($rp($total)); ?></div></div>
    <?php $__currentLoopData = \App\Models\Order::PAYMENT; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="card"><?php echo e($name); ?><div class="text-2xl font-bold"><?php echo e($rp($methods[$key])); ?></div></div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <div class="card">Pesanan Masuk<div class="text-2xl font-bold"><?php echo e($orders->count()); ?></div></div>
    <div class="card">Selesai<div class="text-2xl font-bold"><?php echo e($done); ?></div></div>
    <div class="card">Masih Berjalan<div class="text-2xl font-bold"><?php echo e($running); ?></div></div>
    <div class="card">Dibatalkan<div class="text-2xl font-bold"><?php echo e($cancelled); ?></div></div>
</div>

<?php if($running || $unpaid): ?>
    <div class="card mb-4 !bg-amber-50">Perhatian: <?php echo e($running); ?> pesanan belum selesai, belum dibayar <?php echo e($rp($unpaid)); ?>.</div>
<?php endif; ?>
<?php if($refunds->isNotEmpty()): ?>
    <div class="card mb-4 !bg-red-50">Cek pengembalian dana: <?php echo e($refunds->pluck('code')->implode(', ')); ?></div>
<?php endif; ?>

<div class="grid md:grid-cols-2 gap-4 mb-4">
    <div class="card">
        <h2 class="font-bold text-xl mb-2">Menu Terjual</h2>
        <?php $__empty_1 = true; $__currentLoopData = $sold; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $name => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="flex justify-between border-b py-2">
                <span><?php echo e($row['qty']); ?>x <?php echo e($name); ?></span><b><?php echo e($rp($row['total'])); ?></b>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p>Belum ada penjualan.</p>
        <?php endif; ?>
    </div>

    <form method="POST" action="<?php echo e(route('admin.closing.store')); ?>" class="card">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="date" value="<?php echo e($date); ?>">
        <h2 class="font-bold text-xl mb-2">Tutup Kasir</h2>

        <?php if($closing): ?>
            <p class="text-green-600 font-bold mb-2">Sudah ditutup (<?php echo e($closing->updated_at->timezone('Asia/Jakarta')->format('d/m H:i')); ?>)</p>
            <?php if((int) $closing->total_sales !== (int) $total): ?>
                <p class="text-red-600 mb-2">Penjualan berubah setelah ditutup. Simpan ulang closing.</p>
            <?php endif; ?>
        <?php endif; ?>

        <label>Modal awal di laci<input type="number" min="0" name="opening_cash" id="opening" class="input" value="<?php echo e(old('opening_cash', $closing->opening_cash ?? 0)); ?>" required></label>
        <label>Pengeluaran tunai hari ini<input type="number" min="0" name="expense" id="expense" class="input" value="<?php echo e(old('expense', $closing->expense ?? 0)); ?>" required></label>
        <p class="mb-3">Uang tunai seharusnya: <b id="expected" data-cash="<?php echo e($methods['cash']); ?>"></b></p>
        <label>Uang tunai yang dihitung<input type="number" min="0" name="counted_cash" id="counted" class="input" value="<?php echo e(old('counted_cash', $closing->counted_cash ?? '')); ?>" required></label>
        <p class="mb-3">Selisih: <b id="difference"></b></p>
        <label>Catatan<textarea name="note" maxlength="500" class="input"><?php echo e(old('note', $closing->note ?? '')); ?></textarea></label>
        <button class="btn w-full"><?php echo e($closing ? 'Simpan Ulang Closing' : 'Simpan Closing'); ?></button>
    </form>
</div>

<div class="card mb-4 overflow-x-auto">
    <h2 class="font-bold text-xl mb-2">Daftar Pesanan</h2>
    <table class="w-full text-sm text-left">
        <tr class="bg-pink-50"><th class="p-2">Jam</th><th>Kode</th><th>Nama</th><th>Total</th><th>Bayar</th><th>Status</th></tr>
        <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr class="border-t">
                <td class="p-2"><?php echo e($o->created_at->timezone('Asia/Jakarta')->format('H:i')); ?></td>
                <td><a class="underline" href="<?php echo e(route('admin.order.detail', $o)); ?>"><?php echo e($o->code); ?></a></td>
                <td><?php echo e($o->customer_name); ?></td>
                <td><?php echo e($rp($o->total)); ?></td>
                <td><?php echo e(\App\Models\Order::PAYMENT_STATUS[$o->payment_status]); ?></td>
                <td><?php echo e(\App\Models\Order::STATUS[$o->status]); ?></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </table>
</div>

<div class="card mb-4">
    <h2 class="font-bold text-xl mb-2">Riwayat Closing</h2>
    <?php $__empty_1 = true; $__currentLoopData = $history; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <a href="<?php echo e(route('admin.closing', ['date' => $h->date])); ?>" class="flex justify-between border-b py-2">
            <span class="underline"><?php echo e($h->date); ?></span>
            <span><?php echo e($rp($h->total_sales)); ?> &middot; selisih <?php echo e($rp($h->difference)); ?></span>
        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p>Belum ada closing.</p>
    <?php endif; ?>
</div>

<p class="mb-3">Sepanjang waktu: lunas <b><?php echo e($rp($allPaid)); ?></b>, belum lunas <b><?php echo e($rp($allUnpaid)); ?></b></p>
<a href="<?php echo e(route('admin.export')); ?>" class="btn">Unduh Semua Penjualan (CSV / Excel)</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>
    const el = (id) => document.getElementById(id);
    const rupiah = (n) => 'Rp ' + n.toLocaleString('id-ID');

    function count() {
        const expected = +el('opening').value + +el('expected').dataset.cash - +el('expense').value;
        el('expected').textContent = rupiah(expected);
        el('difference').textContent = el('counted').value === '' ? '-' : rupiah(+el('counted').value - expected);
    }

    ['opening', 'expense', 'counted'].forEach(id => el(id).oninput = count);
    count();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\BunStory_App\toko-takeaway\resources\views/admin/closing.blade.php ENDPATH**/ ?>