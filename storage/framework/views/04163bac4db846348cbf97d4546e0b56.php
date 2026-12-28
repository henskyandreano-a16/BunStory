<?php $__env->startSection('width', 'max-w-6xl'); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('admin.header', ['tab' => 'photobooth'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="card mb-4">
    <h2 class="font-bold text-xl mb-2">Foto Kiriman Pembeli (<?php echo e($results->total()); ?>)</h2>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-2">
        <?php $__empty_1 = true; $__currentLoopData = $results; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $result): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="text-center text-sm">
                <a href="<?php echo e(route('admin.photobooth.photo', $result)); ?>" data-zoom>
                    <img src="<?php echo e(route('admin.photobooth.photo', $result)); ?>" alt="Foto kiriman" loading="lazy" class="h-56 w-full object-contain rounded-xl bg-pink-50">
                </a>
                <b class="block truncate"><?php echo e($result->name ?: 'Tanpa nama'); ?></b>
                <span class="text-slate-500"><?php echo e($result->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i')); ?></span>
                <div class="flex justify-center gap-3">
                    <a href="<?php echo e(route('admin.photobooth.photo', $result)); ?>" download="bunstory-<?php echo e($result->id); ?>.jpg" class="underline text-pink-600">Unduh</a>
                    <form method="POST" action="<?php echo e(route('admin.photobooth.photo.destroy', $result)); ?>" onsubmit="return confirm('Hapus foto ini?')">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button class="underline text-red-600">Hapus</button>
                    </form>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="col-span-2 md:col-span-4">Belum ada foto kiriman.</p>
        <?php endif; ?>
    </div>
    <?php echo e($results->links()); ?>

</div>

<form method="POST" action="<?php echo e(route('admin.photobooth.store')); ?>" enctype="multipart/form-data" class="card mb-4 tpl">
    <?php echo csrf_field(); ?>
    <h2 class="font-bold text-xl mb-2">Tambah Template Photobooth</h2>
    <div class="flex flex-wrap gap-4">
        <div class="flex-1 min-w-[240px]">
            <?php echo $__env->make('admin.photobooth-fields', ['t' => null], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <button class="btn">+ Tambah Template</button>
        </div>
        <canvas class="h-80 max-w-full object-contain mx-auto"></canvas>
    </div>
</form>

<p class="card mb-4 text-sm">
    Bingkai PNG bersifat opsional, untuk hiasan sendiri (stiker, maskot, logo). Buat sesuai ukuran layout,
    dan <b>bagian tempat foto harus transparan</b>. Bingkai ditaruh paling atas, jadi area bawah juga harus transparan kalau tulisan template ingin tetap terlihat. Klik "Unduh panduan bingkai" untuk melihat posisi kotak fotonya.
</p>

<div class="grid md:grid-cols-2 gap-4">
    <?php $__empty_1 = true; $__currentLoopData = $templates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="card <?php echo e($t->is_active ? '' : 'opacity-60'); ?>">
            <form method="POST" action="<?php echo e(route('admin.photobooth.update', $t)); ?>" enctype="multipart/form-data"
                  class="tpl" data-frame="<?php echo e($t->frameUrl()); ?>">
                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                <canvas class="h-72 max-w-full object-contain mx-auto mb-3"></canvas>
                <?php echo $__env->make('admin.photobooth-fields', ['t' => $t], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php if($t->frame): ?>
                    <label class="block mb-3"><input type="checkbox" name="remove_frame" value="1"> Hapus bingkai PNG</label>
                <?php endif; ?>
                <button class="btn">Simpan Perubahan</button>
            </form>
            <div class="flex gap-3 items-center mt-3">
                <form method="POST" action="<?php echo e(route('admin.photobooth.toggle', $t)); ?>">
                    <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                    <button class="btn-light"><?php echo e($t->is_active ? 'Sembunyikan' : 'Tampilkan'); ?></button>
                </form>
                <form method="POST" action="<?php echo e(route('admin.photobooth.destroy', $t)); ?>" onsubmit="return confirm('Hapus template ini?')">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button class="underline text-red-600">Hapus</button>
                </form>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="card md:col-span-2">Belum ada template.</p>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<?php echo $__env->make('booth-draw', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<script>
    document.querySelectorAll('.tpl').forEach(form => {
        const field = (name) => form.querySelector(`[name="${name}"]`);
        const canvas = form.querySelector('canvas');
        let uploaded = null;
        let queue = Promise.resolve();

        const preview = () => queue = queue.then(() => drawBooth(canvas, {
            layout: field('layout').value,
            bg: field('bg_color').value,
            text: field('text_color').value,
            caption: field('caption').value,
            frame: uploaded || (field('remove_frame')?.checked ? null : form.dataset.frame),
        }));

        form.addEventListener('input', preview);
        field('frame').addEventListener('change', (e) => {
            uploaded = e.target.files[0] ? URL.createObjectURL(e.target.files[0]) : null;
            preview();
        });

        // Panduan: gambar berwarna dengan lubang transparan di posisi foto
        form.querySelector('.guide').onclick = () => {
            const layout = LAYOUTS[field('layout').value];
            const guide = document.createElement('canvas');
            guide.width = layout.w;
            guide.height = layout.h;
            const ctx = guide.getContext('2d');
            ctx.fillStyle = field('bg_color').value;
            ctx.fillRect(0, 0, layout.w, layout.h);
            layout.slots.forEach(slot => ctx.clearRect(...slot));
            const link = document.createElement('a');
            link.href = guide.toDataURL('image/png');
            link.download = `panduan-bingkai-${field('layout').value}.png`;
            link.click();
        };
        preview();
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\BunStory_App\toko-takeaway\resources\views/admin/photobooth.blade.php ENDPATH**/ ?>