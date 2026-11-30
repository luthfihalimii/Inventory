<?php $__env->startSection('title', 'Pelaporan Masalah Barang'); ?>
<?php $__env->startSection('content'); ?>
<?php
    $statusLabels = [
        'OPEN' => 'Perlu ditinjau',
        'IN_PROGRESS' => 'Sedang ditangani',
        'RESOLVED' => 'Selesai',
        'REJECTED' => 'Ditolak',
    ];
    $statusClasses = [
        'OPEN' => 'status-warning',
        'IN_PROGRESS' => 'status-info',
        'RESOLVED' => 'status-success',
        'REJECTED' => 'status-danger',
    ];
?>
<div class="page-heading">
    <div>
        <div class="eyebrow">INVENTARIS · PELAPORAN</div>
        <h1>Pelaporan masalah barang</h1>
        <p class="muted"><?php echo e($canManage ? 'Tinjau kondisi barang dan catat tindak lanjut penanganan.' : 'Pantau laporan masalah barang yang kamu kirim.'); ?></p>
    </div>
    <?php if($canSubmit): ?>
        <a class="btn btn-primary" href="<?php echo e(route('item-issues.create')); ?>"><i class="fa-solid fa-plus" aria-hidden="true"></i> Buat laporan</a>
    <?php endif; ?>
</div>

<nav class="issue-summary" aria-label="Ringkasan laporan berdasarkan status">
    <?php $__currentLoopData = $statusLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a class="issue-stat <?php echo e(request('status') === $status ? 'is-active' : ''); ?>" href="<?php echo e(route('item-issues.index', array_merge(request()->except('page'), ['status' => request('status') === $status ? null : $status]))); ?>">
            <span class="issue-stat-icon <?php echo e($statusClasses[$status]); ?>"><i class="fa-solid <?php echo e($status === 'OPEN' ? 'fa-triangle-exclamation' : ($status === 'IN_PROGRESS' ? 'fa-screwdriver-wrench' : ($status === 'RESOLVED' ? 'fa-circle-check' : 'fa-circle-xmark'))); ?>" aria-hidden="true"></i></span>
            <span><strong><?php echo e($statusCounts->get($status, 0)); ?></strong><small><?php echo e($label); ?></small></span>
        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</nav>

<section class="panel issue-panel">
    <div class="table-tools issue-tools">
        <div>
            <h2>Daftar laporan</h2>
            <p class="muted"><?php echo e($reports->total()); ?> laporan ditemukan</p>
        </div>
        <form method="GET" action="<?php echo e(route('item-issues.index')); ?>" class="actions issue-filter" data-live-filter>
            <div class="search-field">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                <input name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari laporan, barang, atau unit..." autocomplete="off">
            </div>
            <select name="status" aria-label="Filter status">
                <option value="">Semua status</option>
                <?php $__currentLoopData = $statusLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($status); ?>" <?php if(request('status') === $status): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <button class="btn btn-primary btn-sm" type="submit"><i class="fa-solid fa-filter" aria-hidden="true"></i> Filter</button>
            <a class="btn btn-ghost btn-sm" href="<?php echo e(route('item-issues.index')); ?>">Reset</a>
        </form>
    </div>
    <div class="table-wrap">
        <table class="issue-table">
            <thead>
                <tr><th>Laporan</th><th>Barang / unit</th><th>Pelapor</th><th>Status</th><th>Tindak lanjut</th></tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="issue-description">
                            <strong><?php echo e($report->judul); ?></strong>
                            <p><?php echo e(\Illuminate\Support\Str::limit($report->deskripsi, 160)); ?></p>
                            <?php if(\Illuminate\Support\Str::length($report->deskripsi) > 160): ?>
                                <details class="issue-description-more">
                                    <summary>Lihat deskripsi lengkap</summary>
                                    <p><?php echo e($report->deskripsi); ?></p>
                                </details>
                            <?php endif; ?>
                        </td>
                        <td>
                            <strong><?php echo e($report->item?->nama ?? 'Barang tidak ditemukan'); ?></strong>
                            <span class="muted"><?php echo e($report->unit?->kode_unit ?? 'Semua unit'); ?></span>
                        </td>
                        <td>
                            <strong><?php echo e($report->user?->member?->nama ?? $report->user?->username ?? '—'); ?></strong>
                            <time datetime="<?php echo e($report->created_at?->toIso8601String()); ?>"><?php echo e($report->created_at?->locale('id')->translatedFormat('D, j M Y \j\a\m H.i')); ?> WIB</time>
                        </td>
                        <td><span class="status <?php echo e($statusClasses[$report->status] ?? 'status-info'); ?>"><?php echo e($statusLabels[$report->status] ?? str_replace('_', ' ', $report->status)); ?></span></td>
                        <td class="issue-follow-up-cell">
                            <?php if($canManage): ?>
                                <details class="issue-follow-up">
                                    <summary class="btn btn-secondary btn-sm"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i> Tindak lanjut</summary>
                                    <form method="POST" action="<?php echo e(route('item-issues.update', $report)); ?>">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PATCH'); ?>
                                        <label>Status laporan
                                            <select name="status" required>
                                                <?php $__currentLoopData = $statusLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($status); ?>" <?php if($report->status === $status): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                        </label>
                                        <label>Catatan penanganan
                                            <textarea name="catatan_tindak_lanjut" rows="3" maxlength="3000" placeholder="Jelaskan tindakan atau hasil pemeriksaan..."><?php echo e($report->catatan_tindak_lanjut); ?></textarea>
                                        </label>
                                        <button class="btn btn-primary btn-sm" type="submit">Simpan tindak lanjut</button>
                                    </form>
                                </details>
                            <?php else: ?>
                                <p class="issue-handler-note"><?php echo e($report->catatan_tindak_lanjut ?: 'Belum ada tindak lanjut.'); ?></p>
                                <?php if($report->handler): ?>
                                    <span class="muted">Ditangani <?php echo e($report->handler->member?->nama ?? $report->handler->username); ?></span>
                                <?php endif; ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5"><div class="empty-state"><i class="fa-solid fa-screwdriver-wrench" aria-hidden="true"></i><strong>Belum ada laporan masalah</strong><span><?php echo e(request()->filled('q') || request()->filled('status') ? 'Coba ubah pencarian atau filter.' : 'Laporan kondisi inventaris akan muncul di sini.'); ?></span></div></td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($reports->hasPages()): ?>
        <div class="pagination"><?php echo e($reports->onEachSide(1)->links()); ?></div>
    <?php endif; ?>
</section>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('styles'); ?>
<style>
.issue-summary{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;margin:18px 0}
.issue-stat{display:flex;align-items:center;gap:11px;min-width:0;padding:13px;border:1px solid var(--line);border-radius:12px;background:var(--surface);color:var(--text);box-shadow:var(--shadow);transition:border-color .15s,transform .15s}
.issue-stat:hover{transform:translateY(-1px);border-color:var(--navy)}
.issue-stat.is-active{border-color:var(--navy);box-shadow:0 0 0 2px color-mix(in srgb,var(--navy),transparent 82%)}
.issue-stat-icon{width:34px;height:34px;display:grid;place-items:center;flex:none;border-radius:10px}
.issue-stat-icon.status-warning{background:var(--warning-soft);color:var(--warning)}
.issue-stat-icon.status-info{background:var(--blue-soft);color:var(--navy)}
.issue-stat-icon.status-success{background:var(--success-soft);color:var(--success)}
.issue-stat-icon.status-danger{background:var(--danger-soft);color:var(--danger)}
.issue-stat>span:last-child{display:grid;gap:2px;min-width:0}
.issue-stat strong{font-size:19px;line-height:1.1}
.issue-stat small{font-size:10px;color:var(--muted)}
.issue-tools{align-items:flex-start}
.issue-tools h2{margin:0}
.issue-tools p{margin:4px 0 0;font-size:12px}
.issue-filter{display:flex;flex-wrap:wrap;gap:8px;align-items:center}
.issue-filter .search-field{min-width:220px}
.issue-filter select{width:auto;min-width:155px}
.issue-table{min-width:820px}
.issue-table td{vertical-align:top}
.issue-table td>strong,.issue-table td>span,.issue-table td>time{display:block}
.issue-table td>strong{font-size:12px}
.issue-table td>span,.issue-table td>time{margin-top:4px;font-size:10px}
.issue-description{max-width:330px}
.issue-description p,.issue-handler-note{margin:5px 0 0;color:var(--muted);font-size:11px;line-height:1.5;white-space:pre-line}
.issue-description-more{margin-top:5px;font-size:10px}
.issue-description-more summary{cursor:pointer;color:var(--navy);font-weight:700}
.issue-description-more p{white-space:pre-line}
.issue-follow-up{position:relative}
.issue-follow-up summary{list-style:none;cursor:pointer}
.issue-follow-up summary::-webkit-details-marker{display:none}
.issue-follow-up form{position:static;display:grid;gap:9px;width:min(320px,80vw);margin-top:7px;padding:13px;border:1px solid var(--line);border-radius:12px;background:var(--surface);box-shadow:var(--shadow)}
.issue-follow-up label{display:grid;gap:5px;font-size:11px;font-weight:700}
.issue-follow-up select,.issue-follow-up textarea{width:100%;font:inherit;font-size:12px}
.issue-follow-up textarea{resize:vertical}
@media(max-width:760px){.issue-summary{grid-template-columns:repeat(2,minmax(0,1fr))}.issue-tools{display:grid;gap:12px}.issue-filter{display:grid;grid-template-columns:1fr 1fr}.issue-filter .search-field{grid-column:1/-1;min-width:0}.issue-filter select{width:100%}}
@media(max-width:460px){.issue-stat{padding:10px}.issue-filter{grid-template-columns:1fr}.issue-filter .search-field{grid-column:auto}.issue-filter>*{width:100%}}
</style>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Projects\Laravel\Inventory\resources\views/item-issues/index.blade.php ENDPATH**/ ?>