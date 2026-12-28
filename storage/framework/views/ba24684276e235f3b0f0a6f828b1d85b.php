<label>Nama Template<input name="name" maxlength="50" value="<?php echo e($t?->name); ?>" class="input" required></label>
<label>Layout
    <select name="layout" class="input">
        <?php $__currentLoopData = \App\Models\PhotoTemplate::LAYOUTS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($key); ?>" <?php if($t?->layout === $key): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</label>
<div class="flex gap-4 mb-3">
    <label>Warna Latar<input type="color" name="bg_color" value="<?php echo e($t?->bg_color ?? '#f9a8d4'); ?>" class="block w-20 h-10"></label>
    <label>Warna Tulisan<input type="color" name="text_color" value="<?php echo e($t?->text_color ?? '#831843'); ?>" class="block w-20 h-10"></label>
</div>
<label>Tulisan Bawah (opsional)<input name="caption" maxlength="40" value="<?php echo e($t?->caption); ?>" class="input"></label>
<label>Bingkai PNG (opsional)<input type="file" name="frame" accept="image/png,image/webp" class="input"></label>
<button type="button" class="guide underline text-pink-600 text-sm block mb-3">Unduh panduan bingkai</button>
<?php /**PATH D:\BunStory_App\toko-takeaway\resources\views/admin/photobooth-fields.blade.php ENDPATH**/ ?>