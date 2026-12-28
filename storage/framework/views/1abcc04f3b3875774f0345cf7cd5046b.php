<div class="card flex flex-wrap gap-3 justify-between items-center mb-4">
    <div class="flex items-center gap-3">
        <?php if($logo = \App\Support\Media::url('logo')): ?>
            <img src="<?php echo e($logo); ?>" alt="Logo" class="w-14 h-14 rounded-full object-cover border">
        <?php endif; ?>
        <div>
            <h1 class="text-2xl font-bold">Bun Story - Admin</h1>
            <span class="text-sm">
                Hari ini: <b><?php echo e(now('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y')); ?></b>
                &middot; <?php echo e(\App\Models\Setting::toko()['is_open'] === '1' ? 'Toko Buka' : 'Toko Tutup'); ?>

            </span>
        </div>
    </div>
    <div class="flex gap-2 items-center">
        <a href="<?php echo e(route('home')); ?>" class="btn-light" target="_blank">Lihat Toko</a>
        <form method="POST" action="<?php echo e(route('admin.logout')); ?>"><?php echo csrf_field(); ?><button class="underline">Keluar</button></form>
    </div>
</div>

<nav class="flex gap-2 overflow-x-auto mb-4">
    <a href="<?php echo e(route('admin.index')); ?>" class="chip <?php echo e($tab === 'pesanan' ? 'on' : ''); ?>">Pesanan</a>
    <a href="<?php echo e(route('admin.index', ['tab' => 'menu'])); ?>" class="chip <?php echo e($tab === 'menu' ? 'on' : ''); ?>">Menu &amp; Custom</a>
    <a href="<?php echo e(route('admin.closing')); ?>" class="chip <?php echo e($tab === 'closing' ? 'on' : ''); ?>">Closing Harian</a>
    <a href="<?php echo e(route('admin.index', ['tab' => 'ulasan'])); ?>" class="chip <?php echo e($tab === 'ulasan' ? 'on' : ''); ?>">Ulasan &amp; Komplain</a>
    <a href="<?php echo e(route('admin.photobooth')); ?>" class="chip <?php echo e($tab === 'photobooth' ? 'on' : ''); ?>">Photobooth</a>
    <a href="<?php echo e(route('admin.index', ['tab' => 'pengaturan'])); ?>" class="chip <?php echo e($tab === 'pengaturan' ? 'on' : ''); ?>">Pengaturan</a>
</nav>
<?php /**PATH D:\BunStory_App\toko-takeaway\resources\views/admin/header.blade.php ENDPATH**/ ?>