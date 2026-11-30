<?php $__env->startSection('title','Edit Jenis Inventaris'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-head"><div><h1>Edit Jenis Inventaris</h1><p class="sub">Perbarui informasi jenis barang.</p></div></div>
<form class="card" method="POST" action="<?php echo e(route('inventory-items.update',$item)); ?>" enctype="multipart/form-data"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?><?php echo $__env->make('inventory-items._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><p style="margin-top:18px"><button class="btn">Simpan perubahan</button></p></form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Projects\Laravel\Inventory\resources\views/inventory-items/edit.blade.php ENDPATH**/ ?>