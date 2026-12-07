<?php
    $statusLabels = [
        'PENDING' => 'Menunggu keputusan',
        'APPROVED' => 'Disetujui',
        'NEEDS_ADJUSTMENT' => 'Perlu penyesuaian',
        'REJECTED' => 'Ditolak',
        'BORROWED' => 'Sedang dipinjam',
        'RETURN_PENDING' => 'Menunggu pengembalian',
        'RETURN_ISSUE' => 'Perlu pemeriksaan',
        'COMPLETED' => 'Selesai',
        'CANCELLED' => 'Dibatalkan',
    ];
    $statusClass = in_array($loan->status, ['REJECTED', 'RETURN_ISSUE'], true)
        ? 'status-danger'
        : (in_array($loan->status, ['PENDING', 'NEEDS_ADJUSTMENT', 'RETURN_PENDING'], true)
            ? 'status-warning'
            : (in_array($loan->status, ['APPROVED', 'BORROWED', 'COMPLETED'], true) ? 'status-success' : 'status-info'));
?>
<article class="loan-quick-view">
    <header class="loan-quick-view-header">
        <div>
            <span class="eyebrow">RINGKASAN PENGAJUAN</span>
            <h2 id="loanQuickViewTitle"><?php echo e($loan->kode_pengajuan); ?></h2>
        </div>
        <button class="icon-button" type="button" data-close-loan-detail aria-label="Tutup detail pengajuan">
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>
    </header>
    <div class="loan-quick-view-status">
        <span class="status <?php echo e($statusClass); ?>"><?php echo e($loan->pendingCancellationRequest ? 'Pembatalan diajukan' : ($statusLabels[$loan->status] ?? str_replace('_', ' ', $loan->status))); ?></span>
        <span class="status <?php echo e($loan->kategori === 'URGENT' ? 'status-warning' : 'status-info'); ?>"><?php echo e($loan->kategori === 'URGENT' ? 'Mendesak' : 'Terjadwal'); ?></span>
    </div>
    <dl class="loan-quick-view-meta">
        <div><dt>Pengaju</dt><dd><?php echo e($loan->user?->member?->nama ?? $loan->user?->username ?? '—'); ?></dd></div>
        <div><dt>Mulai</dt><dd><?php echo e($loan->waktu_mulai?->locale('id')->translatedFormat('D, j M Y \j\a\m H.i') ?? '—'); ?> WIB</dd></div>
        <div><dt>Selesai</dt><dd><?php echo e($loan->waktu_selesai?->locale('id')->translatedFormat('D, j M Y \j\a\m H.i') ?? '—'); ?> WIB</dd></div>
    </dl>
    <?php if($loan->catatan): ?>
        <section class="loan-quick-view-note">
            <strong>Catatan peminjam</strong>
            <p><?php echo e($loan->catatan); ?></p>
        </section>
    <?php endif; ?>
    <?php if($loan->pendingCancellationRequest): ?>
        <section class="loan-quick-view-note is-warning">
            <strong>Alasan pembatalan</strong>
            <p><?php echo e($loan->pendingCancellationRequest->reason); ?></p>
        </section>
    <?php endif; ?>
    <section class="loan-quick-view-items">
        <div class="loan-quick-view-section-heading">
            <div><h3>Barang yang diajukan</h3><span><?php echo e($loan->details->count()); ?> jenis barang</span></div>
        </div>
        <?php $__empty_1 = true; $__currentLoopData = $loan->details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <article class="loan-quick-view-item">
                <div><strong><?php echo e($detail->inventoryItem?->nama ?? 'Inventaris tidak ditemukan'); ?></strong><span><?php echo e($detail->inventoryItem?->kode_item ?? '—'); ?></span></div>
                <span class="status status-info"><?php echo e($detail->jumlah); ?> unit</span>
                <?php if($detail->allocatedUnits->isNotEmpty()): ?>
                    <div class="loan-quick-view-allocations">
                        <?php $__currentLoopData = $detail->allocatedUnits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $allocation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <span><?php echo e($allocation->inventoryUnit?->kode_unit ?? 'Unit'); ?></span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="muted">Belum ada detail barang pada pengajuan ini.</p>
        <?php endif; ?>
    </section>
    <footer class="loan-quick-view-footer">
        <a class="btn btn-primary" href="<?php echo e(route('loan-requests.show', $loan)); ?>">Buka detail &amp; tindak lanjut</a>
        <button class="btn btn-secondary" type="button" data-close-loan-detail>Tutup</button>
    </footer>
</article>
<?php /**PATH C:\wamp64\www\inventarisENT\resources\views/loan-requests/_quick-view.blade.php ENDPATH**/ ?>