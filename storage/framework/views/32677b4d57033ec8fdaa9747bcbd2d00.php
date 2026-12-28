<?php $__env->startSection('width', 'max-w-6xl'); ?>

<?php $__env->startSection('content'); ?>
<?php $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.'); ?>

<?php echo $__env->make('admin.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div id="notice" class="card mb-4 !bg-amber-100 flex justify-between items-center" hidden>
    <b>Ada pesanan, chat, ulasan, atau bukti bayar baru!</b>
    <button class="btn" onclick="location.reload()">Muat Ulang</button>
</div>


<?php if($tab === 'pesanan'): ?>
    <div class="flex flex-wrap gap-2 mb-3">
        <?php $__currentLoopData = ['aktif' => 'Perlu Diurus', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan', 'semua' => 'Semua']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('admin.index', ['filter' => $key])); ?>" class="chip <?php echo e($filter === $key ? 'on' : ''); ?>"><?php echo e($label); ?></a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <form method="GET" class="flex gap-2 mb-4">
        <input type="hidden" name="filter" value="<?php echo e($filter); ?>">
        <input name="q" value="<?php echo e($q); ?>" class="flex-1 rounded-xl border border-pink-200 p-3" placeholder="Cari kode, nama, atau no. HP">
        <button class="btn">Cari</button>
    </form>

    <div class="grid md:grid-cols-2 gap-4">
        <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="card">
                <div class="flex justify-between">
                    <b><?php echo e($o->code); ?></b>
                    <span class="text-sm"><?php echo e($o->created_at->timezone('Asia/Jakarta')->format('d/m H:i')); ?></span>
                </div>
                <p><?php echo e($o->customer_name); ?> &middot; <a href="<?php echo e($o->waLink()); ?>" target="_blank" rel="noopener" class="text-green-600 underline">WhatsApp <?php echo e($o->phone); ?></a></p>
                <p class="text-sm"><?php echo e(\App\Models\Order::DELIVERY[$o->delivery_method]); ?> <?php echo e($o->address); ?></p>
                <div class="my-2">
                    <?php $__currentLoopData = $o->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="flex items-center gap-2 mb-1">
                            <?php if($i->product?->image): ?>
                                <img src="<?php echo e(asset($i->product->image)); ?>" alt="" class="w-10 h-10 rounded object-cover">
                            <?php endif; ?>
                            <span><?php echo e($i->qty); ?>x <?php echo e($i->product_name); ?></span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <?php if($o->custom): ?>
                    <p class="text-sm">Custom: <?php echo e(implode(', ', $o->custom)); ?></p>
                <?php endif; ?>
                <?php if($o->note): ?>
                    <p class="text-sm">Catatan: <?php echo e($o->note); ?></p>
                <?php endif; ?>
                <p class="font-bold text-lg text-pink-600"><?php echo e($rp($o->total)); ?></p>
                <p class="text-sm">
                    <?php echo e(\App\Models\Order::PAYMENT[$o->payment_method]); ?> &middot;
                    <b class="<?php echo e($o->payment_status === 'lunas' ? 'text-green-600' : 'text-amber-600'); ?>"><?php echo e(\App\Models\Order::PAYMENT_STATUS[$o->payment_status]); ?></b>
                </p>
                <p class="text-sm mb-3">Status: <b><?php echo e(\App\Models\Order::STATUS[$o->status]); ?></b></p>
                <?php echo $__env->make('admin.cancel-info', ['order' => $o], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                <div class="flex flex-wrap gap-2">
                    <?php if($o->payment_proof): ?>
                        <a href="<?php echo e(route('admin.order.proof', $o)); ?>" target="_blank" class="btn-light">Lihat Bukti</a>
                    <?php endif; ?>
                    <?php if($o->payment_status !== 'lunas' && ($o->status !== 'dibatalkan' || $o->no_refund)): ?>
                        <form method="POST" action="<?php echo e(route('admin.order.update', $o)); ?>" onsubmit="return confirm('Uang sudah benar-benar diterima?')">
                            <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                            <button class="btn !bg-green-600" name="payment_status" value="lunas">Tandai Lunas</button>
                        </form>
                    <?php endif; ?>
                    <?php if($o->step() >= 0 && $o->step() < 3): ?>
                        <?php $next = \App\Models\Order::FLOW[$o->step() + 1]; ?>
                        <form method="POST" action="<?php echo e(route('admin.order.update', $o)); ?>">
                            <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                            <button class="btn" name="status" value="<?php echo e($next); ?>">Ubah ke: <?php echo e(\App\Models\Order::STATUS[$next]); ?></button>
                        </form>
                    <?php endif; ?>
                    <a href="<?php echo e(route('admin.order.detail', $o)); ?>" class="btn-light">Chat &amp; Detail <?php echo e($o->unread ? '('.$o->unread.' baru)' : ''); ?></a>
                    <a href="<?php echo e(route('admin.receipt', $o)); ?>" target="_blank" class="btn-light">Cetak Struk</a>
                    <?php if($o->step() >= 0 && $o->step() < 3): ?>
                        <form method="POST" action="<?php echo e(route('admin.order.update', $o)); ?>" onsubmit="return confirm('Batalkan pesanan ini?')">
                            <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                            <button class="underline text-red-600 py-2" name="status" value="dibatalkan">Batalkan</button>
                        </form>
                    <?php endif; ?>
                </div>
                <?php echo $__env->make('admin.reject', ['order' => $o], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="card md:col-span-2 text-center">Tidak ada pesanan di sini.</p>
        <?php endif; ?>
    </div>
    <div class="mt-4"><?php echo e($orders->links()); ?></div>

<?php elseif($tab === 'menu'): ?>
    <div class="card mb-4">
        <h2 class="font-bold text-xl mb-2">Pilihan Custom Sando</h2>
        <form method="POST" action="<?php echo e(route('admin.option.store')); ?>" class="flex flex-wrap gap-2 mb-3">
            <?php echo csrf_field(); ?>
            <input name="name" maxlength="50" class="flex-1 rounded-xl border border-pink-200 p-2" placeholder="Nama, contoh: Extra Keju" required>
            <input name="price" type="number" min="0" value="0" class="w-32 rounded-xl border border-pink-200 p-2" aria-label="Harga tambahan" required>
            <button class="btn">+ Tambah</button>
        </form>
        <?php $__currentLoopData = $options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="flex flex-wrap gap-2 items-center border-t py-2">
                <form method="POST" action="<?php echo e(route('admin.option.update', $option)); ?>" class="flex flex-wrap gap-2 flex-1">
                    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                    <input name="name" value="<?php echo e($option->name); ?>" maxlength="50" class="flex-1 border rounded-lg p-2" required>
                    <input name="price" type="number" min="0" value="<?php echo e($option->price); ?>" class="w-28 border rounded-lg p-2" required>
                    <button class="btn">Simpan</button>
                </form>
                <form method="POST" action="<?php echo e(route('admin.option.toggle', $option)); ?>">
                    <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                    <button class="btn-light"><?php echo e($option->is_available ? 'Tandai Habis' : 'Tersedia Lagi'); ?></button>
                </form>
                <form method="POST" action="<?php echo e(route('admin.option.destroy', $option)); ?>" onsubmit="return confirm('Hapus pilihan ini?')">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button class="underline text-red-600">Hapus</button>
                </form>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <datalist id="categories">
        <option value="Savory Sando"></option><option value="Fruit Sando"></option><option value="Bundling"></option>
    </datalist>

    <form method="POST" action="<?php echo e(route('admin.product.store')); ?>" enctype="multipart/form-data" class="card mb-4">
        <?php echo csrf_field(); ?>
        <h2 class="font-bold text-xl mb-2">Tambah Menu Baru</h2>
        <div class="grid md:grid-cols-3 gap-x-3">
            <label>Kategori<input name="category" list="categories" class="input" required></label>
            <label>Nama Menu<input name="name" class="input" required></label>
            <label>Harga (Rp)<input name="price" type="number" min="0" class="input" required></label>
            <label class="md:col-span-2">Deskripsi singkat<input name="description" maxlength="200" class="input"></label>
            <label>Foto<input name="image" type="file" accept="image/*" class="input"></label>
        </div>
        <button class="btn">+ Tambah Menu</button>
    </form>

    <div class="grid md:grid-cols-2 gap-4">
        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="card">
                <div class="flex gap-3 items-center mb-2">
                    <?php if($p->image): ?>
                        <img src="<?php echo e(asset($p->image)); ?>" alt="<?php echo e($p->name); ?>" class="w-20 h-20 rounded-lg object-cover">
                    <?php else: ?>
                        <div class="w-20 h-20 rounded-lg bg-pink-100 text-xs flex items-center justify-center">Tanpa foto</div>
                    <?php endif; ?>
                    <div class="flex-1">
                        <b><?php echo e($p->name); ?></b><br><?php echo e($rp($p->price)); ?><br>
                        <span class="text-sm font-bold <?php echo e($p->is_available ? 'text-green-600' : 'text-red-600'); ?>"><?php echo e($p->is_available ? 'Tersedia' : 'Habis'); ?></span>
                    </div>
                    <form method="POST" action="<?php echo e(route('admin.product.toggle', $p)); ?>">
                        <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                        <button class="btn-light"><?php echo e($p->is_available ? 'Tandai Habis' : 'Tersedia Lagi'); ?></button>
                    </form>
                </div>
                <details>
                    <summary class="cursor-pointer text-pink-600 font-semibold">Edit menu</summary>
                    <form method="POST" action="<?php echo e(route('admin.product.update', $p)); ?>" enctype="multipart/form-data" class="mt-2">
                        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                        <input name="category" list="categories" value="<?php echo e($p->category); ?>" class="input" required>
                        <input name="name" value="<?php echo e($p->name); ?>" class="input" required>
                        <input name="price" type="number" min="0" value="<?php echo e($p->price); ?>" class="input" required>
                        <input name="description" maxlength="200" value="<?php echo e($p->description); ?>" class="input" placeholder="Deskripsi">
                        <input name="image" type="file" accept="image/*" class="input">
                        <button class="btn">Simpan Perubahan</button>
                    </form>
                    <form method="POST" action="<?php echo e(route('admin.product.destroy', $p)); ?>" onsubmit="return confirm('Hapus menu ini?')" class="mt-2">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button class="underline text-red-600">Hapus menu</button>
                    </form>
                </details>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

<?php elseif($tab === 'ulasan'): ?>
    <?php $__empty_1 = true; $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="card mb-3 <?php echo e($r->is_hidden ? 'opacity-60' : ''); ?>">
            <b><?php echo e($r->customer->name); ?></b> &middot; <?php echo e(\App\Models\Review::TYPES[$r->type]); ?>

            <span class="text-sm text-slate-500"><?php echo e($r->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i')); ?></span>
            <?php if($r->rating): ?>
                <div class="text-amber-500"><?php echo e(str_repeat('★', $r->rating)); ?></div>
            <?php endif; ?>
            <p class="break-words mb-2"><?php echo e($r->body); ?></p>
            <?php if($r->photo): ?>
                <a href="<?php echo e(route('reviews.photo', $r)); ?>" data-zoom class="inline-block mb-2">
                    <img src="<?php echo e(route('reviews.photo', $r)); ?>" alt="Foto dari <?php echo e($r->customer->name); ?>" loading="lazy" class="max-h-56 rounded-xl">
                </a>
            <?php endif; ?>
            <form method="POST" action="<?php echo e(route('admin.review.reply', $r)); ?>">
                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                <textarea name="reply" maxlength="1000" class="input" placeholder="Tulis balasan..."><?php echo e($r->reply); ?></textarea>
                <button class="btn">Simpan Balasan</button>
            </form>
            <?php if($r->type === 'ulasan'): ?>
                <form method="POST" action="<?php echo e(route('admin.review.toggle', $r)); ?>" class="mt-2">
                    <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                    <button class="underline"><?php echo e($r->is_hidden ? 'Tampilkan ke umum' : 'Sembunyikan dari umum'); ?></button>
                </form>
            <?php endif; ?>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="card">Belum ada ulasan atau komplain.</p>
    <?php endif; ?>
    <?php echo e($reviews->links()); ?>


    <details class="card mt-4">
        <summary class="cursor-pointer font-bold">Akun Pelanggan (reset password)</summary>
        <p class="text-sm my-2">Pastikan dulu yang meminta memang pemilik akunnya.</p>
        <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <form method="POST" action="<?php echo e(route('admin.customer.reset', $c)); ?>" class="flex justify-between border-t py-2"
                  onsubmit="return confirm('Reset password akun ini?')">
                <?php echo csrf_field(); ?>
                <span><?php echo e($c->name); ?></span>
                <button class="underline text-pink-600">Reset Password</button>
            </form>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </details>

<?php else: ?>
    <form method="POST" action="<?php echo e(route('admin.settings')); ?>" class="card mb-4">
        <?php echo csrf_field(); ?>
        <h2 class="font-bold text-xl mb-2">Rekening &amp; Toko</h2>
        <label>Nama Bank<input name="bank" value="<?php echo e(old('bank', $toko['bank'])); ?>" class="input" placeholder="BCA" required></label>
        <label>Nomor Rekening<input name="rekening" inputmode="numeric" value="<?php echo e(old('rekening', $toko['rekening'])); ?>" class="input" required></label>
        <label>Atas Nama<input name="atas_nama" value="<?php echo e(old('atas_nama', $toko['atas_nama'])); ?>" class="input" required></label>
        <label>Status Toko
            <select name="is_open" class="input">
                <option value="1" <?php if($toko['is_open'] === '1'): echo 'selected'; endif; ?>>Buka (menerima pesanan)</option>
                <option value="0" <?php if($toko['is_open'] === '0'): echo 'selected'; endif; ?>>Tutup</option>
            </select>
        </label>
        <label>Pengumuman untuk pembeli (opsional)<input name="info" maxlength="200" value="<?php echo e(old('info', $toko['info'])); ?>" class="input" placeholder="Contoh: Pre-order tutup jam 17.00"></label>
        <label>Nomor WhatsApp Admin<input name="wa" type="tel" value="<?php echo e(old('wa', $toko['wa'])); ?>" class="input" required></label>
        <button class="btn">Simpan Pengaturan</button>
    </form>

    <div class="grid md:grid-cols-2 gap-4">
        <?php $__currentLoopData = ['logo' => 'Logo Usaha', 'qris' => 'QRIS Pembayaran']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <form method="POST" action="<?php echo e(route('admin.image', $type)); ?>" enctype="multipart/form-data" class="card">
                <?php echo csrf_field(); ?>
                <h2 class="font-bold text-xl mb-2"><?php echo e($label); ?></h2>
                <?php if($url = \App\Support\Media::url($type)): ?>
                    <img src="<?php echo e($url); ?>" alt="<?php echo e($label); ?>" class="h-40 object-contain mb-2">
                <?php else: ?>
                    <p class="text-slate-500 mb-2">Belum ada gambar.</p>
                <?php endif; ?>
                <input type="file" name="file" accept="image/png,image/jpeg,image/webp" class="input" required>
                <button class="btn">Upload <?php echo e($label); ?></button>
            </form>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>
    const notice = document.getElementById('notice');
    const start = {
        order: Number('<?php echo e($state['order']); ?>'),
        chat: Number('<?php echo e($state['chat']); ?>'),
        proof: Number('<?php echo e($state['proof']); ?>'),
        review: Number('<?php echo e($state['review']); ?>'),
    };

    setInterval(async () => {
        try {
            const res = await fetch('<?php echo e(route('admin.notif')); ?>', { headers: { Accept: 'application/json' } });
            if (!res.ok) return;
            const now = await res.json();
            if (now.order > start.order || now.chat > start.chat || now.proof > start.proof || now.review > start.review) {
                notice.hidden = false;
                document.title = '(Baru!) Bun Story';
            }
        } catch (e) {}
    }, 8000);
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\BunStory_App\toko-takeaway\resources\views/admin/index.blade.php ENDPATH**/ ?>