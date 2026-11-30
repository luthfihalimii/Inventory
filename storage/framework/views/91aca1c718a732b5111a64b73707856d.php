<?php $__env->startSection('title','Tambah Unit Inventaris'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-head"><div><h1>Tambah Unit Inventaris</h1><p class="sub">Satu entri mewakili satu barang fisik.</p></div></div>
<form class="card" method="POST" action="<?php echo e(route('inventory-units.store')); ?>"><?php echo csrf_field(); ?> <?php echo $__env->make('inventory-units._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><p style="margin-top:18px"><button class="btn">Simpan unit</button></p></form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\inventarisENT\resources\views/inventory-units/create.blade.php ENDPATH**/ ?>