<?php $__env->startSection('content'); ?>
<?php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $open = $toko['is_open'] === '1';
?>

<header class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-pink-300 to-pink-500 text-white p-6 mb-4">
    <?php echo $__env->make('sando', ['class' => 'float absolute right-4 top-4 w-24 h-24'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('sando', ['class' => 'float absolute right-24 bottom-3 w-12 h-12', 'style' => 'animation-delay:-2s'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php if($logo = \App\Support\Media::url('logo')): ?>
        <img src="<?php echo e($logo); ?>" alt="Logo" class="w-24 h-24 rounded-full object-cover bg-white border-4 border-white mb-3">
    <?php else: ?>
        <div class="w-24 h-24 rounded-full bg-white text-pink-500 flex items-center justify-center mb-3">Logo</div>
    <?php endif; ?>
    <h1 class="text-3xl font-bold">Bun Story</h1>
    <p>Nikmat Sando &amp; Daging Segar Dalam Sekali Klik</p>
    <span class="inline-block mt-2 rounded-full bg-white/30 px-3 py-1 text-sm font-bold"><?php echo e($open ? 'Toko Buka' : 'Toko Tutup'); ?></span>
    <?php if($reviewCount): ?>
        <a href="<?php echo e(route('reviews')); ?>" class="inline-block mt-2 rounded-full bg-white/30 px-3 py-1 text-sm font-bold">&#9733; <?php echo e($rating); ?> dari <?php echo e($reviewCount); ?> ulasan</a>
    <?php endif; ?>
    <a href="#order" class="relative block w-fit mt-4 rounded-full bg-white text-pink-600 font-bold px-5 py-2 shadow">Lihat Menu &darr;</a>
</header>

<?php if($products->isNotEmpty()): ?>
    <div class="overflow-hidden rounded-full bg-amber-300 text-amber-900 font-bold text-sm py-2 mb-4" aria-hidden="true">
        <div class="ribbon">
            <?php for($copy = 0; $copy < 2; $copy++): ?>
                <div class="flex shrink-0">
                    <?php for($n = 0; $n < max(1, (int) ceil(8 / $products->count())); $n++): ?>
                        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <span class="px-4 whitespace-nowrap">&#10022; <?php echo e($p->name); ?></span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endfor; ?>
                </div>
            <?php endfor; ?>
        </div>
    </div>
<?php endif; ?>

<?php if($toko['info']): ?>
    <div class="card mb-4 !bg-amber-50"><?php echo e($toko['info']); ?></div>
<?php endif; ?>

<div class="grid grid-cols-2 gap-2 mb-4">
    <a href="<?php echo e(route('orders.mine')); ?>" class="btn-light">
        Pesanan Saya
        <?php if($activeCount = $myOrders->whereNotIn('status', ['selesai', 'dibatalkan'])->count()): ?>
            <span class="ml-1 rounded-full bg-pink-500 text-white text-xs px-2 py-1"><?php echo e($activeCount); ?></span>
        <?php endif; ?>
    </a>
    <a href="<?php echo e(route('reviews')); ?>" class="btn-light">&#9733; Ulasan &amp; Saran</a>
</div>

<a href="<?php echo e(route('photobooth')); ?>" class="card reveal flex items-center gap-4 mb-4 !bg-gradient-to-r from-amber-100 to-pink-100">
    <div class="float text-5xl" aria-hidden="true">&#128248;</div>
    <div class="flex-1">
        <b class="text-lg text-pink-600">Foto Bareng BunStory</b>
        <p class="text-sm">Pilih bingkai lucu, pose, lalu bagikan!</p>
    </div>
    <span class="btn">Coba</span>
</a>

<div class="card mb-4">
    <b class="block mb-2 text-center">Cara pesan</b>
    <div class="grid grid-cols-4 gap-2 text-center text-xs">
        <?php $__currentLoopData = ['&#129386;' => 'Pilih menu', '&#128221;' => 'Isi data', '&#128179;' => 'Bayar', '&#128172;' => 'Pantau & chat']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $icon => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="reveal" style="animation-delay: <?php echo e($loop->index * .15); ?>s">
                <div class="mx-auto mb-1 flex h-12 w-12 items-center justify-center rounded-full bg-pink-100 text-2xl"><?php echo $icon; ?></div>
                <?php echo e($loop->iteration); ?>. <?php echo e($step); ?>

            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>

<?php if($favorites->isNotEmpty()): ?>
    <h2 class="font-bold text-xl mb-2">&#128293; Paling Sering Dipesan</h2>
    <div class="flex gap-3 overflow-x-auto pb-3 mb-3">
        <?php $__currentLoopData = $favorites; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="card shrink-0 w-40 !p-2 text-center reveal">
                <?php if($p->image): ?>
                    <img src="<?php echo e(asset($p->image)); ?>" alt="<?php echo e($p->name); ?>" class="h-28 w-full rounded-xl object-cover">
                <?php else: ?>
                    <?php echo $__env->make('sando', ['class' => 'h-28 w-full'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php endif; ?>
                <div class="font-semibold text-sm truncate"><?php echo e($p->name); ?></div>
                <div class="text-pink-600 font-bold text-sm mb-1"><?php echo e($rp($p->price)); ?></div>
                <button type="button" class="btn w-full !py-1 text-sm" onclick="addFavorite('<?php echo e($p->id); ?>', this)">+ Tambah</button>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php endif; ?>

<input type="search" id="search" class="input" placeholder="Cari menu...">
<div class="flex gap-2 overflow-x-auto pb-2">
    <button type="button" class="chip on" data-filter="">Semua</button>
    <?php $__currentLoopData = $products->pluck('category')->unique(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <button type="button" class="chip" data-filter="<?php echo e($category); ?>"><?php echo e($category); ?></button>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<details class="mb-2"><summary class="cursor-pointer text-green-700 font-bold">Butuh bantuan?</summary><?php echo $__env->make('wa-help', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></details>

<form method="POST" action="<?php echo e(route('order.store')); ?>" id="order" class="pb-28">
    <?php echo csrf_field(); ?>

    <h2 class="font-bold text-xl my-3">1. Pilih Menu</h2>
    <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="card product flex items-center gap-3 mb-3 <?php echo e($p->is_available ? '' : 'opacity-50'); ?>" data-category="<?php echo e($p->category); ?>">
            <?php if($p->image): ?>
                <img src="<?php echo e(asset($p->image)); ?>" alt="<?php echo e($p->name); ?>" class="w-20 h-20 rounded-xl object-cover">
            <?php else: ?>
                <?php echo $__env->make('sando', ['class' => 'w-20 h-20 shrink-0 rounded-xl bg-pink-100 p-2'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endif; ?>
            <div class="flex-1">
                <div class="font-semibold"><?php echo e($p->name); ?></div>
                <div class="text-xs text-slate-500"><?php echo e($p->category); ?></div>
                <?php if($p->description): ?>
                    <div class="text-sm text-slate-500"><?php echo e($p->description); ?></div>
                <?php endif; ?>
                <div class="text-pink-600 font-bold"><?php echo e($rp($p->price)); ?></div>
            </div>
            <?php if($p->is_available): ?>
                <div class="flex items-center">
                    <button type="button" class="btn" onclick="change(this, -1)" aria-label="Kurangi">-</button>
                    <input type="number" name="qty[<?php echo e($p->id); ?>]" value="<?php echo e(old('qty.'.$p->id, 0)); ?>" data-name="<?php echo e($p->name); ?>"
                           data-price="<?php echo e($p->price); ?>" class="qty w-10 text-center bg-transparent" readonly>
                    <button type="button" class="btn" onclick="change(this, 1)" aria-label="Tambah">+</button>
                </div>
            <?php else: ?>
                <b class="text-red-600">Habis</b>
            <?php endif; ?>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p>Belum ada menu.</p>
    <?php endif; ?>

    <?php if($options->isNotEmpty()): ?>
        <h2 class="font-bold text-xl my-3">2. Custom Sando (Opsional)</h2>
        <div class="grid grid-cols-2 gap-2">
            <?php $__currentLoopData = $options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <label class="card">
                    <input type="checkbox" name="custom[]" value="<?php echo e($option->name); ?>" data-price="<?php echo e($option->price); ?>" class="custom"
                           <?php if(in_array($option->name, old('custom', []))): echo 'checked'; endif; ?>>
                    <?php echo e($option->name); ?> <?php echo e($option->price ? '(+'.$rp($option->price).')' : ''); ?>

                </label>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    <h2 class="font-bold text-xl my-3">3. Data Pemesan &amp; Pembayaran</h2>
    <label>Nama Lengkap *</label>
    <input name="customer_name" value="<?php echo e(old('customer_name')); ?>" class="input remember" required>

    <label>No. HP / WhatsApp *</label>
    <input name="phone" type="tel" value="<?php echo e(old('phone')); ?>" class="input remember" placeholder="08123456789" required>

    <label>Metode Pengambilan *</label>
    <select name="delivery_method" id="delivery" class="input">
        <?php $__currentLoopData = \App\Models\Order::DELIVERY; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($key); ?>" <?php if(old('delivery_method') === $key): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>

    <div id="addressBox">
        <label>Alamat Pengiriman *</label>
        <textarea name="address" id="address" class="input"><?php echo e(old('address')); ?></textarea>
    </div>

    <label>Catatan (Opsional)</label>
    <input name="note" value="<?php echo e(old('note')); ?>" class="input" placeholder="Contoh: potong jadi 2 bagian">

    <label>Metode Pembayaran *</label>
    <select name="payment_method" class="input">
        <?php $__currentLoopData = \App\Models\Order::PAYMENT; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($key); ?>" <?php if(old('payment_method') === $key): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>

    <div class="card">
        <b>Ringkasan Pesanan</b>
        <ul id="summary" class="text-sm mt-2"></ul>
    </div>

    <?php if($reviews->isNotEmpty()): ?>
        <div class="flex justify-between items-center mt-5 mb-2">
            <h2 class="font-bold text-xl">Kata Pelanggan</h2>
            <a href="<?php echo e(route('reviews')); ?>" class="text-pink-600 underline">Lihat semua</a>
        </div>
        <?php $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php echo $__env->make('review-item', ['r' => $r], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>

    <div class="fixed bottom-0 inset-x-0 bg-white border-t p-4">
        <div class="max-w-xl mx-auto flex justify-between items-center">
            <div><span id="count">0 item</span><div id="total" class="text-2xl font-bold text-pink-600">Rp 0</div></div>
            <button type="submit" class="btn" id="submit" <?php if(! $open): echo 'disabled'; endif; ?>><?php echo e($open ? 'Pesan Sekarang' : 'Toko Tutup'); ?></button>
        </div>
    </div>
</form>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>
    const $$ = (s) => document.querySelectorAll(s);
    const rupiah = (n) => 'Rp ' + n.toLocaleString('id-ID');
    let category = '';

    function total() {
        let sum = 0, count = 0;
        const summary = document.getElementById('summary');
        summary.textContent = '';
        const line = (text) => {
            const li = document.createElement('li');
            li.textContent = text;
            summary.appendChild(li);
        };
        $$('.qty').forEach(i => {
            if (+i.value > 0) {
                sum += i.value * i.dataset.price;
                count += +i.value;
                line(i.value + 'x ' + i.dataset.name + ' - ' + rupiah(i.value * i.dataset.price));
            }
        });
        if (count) $$('.custom:checked').forEach(c => { sum += +c.dataset.price; line('Custom: ' + c.value); });
        if (!count) line('Belum ada menu yang dipilih.');
        document.getElementById('total').textContent = rupiah(sum);
        document.getElementById('count').textContent = count + ' item';
        return count;
    }

    function change(button, step) {
        const input = button.parentElement.querySelector('.qty');
        input.value = Math.min(100, Math.max(0, +input.value + step));
        total();
        mark(input);
    }

    // Tandai menu yang dipilih dan beri efek kecil
    function mark(input) {
        input.closest('.product').classList.toggle('picked', +input.value > 0);
        [input, document.getElementById('total')].forEach(el => {
            el.classList.remove('pop');
            void el.offsetWidth;
            el.classList.add('pop');
        });
    }

    function addFavorite(id, button) {
        const input = document.querySelector(`[name="qty[${id}]"]`);
        if (!input) return;
        change(input, 1);
        button.textContent = `\u2713 ${input.value} di keranjang`;
    }

    function filter() {
        const q = document.getElementById('search').value.toLowerCase();
        $$('.product').forEach(card => {
            const show = card.textContent.toLowerCase().includes(q) && (!category || card.dataset.category === category);
            card.style.display = show ? '' : 'none';
        });
    }

    $$('.chip').forEach(chip => chip.onclick = () => {
        category = chip.dataset.filter;
        $$('.chip').forEach(c => c.classList.toggle('on', c === chip));
        filter();
    });
    document.getElementById('search').oninput = filter;

    const delivery = document.getElementById('delivery');
    const toggle = () => {
        const on = delivery.value === 'delivery';
        document.getElementById('addressBox').hidden = !on;
        document.getElementById('address').required = on;
    };
    delivery.onchange = toggle;
    $$('.custom').forEach(c => c.onchange = total);

    // Ingat nama & no HP di perangkat pembeli
    $$('.remember').forEach(i => {
        try {
            if (!i.value) i.value = localStorage.getItem(i.name) || '';
            i.addEventListener('input', () => localStorage.setItem(i.name, i.value));
        } catch (e) {}
    });

    const submit = document.getElementById('submit');
    document.getElementById('order').onsubmit = (e) => {
        if (!total()) {
            e.preventDefault();
            alert('Pilih minimal 1 menu dulu ya.');
            return;
        }
        submit.disabled = true;
    };
    window.addEventListener('pageshow', (e) => { if (e.persisted) location.reload(); });

    toggle();
    total();
    $$('.qty').forEach(i => i.closest('.product').classList.toggle('picked', +i.value > 0));
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\BunStory_App\toko-takeaway\resources\views/home.blade.php ENDPATH**/ ?>