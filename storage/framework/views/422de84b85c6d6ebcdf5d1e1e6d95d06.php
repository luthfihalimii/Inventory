<?php $__env->startSection('title','Pengajuan Peminjaman'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-heading">
    <div>
        <div class="eyebrow">LOAN MANAGEMENT</div>
        <h1><?php echo e(auth()->user()->roles()->where('nama','USER')->exists() ? 'Peminjaman saya' : 'Pengajuan peminjaman'); ?></h1>
        <p class="muted">Transaksi aktif, riwayat peminjaman selesai, dan pengajuan yang tidak dilanjutkan ditampilkan terpisah.</p>
    </div>
    <div class="actions">
        <?php if(auth()->user()->roles()->whereIn('nama',['ADMIN','SUPER_ADMIN'])->exists()): ?>
            <a class="btn btn-secondary" href="<?php echo e(route('reports.index')); ?>"><i class="fa-solid fa-file-export"></i> Pusat laporan</a>
        <?php else: ?>
            <button class="btn btn-secondary" type="button" onclick="window.print()"><i class="fa-solid fa-print"></i> Cetak / simpan PDF</button>
        <?php endif; ?>
        <?php if(auth()->user()->roles()->where('nama','USER')->exists()): ?>
            <a class="btn btn-primary" href="<?php echo e(route('inventory-items.index')); ?>"><i class="fa-solid fa-plus"></i> Ajukan peminjaman</a>
        <?php endif; ?>
    </div>
</div>

<section class="panel">
    <div class="table-tools loan-filter-tools">
        <div>
            <h2>Filter transaksi</h2>
            <p class="muted loan-filter-hint">Hasil diperbarui otomatis saat filter berubah.</p>
        </div>
        <form method="GET" action="<?php echo e(route('loan-requests.index')); ?>" data-live-filter class="actions loan-filter-form">
            <div class="search-field">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari kode pengajuan, kode nama, atau pemohon..." autocomplete="off">
            </div>
            <select name="status" data-searchable-select data-search-placeholder="Cari status..." style="width:auto">
                <option value="">Semua status</option>
                <?php $__currentLoopData = ['PENDING','APPROVED','NEEDS_ADJUSTMENT','CANCELLATION_REQUESTED','REJECTED','BORROWED','RETURN_PENDING','RETURN_ISSUE','COMPLETED','CANCELLED']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($status); ?>" <?php if(request('status') === $status): echo 'selected'; endif; ?>><?php echo e($status === 'CANCELLATION_REQUESTED' ? 'PERMOHONAN PEMBATALAN' : str_replace('_',' ',$status)); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <select name="kategori" data-searchable-select data-search-placeholder="Cari kategori..." style="width:auto">
                <option value="">Semua kategori</option>
                <option value="URGENT" <?php if(request('kategori') === 'URGENT'): echo 'selected'; endif; ?>>Mendesak</option>
                <option value="SCHEDULED" <?php if(request('kategori') === 'SCHEDULED'): echo 'selected'; endif; ?>>Terjadwal</option>
            </select>
            <label class="sr-only" for="loan-from">Dari tanggal</label>
            <input id="loan-from" type="date" name="from" value="<?php echo e(request('from')); ?>" aria-label="Dari tanggal">
            <label class="sr-only" for="loan-to">Sampai tanggal</label>
            <input id="loan-to" type="date" name="to" value="<?php echo e(request('to')); ?>" aria-label="Sampai tanggal">
            <button class="btn btn-primary btn-sm" type="submit"><i class="fa-solid fa-filter"></i> Filter</button>
            <a class="btn btn-ghost btn-sm" href="<?php echo e(route('loan-requests.index')); ?>">Reset</a>
        </form>
    </div>
</section>

<?php ($loanStatusLabels = ['PENDING' => 'Menunggu keputusan', 'APPROVED' => 'Disetujui', 'NEEDS_ADJUSTMENT' => 'Perlu penyesuaian', 'CANCELLATION_REQUESTED' => 'Pembatalan diajukan', 'REJECTED' => 'Ditolak', 'BORROWED' => 'Sedang dipinjam', 'RETURN_PENDING' => 'Menunggu pengembalian', 'RETURN_ISSUE' => 'Perlu pemeriksaan', 'COMPLETED' => 'Selesai', 'CANCELLED' => 'Dibatalkan']); ?>
<nav class="loan-status-summary" aria-label="Ringkasan status peminjaman">
    <a href="#ongoing-loans"><span class="loan-status-summary-icon"><i class="fa-solid fa-arrows-rotate" aria-hidden="true"></i></span><span><strong><?php echo e($ongoingRequests->total()); ?></strong><small>Berlangsung</small></span><i class="fa-solid fa-arrow-down" aria-hidden="true"></i></a>
    <a href="#completed-loans"><span class="loan-status-summary-icon success"><i class="fa-solid fa-circle-check" aria-hidden="true"></i></span><span><strong><?php echo e($completedRequests->total()); ?></strong><small>Selesai</small></span><i class="fa-solid fa-arrow-down" aria-hidden="true"></i></a>
    <a href="#closed-loans"><span class="loan-status-summary-icon muted"><i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i></span><span><strong><?php echo e($closedRequests->total()); ?></strong><small>Ditutup</small></span><i class="fa-solid fa-arrow-down" aria-hidden="true"></i></a>
</nav>

<section class="panel loan-status-panel" id="ongoing-loans">
    <div class="section-heading">
        <div>
            <h2><i class="fa-solid fa-arrows-rotate"></i> Transaksi berlangsung</h2>
            <p class="muted">Pengajuan yang masih berada dalam proses peminjaman atau pengembalian.</p>
        </div>
        <span class="status status-info"><?php echo e($ongoingRequests->total()); ?> transaksi</span>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Kode pengajuan</th><th>Pengaju</th><th>Kategori</th><th>Periode</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $ongoingRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><strong><?php echo e($loan->kode_pengajuan); ?></strong></td>
                    <td><?php echo e($loan->user?->member?->kode ?? '—'); ?> · <?php echo e($loan->user?->member?->nama ?? $loan->user?->username ?? '—'); ?></td>
                    <td><span class="status <?php echo e($loan->kategori === 'URGENT' ? 'status-warning' : 'status-info'); ?>"><?php echo e($loan->kategori === 'URGENT' ? 'Mendesak' : 'Terjadwal'); ?></span></td>
                    <td><?php echo e($loan->waktu_mulai?->locale('id')->translatedFormat('D, j M Y \j\a\m H.i') ?? '—'); ?> WIB<div class="muted" style="font-size:10px">s.d. <?php echo e($loan->waktu_selesai?->locale('id')->translatedFormat('D, j M Y \j\a\m H.i') ?? '—'); ?> WIB</div></td>
                    <td><span class="status <?php echo e($loan->pendingCancellationRequest || in_array($loan->status, ['PENDING', 'NEEDS_ADJUSTMENT'], true) ? 'status-warning' : ($loan->status === 'RETURN_ISSUE' ? 'status-danger' : 'status-info')); ?>"><?php echo e($loan->pendingCancellationRequest ? 'Pembatalan diajukan' : ($loanStatusLabels[$loan->status] ?? str_replace('_',' ',$loan->status))); ?></span></td>
                    <td><a class="btn btn-secondary btn-sm" href="<?php echo e(route('loan-requests.show',$loan)); ?>" data-loan-detail-url="<?php echo e(route('loan-requests.quick-view',$loan)); ?>" aria-label="Detail pengajuan <?php echo e($loan->kode_pengajuan); ?>"><i class="fa-regular fa-eye"></i></a></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="6"><div class="empty-state"><i class="fa-solid fa-clipboard-check"></i><strong>Tidak ada transaksi yang sedang berlangsung</strong><span>Pengajuan yang masih diproses akan muncul di bagian ini.</span></div></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="pagination"><?php echo e($ongoingRequests->links()); ?></div>
</section>

<section class="panel loan-status-panel success-history" id="completed-loans">
    <div class="section-heading">
        <div>
            <h2><i class="fa-solid fa-circle-check"></i> Peminjaman selesai</h2>
            <p class="muted">Riwayat barang yang sudah dikembalikan dan diverifikasi.</p>
        </div>
        <span class="status status-success"><?php echo e($completedRequests->total()); ?> selesai</span>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Kode pengajuan</th><th>Pengaju</th><th>Kategori</th><th>Periode</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $completedRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><strong><?php echo e($loan->kode_pengajuan); ?></strong></td>
                    <td><?php echo e($loan->user?->member?->kode ?? '—'); ?> · <?php echo e($loan->user?->member?->nama ?? $loan->user?->username ?? '—'); ?></td>
                    <td><span class="status <?php echo e($loan->kategori === 'URGENT' ? 'status-warning' : 'status-info'); ?>"><?php echo e($loan->kategori === 'URGENT' ? 'Mendesak' : 'Terjadwal'); ?></span></td>
                    <td><?php echo e($loan->waktu_mulai?->locale('id')->translatedFormat('D, j M Y \j\a\m H.i') ?? '—'); ?> WIB<div class="muted" style="font-size:10px">s.d. <?php echo e($loan->waktu_selesai?->locale('id')->translatedFormat('D, j M Y \j\a\m H.i') ?? '—'); ?> WIB</div></td>
                    <td><span class="status status-success">Selesai</span></td>
                    <td><a class="btn btn-secondary btn-sm" href="<?php echo e(route('loan-requests.show',$loan)); ?>" data-loan-detail-url="<?php echo e(route('loan-requests.quick-view',$loan)); ?>" aria-label="Lihat riwayat <?php echo e($loan->kode_pengajuan); ?>"><i class="fa-regular fa-eye"></i></a></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="6"><div class="empty-state"><i class="fa-solid fa-box-open"></i><strong>Belum ada success history</strong><span>Transaksi akan masuk ke sini setelah pengembalian selesai diverifikasi oleh Korlab.</span></div></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="pagination"><?php echo e($completedRequests->links()); ?></div>
</section>

<section class="panel loan-status-panel" id="closed-loans">
    <div class="section-heading">
        <div>
            <h2><i class="fa-solid fa-clock-rotate-left"></i> Riwayat tidak dilanjutkan</h2>
            <p class="muted">Pengajuan yang ditolak atau dibatalkan. Data tetap tersedia untuk keperluan penelusuran.</p>
        </div>
        <span class="status status-warning"><?php echo e($closedRequests->total()); ?> transaksi</span>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Kode pengajuan</th><th>Pengaju</th><th>Kategori</th><th>Periode</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $closedRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><strong><?php echo e($loan->kode_pengajuan); ?></strong></td>
                    <td><?php echo e($loan->user?->member?->kode ?? '—'); ?> · <?php echo e($loan->user?->member?->nama ?? $loan->user?->username ?? '—'); ?></td>
                    <td><?php echo e($loan->kategori === 'URGENT' ? 'Mendesak' : 'Terjadwal'); ?></td>
                    <td><?php echo e($loan->waktu_mulai?->locale('id')->translatedFormat('D, j M Y \j\a\m H.i') ?? '—'); ?> WIB<div class="muted" style="font-size:10px">s.d. <?php echo e($loan->waktu_selesai?->locale('id')->translatedFormat('D, j M Y \j\a\m H.i') ?? '—'); ?> WIB</div></td>
                    <td><span class="status <?php echo e($loan->status === 'REJECTED' ? 'status-danger' : 'status-warning'); ?>"><?php echo e($loanStatusLabels[$loan->status] ?? str_replace('_',' ',$loan->status)); ?></span></td>
                    <td><a class="btn btn-secondary btn-sm" href="<?php echo e(route('loan-requests.show',$loan)); ?>" data-loan-detail-url="<?php echo e(route('loan-requests.quick-view',$loan)); ?>" aria-label="Lihat detail <?php echo e($loan->kode_pengajuan); ?>"><i class="fa-regular fa-eye"></i></a></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="6"><div class="empty-state"><i class="fa-solid fa-folder-open"></i><strong>Tidak ada riwayat yang ditutup</strong><span>Pengajuan yang ditolak atau dibatalkan akan muncul di sini.</span></div></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="pagination"><?php echo e($closedRequests->links()); ?></div>
</section>
<dialog class="loan-detail-dialog" id="loanDetailDialog" aria-labelledby="loanQuickViewTitle">
    <div class="loan-detail-content" id="loanDetailContent" aria-live="polite"></div>
</dialog>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('head'); ?>
<style>
.loan-filter-tools { display: grid; grid-template-columns: 1fr; gap: 14px; align-items: start; }
.loan-filter-hint { margin: 4px 0 0; font-size: 13px; }
.loan-filter-form { display: grid; grid-template-columns: minmax(220px, 2fr) repeat(4, minmax(145px, 1fr)) auto auto; gap: 10px; align-items: center; width: 100%; }
.loan-filter-form > * { min-width: 0; }
.loan-filter-form .search-field { width: 100%; min-width: 0; max-width: none; }
.loan-filter-form .searchable-select-wrap { display: block; width: 100%; min-width: 0; max-width: none; }
.loan-filter-form input[type="date"] { width: 100%; min-width: 0; }
.loan-filter-form .btn { min-height: 40px; white-space: nowrap; }
.loan-status-summary{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin:18px 0}.loan-status-summary>a{display:flex;align-items:center;gap:12px;padding:14px 16px;border:1px solid var(--line);border-radius:12px;background:var(--surface);color:var(--text);box-shadow:var(--shadow)}.loan-status-summary>a>span:nth-child(2){display:grid;gap:1px;flex:1}.loan-status-summary strong{font-size:20px}.loan-status-summary small{font-size:11px;color:var(--muted)}.loan-status-summary>a>i{font-size:11px;color:var(--muted)}.loan-status-summary-icon{width:36px;height:36px;display:grid;place-items:center;border-radius:10px;background:var(--blue-soft);color:var(--navy)}.loan-status-summary-icon.success{background:#DCFCE7;color:#15803D}.loan-status-summary-icon.muted{background:var(--surface-2);color:var(--muted)}.loan-status-panel{scroll-margin-top:90px;margin-bottom:20px}.loan-status-panel>.section-heading{margin-bottom:16px}
html[data-theme="dark"] .loan-status-summary-icon.success{background:rgba(22,163,74,.18);color:#4ADE80}
.loan-detail-dialog{width:min(680px,calc(100vw - 28px));max-height:calc(100dvh - 28px);padding:0;border:1px solid var(--line);border-radius:16px;background:var(--surface);color:var(--text);box-shadow:0 24px 80px rgba(0,0,0,.3)}
.loan-detail-dialog::backdrop{background:rgba(5,15,28,.62);backdrop-filter:blur(3px)}
.loan-detail-content{padding:22px}
.loan-detail-loading{min-height:180px;display:grid;place-items:center;color:var(--muted)}
.loan-quick-view-header,.loan-quick-view-section-heading{display:flex;align-items:flex-start;justify-content:space-between;gap:12px}
.loan-quick-view-header{margin-bottom:14px}
.loan-quick-view-header h2{margin:4px 0 0;font-size:21px}
.loan-quick-view-status{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:12px}
.loan-quick-view-meta{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px;margin:0}
.loan-quick-view-meta>div{padding:11px;background:var(--surface-2);border:1px solid var(--line);border-radius:10px;min-width:0}
.loan-quick-view-meta dt{font-size:10px;color:var(--muted)}
.loan-quick-view-meta dd{margin:4px 0 0;font-size:11px;font-weight:700;overflow-wrap:anywhere}
.loan-quick-view-note{margin-top:12px;padding:12px;border:1px solid var(--line);border-radius:10px;background:var(--surface-2)}
.loan-quick-view-note strong{font-size:11px}
.loan-quick-view-note p{margin:4px 0 0;font-size:12px;white-space:pre-line}
.loan-quick-view-note.is-warning{background:var(--warning-soft);border-color:var(--warning)}
.loan-quick-view-items{margin-top:18px}
.loan-quick-view-section-heading{align-items:center;margin-bottom:8px}
.loan-quick-view-section-heading h3{margin:0;font-size:14px}
.loan-quick-view-section-heading span{font-size:10px;color:var(--muted)}
.loan-quick-view-item{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:4px 10px;padding:11px 0;border-top:1px solid var(--line)}
.loan-quick-view-item>div:first-child{min-width:0}
.loan-quick-view-item strong,.loan-quick-view-item>div:first-child span{display:block}
.loan-quick-view-item strong{font-size:12px}
.loan-quick-view-item>div:first-child span{font-size:10px;color:var(--muted)}
.loan-quick-view-allocations{grid-column:1/-1;display:flex;flex-wrap:wrap;gap:5px}
.loan-quick-view-allocations span{padding:3px 7px;border-radius:6px;background:var(--surface-2);font-size:10px;color:var(--muted)}
.loan-quick-view-footer{display:flex;justify-content:flex-end;gap:8px;margin-top:18px;padding-top:14px;border-top:1px solid var(--line)}
.loan-detail-error{display:grid;justify-items:center;gap:8px;padding:22px;text-align:center}
.loan-detail-error i{font-size:23px;color:var(--danger)}
.loan-detail-error p{margin:0;color:var(--muted)}
@media(max-width:600px){.loan-detail-content{padding:16px}.loan-quick-view-meta{grid-template-columns:1fr}.loan-quick-view-footer{flex-direction:column-reverse}.loan-quick-view-footer .btn{width:100%}}

@media(max-width:1100px) {
    .loan-filter-form { grid-template-columns: repeat(4, minmax(0, 1fr)); }
    .loan-filter-form .search-field { grid-column: span 2; }
}

@media(max-width:760px) {
    .loan-filter-form { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .loan-filter-form .search-field { grid-column: 1 / -1; }
    .loan-status-summary{grid-template-columns:1fr}
}

@media(max-width:360px) {
    .loan-filter-form { grid-template-columns: minmax(0, 1fr); }
    .loan-filter-form .search-field { grid-column: auto; }
}
</style>
<?php $__env->stopPush(); ?>
<?php $__env->startPush('scripts'); ?>
<script>
(()=>{
    const dialog=document.getElementById('loanDetailDialog');
    const content=document.getElementById('loanDetailContent');
    if(!dialog||!content)return;

    document.querySelectorAll('[data-loan-detail-url]').forEach(link=>link.addEventListener('click',async event=>{
        event.preventDefault();
        dialog.showModal();
        content.innerHTML='<div class="loan-detail-loading" role="status">Memuat detail pengajuan...</div>';
        try{
            const response=await fetch(link.dataset.loanDetailUrl,{headers:{Accept:'text/html','X-Requested-With':'XMLHttpRequest'}});
            if(!response.ok||response.redirected)throw new Error('Detail pengajuan tidak dapat dimuat.');
            content.innerHTML=await response.text();
        }catch(error){
            const errorPanel=document.createElement('div');
            errorPanel.className='loan-detail-error';
            errorPanel.innerHTML='<i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i><strong>Detail tidak dapat dimuat</strong>';
            const message=document.createElement('p');
            message.textContent=error.message;
            const fallback=document.createElement('a');
            fallback.className='btn btn-secondary';
            fallback.href=link.href;
            fallback.textContent='Buka halaman detail';
            errorPanel.append(message,fallback);
            content.replaceChildren(errorPanel);
        }
    }));

    dialog.addEventListener('click',event=>{
        if(event.target===dialog||event.target.closest('[data-close-loan-detail]'))dialog.close();
    });
})();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\inventarisENT\resources\views/loan-requests/index.blade.php ENDPATH**/ ?>