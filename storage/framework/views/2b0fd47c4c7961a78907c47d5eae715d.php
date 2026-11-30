<?php $__env->startSection('title', 'Tambah Jenis Inventaris'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-head">
        <div>
            <h1>Tambah Jenis Inventaris</h1>
            <p class="sub">
                Daftarkan jenis barang sebelum menambahkan unit fisiknya.
            </p>
        </div>
    </div>

    <form
        class="card"
        method="POST"
        action="<?php echo e(route('inventory-items.store')); ?>"
        enctype="multipart/form-data"
    >
        <?php echo csrf_field(); ?>

        <?php echo $__env->make('inventory-items._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <p style="margin-top: 18px">
            <button type="submit" class="btn">Simpan</button>

            <a
                class="btn secondary"
                href="<?php echo e(route('inventory-items.index')); ?>"
            >
                Batal
            </a>
        </p>
    </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\inventarisENT\resources\views/inventory-items/create.blade.php ENDPATH**/ ?>