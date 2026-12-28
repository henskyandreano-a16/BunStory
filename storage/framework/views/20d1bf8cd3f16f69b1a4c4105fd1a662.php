<div class="card mb-3">
    <div class="flex justify-between">
        <b><?php echo e($r->customer->name); ?></b>
        <span class="text-sm text-slate-500"><?php echo e($r->created_at->timezone('Asia/Jakarta')->format('d/m/Y')); ?></span>
    </div>
    <?php if($r->rating): ?>
        <div class="text-amber-500"><?php echo e(str_repeat('★', $r->rating)); ?><?php echo e(str_repeat('☆', 5 - $r->rating)); ?></div>
    <?php else: ?>
        <div class="text-sm text-pink-600"><?php echo e(\App\Models\Review::TYPES[$r->type]); ?></div>
    <?php endif; ?>
    <p class="break-words"><?php echo e($r->body); ?></p>
    <?php if($r->photo): ?>
        <a href="<?php echo e(route('reviews.photo', $r)); ?>" data-zoom>
            <img src="<?php echo e(route('reviews.photo', $r)); ?>" alt="Foto dari <?php echo e($r->customer->name); ?>" loading="lazy" class="mt-2 max-h-48 rounded-xl">
        </a>
    <?php endif; ?>
    <?php if($r->reply): ?>
        <div class="rounded-xl bg-pink-50 p-3 mt-2"><b>Balasan Admin:</b> <?php echo e($r->reply); ?></div>
    <?php endif; ?>
</div>
<?php /**PATH D:\BunStory_App\toko-takeaway\resources\views/review-item.blade.php ENDPATH**/ ?>