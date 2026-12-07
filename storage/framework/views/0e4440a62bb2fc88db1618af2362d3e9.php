<?php $__env->startSection('title', 'Unit Inventaris'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-heading">
    <div>
        <div class="eyebrow">ASSET CONTROL</div>
        <h1>Unit inventaris</h1>
        <p class="muted">Daftar barang fisik, kondisi, dan status operasionalnya.</p>
    </div>
    <div class="actions">
        <details class="export-dropdown">
            <summary class="btn btn-secondary"><i class="fa-solid fa-file-export"></i> Export <i class="fa-solid fa-chevron-down"></i></summary>
            <div class="export-menu"><a href="<?php echo e(route('inventory-units.export')); ?>"><i class="fa-solid fa-file-csv"></i> CSV</a><a href="<?php echo e(route('inventory-units.export', ['format' => 'pdf'])); ?>" target="_blank"><i class="fa-solid fa-file-pdf"></i> PDF</a></div>
        </details><a class="btn btn-secondary" href="<?php echo e(route('inventory-units.import')); ?>"><i class="fa-solid fa-file-import"></i> Import CSV</a><a class="btn btn-primary" href="<?php echo e(route('inventory-units.create')); ?>"><i class="fa-solid fa-plus"></i> Tambah unit</a>
    </div>
</div>
<section class="panel">
    <div class="table-tools">
        <div>
            <h2>Seluruh unit fisik</h2>
            <p class="muted" style="font-size:11px;margin:4px 0 0"><?php echo e($units->total()); ?> unit tercatat</p>
        </div>
        <form method="GET" data-live-filter class="actions">
            <div class="search-field"><i class="fa-solid fa-magnifying-glass"></i><input name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari kode atau nama barang..."></div><select name="status" data-searchable-select data-search-placeholder="Cari status..." style="width:auto" aria-label="Filter status">
                <option value="">Semua status</option>
                <option value="AVAILABLE" <?php if (request('status') === 'AVAILABLE'): echo 'selected';
                                            endif; ?>>Tersedia</option>
                <option value="RESERVED" <?php if (request('status') === 'RESERVED'): echo 'selected';
                                            endif; ?>>Direservasi</option>
                <option value="BORROWED" <?php if (request('status') === 'BORROWED'): echo 'selected';
                                            endif; ?>>Dipinjam</option>
                <option value="MAINTENANCE" <?php if (request('status') === 'MAINTENANCE'): echo 'selected';
                                            endif; ?>>Tidak tersedia</option>
            </select><select name="kondisi" data-searchable-select data-search-placeholder="Cari kondisi..." style="width:auto" aria-label="Filter kondisi">
                <option value="">Semua kondisi</option><?php $__currentLoopData = ['GOOD', 'MINOR_DAMAGE', 'DAMAGED'];
                                                        $__env->addLoop($__currentLoopData);
                                                        foreach ($__currentLoopData as $condition): $__env->incrementLoopIndices();
                                                            $loop = $__env->getLastLoop(); ?><option value="<?php echo e($condition); ?>" <?php if (request('kondisi') === $condition): echo 'selected';
                                                                                                                                                                                                                                                                                                                    endif; ?>><?php echo e($condition); ?></option><?php endforeach;
                                                                                                                                                                                                                                                                                                                                                                                                                            $__env->popLoop();
                                                                                                                                                                                                                                                                                                                                                                                                                            $loop = $__env->getLastLoop(); ?>
            </select><button class="btn btn-primary btn-sm">Filter</button><a class="btn btn-ghost btn-sm" href="<?php echo e(route('inventory-units.index')); ?>">Reset</a>
        </form>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kode unit</th>
                    <th>Jenis barang</th>
                    <th>Kondisi</th>
                    <th>Status</th>
                    <th>Harga pembelian</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody><?php $__empty_1 = true;
                    $__currentLoopData = $units;
                    $__env->addLoop($__currentLoopData);
                    foreach ($__currentLoopData as $unit): $__env->incrementLoopIndices();
                        $loop = $__env->getLastLoop();
                        $__empty_1 = false; ?><tr>
                        <td><strong><?php echo e($unit->kode_unit); ?></strong></td>
                        <td><?php echo e($unit->inventoryItem?->nama ?? '—'); ?></td>
                        <td><?php echo e(str_replace('_', ' ', $unit->kondisi)); ?></td>
                        <td><span class="status <?php echo e($unit->status === 'AVAILABLE' ? 'status-success' : ($unit->status === 'MAINTENANCE' ? 'status-danger' : 'status-warning')); ?>"><?php echo e(['AVAILABLE' => 'Tersedia', 'RESERVED' => 'Direservasi', 'BORROWED' => 'Dipinjam', 'MAINTENANCE' => 'Tidak tersedia'][$unit->status] ?? 'Tidak tersedia'); ?></span></td>
                        <td><?php echo e($unit->harga_pembelian ? 'Rp ' . number_format($unit->harga_pembelian, 0, ',', '.') : '—'); ?></td>
                        <td><a class="btn btn-secondary btn-sm" href="<?php echo e(route('inventory-units.edit', $unit)); ?>" title="Edit unit"><i class="fa-solid fa-pen"></i></a></td>
                    </tr><?php endforeach;
                        $__env->popLoop();
                        $loop = $__env->getLastLoop();
                        if ($__empty_1): ?><tr>
                        <td colspan="6">
                            <div class="empty-state"><i class="fa-solid fa-cubes"></i><strong>Belum ada unit inventaris</strong><span>Tambahkan unit secara manual atau melalui impor CSV.</span></div>
                        </td>
                    </tr><?php endif; ?></tbody>
        </table>
    </div>
    <div class="pagination"><?php echo e($units->links()); ?></div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\inventarisENT\resources\views/inventory-units/index.blade.php ENDPATH**/ ?>