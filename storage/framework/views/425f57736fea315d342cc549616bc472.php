<?php $__env->startSection('title','Edit Anggota'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-head"><div><h1>Edit Anggota</h1><p class="sub">Perbarui identitas keanggotaan.</p></div></div>
<form class="card" method="POST" action="<?php echo e(route('members.update',$member)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?><?php echo $__env->make('members._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<p class="hint">Akun yang sudah terhubung tidak diubah melalui formulir identitas ini.</p><p><button class="btn">Simpan perubahan</button></p></form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\inventarisENT\resources\views/members/edit.blade.php ENDPATH**/ ?>