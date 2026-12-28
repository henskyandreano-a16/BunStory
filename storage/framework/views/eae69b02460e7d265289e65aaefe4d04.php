<?php $__env->startSection('content'); ?>
<form method="POST" action="<?php echo e(route('admin.login')); ?>" class="card mt-20">
    <?php echo csrf_field(); ?>
    <h1 class="text-2xl font-bold mb-3">Login Admin</h1>
    <input type="password" name="password" class="input" placeholder="Password" required autofocus>
    <button class="btn w-full">Masuk</button>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\BunStory_App\toko-takeaway\resources\views/admin/login.blade.php ENDPATH**/ ?>