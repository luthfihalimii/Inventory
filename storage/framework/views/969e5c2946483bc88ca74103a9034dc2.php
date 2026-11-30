<?php if($errors->any()): ?>
<div class="alert error" role="alert" aria-live="assertive">
    <strong><i class="fa-solid fa-triangle-exclamation"></i> Ada <?php echo e($errors->count()); ?> hal yang perlu diperbaiki.</strong>
    <p style="margin:5px 0 0;font-size:12px">Periksa keterangan berikut, perbaiki data yang diminta, lalu kirim kembali formulir.</p>
    <ul class="error-list"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
</div>
<?php endif; ?>
<?php /**PATH D:\Projects\Laravel\Inventory\resources\views/partials/errors.blade.php ENDPATH**/ ?>