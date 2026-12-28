<footer class="text-center text-sm text-slate-500 px-4 pt-4 <?php echo e(request()->routeIs('home') ? 'pb-32' : 'pb-8'); ?>">
    <?php echo $__env->make('sando', ['class' => 'w-12 h-12 mx-auto float'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <b class="block text-pink-600 text-base">Bun Story</b>
    <p>Nikmat Sando &amp; Daging Segar Dalam Sekali Klik</p>
    <p class="mt-2">
        <a href="<?php echo e(route('home')); ?>" class="underline">Menu</a> &middot;
        <a href="<?php echo e(route('reviews')); ?>" class="underline">Ulasan</a> &middot;
        <a href="<?php echo e(route('photobooth')); ?>" class="underline">Photobooth</a> &middot;
        <a href="<?php echo e(\App\Models\Setting::waUrl('Halo Bun Story, saya mau bertanya.')); ?>" target="_blank" rel="noopener" class="underline">WhatsApp</a>
    </p>
</footer>
<?php /**PATH D:\BunStory_App\toko-takeaway\resources\views/buyer-footer.blade.php ENDPATH**/ ?>