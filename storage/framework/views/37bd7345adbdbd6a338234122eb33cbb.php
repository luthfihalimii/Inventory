<?php $__env->startSection('title','Detail Pengembalian'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-heading"><div><div class="eyebrow">RETURN INSPECTION</div><h1>Detail pengembalian</h1><p class="muted">Detail barang yang dikembalikan dan hasil pemeriksaan.</p></div></div>
<section class="panel">
    <dl class="detail-list">
        <div><dt>Kode peminjaman</dt><dd><?php echo e($return->loanRequest?->kode_pengajuan); ?></dd></div>
        <div><dt>Pengaju</dt><dd><?php echo e($return->applicant?->nama); ?></dd></div>
        <div><dt>Status pengembalian</dt><dd><?php echo e($return->status); ?></dd></div>
        <div><dt>Waktu pengembalian diminta</dt><dd><?php echo e($return->waktu_pengembalian_diminta?->locale('id')->translatedFormat('D, j M Y \j\a\m H.i') ?? '—'); ?> WIB</dd></div>
        <div><dt>Pengajuan dikirim</dt><dd><?php echo e($return->waktu_pengajuan?->locale('id')->translatedFormat('D, j M Y \j\a\m H.i') ?? '—'); ?> WIB</dd></div>
        <div><dt>Catatan pengguna</dt><dd><?php echo e($return->catatan_pengguna ?? '—'); ?></dd></div>
    </dl>
</section>
<section class="panel">
    <h2>Foto kondisi barang saat dikembalikan</h2>
    <p class="muted">Foto ini diunggah oleh peminjam dan hanya dapat dilihat oleh peminjam terkait serta pengelola yang berwenang.</p>
    <?php $__empty_1 = true; $__currentLoopData = $return->photos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <a href="<?php echo e(route('return-photos.show', $photo)); ?>" target="_blank" rel="noopener"
           title="Buka foto <?php echo e($loop->iteration); ?>"
           style="display:inline-block; width:min(100%, 280px); margin:8px 10px 8px 0; vertical-align:top;">
            <img src="<?php echo e(route('return-photos.show', $photo)); ?>"
                 alt="Foto kondisi barang saat pengembalian <?php echo e($loop->iteration); ?>"
                 loading="lazy"
                 style="display:block; width:100%; height:210px; object-fit:cover; border:1px solid var(--border, #d7dee8); border-radius:12px; background:#f3f4f6;">
            <span class="muted" style="display:block; padding-top:6px;">Foto <?php echo e($loop->iteration); ?> · Klik untuk memperbesar</span>
        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="muted">Tidak ada foto terlampir.</p>
    <?php endif; ?>
</section>
<?php if(auth()->user()->roles()->where('nama','ADMIN')->exists()): ?>
<section class="panel"><h2>Pemeriksaan unit</h2>
    <form method="POST" action="<?php echo e(route('return-records.verify',$return)); ?>"><?php echo csrf_field(); ?>
        <div class="table-wrap"><table><thead><tr><th>Unit</th><th>Kondisi hasil pemeriksaan</th><th>Catatan</th></tr></thead><tbody>
        <?php $__currentLoopData = $return->loanRequest->details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $__currentLoopData = $detail->allocatedUnits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $allocation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr><td><?php echo e($allocation->inventoryUnit?->kode_unit); ?></td><td><select name="units[<?php echo e($allocation->inventory_unit_id); ?>][kondisi]"><option value="GOOD">Baik</option><option value="MINOR_DAMAGE">Rusak ringan</option><option value="DAMAGED">Rusak</option></select></td><td><input name="units[<?php echo e($allocation->inventory_unit_id); ?>][catatan]"></td></tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody></table></div>
        <div class="field" style="margin:14px 0"><label>Catatan Admin</label><textarea name="catatan_admin"></textarea></div>
        <div class="field" style="margin:14px 0"><label>Hasil verifikasi</label><select name="hasil"><option value="VERIFIED">Terverifikasi</option><option value="ISSUE_FOUND">Ditemukan masalah</option></select></div>
        <button class="btn btn-primary" type="submit">Simpan verifikasi</button>
    </form>
</section>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\inventarisENT\resources\views/return-records/show.blade.php ENDPATH**/ ?>