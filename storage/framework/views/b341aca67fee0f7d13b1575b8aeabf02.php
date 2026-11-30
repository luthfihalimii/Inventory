<article class="inventory-quick-view">
    <header class="quick-view-heading">
        <div>
            <span class="eyebrow"><?php echo e($item->category?->nama ?? 'Tanpa kategori'); ?> · <?php echo e($item->kode_item); ?></span>
            <h2 id="inventoryQuickViewTitle"><?php echo e($item->nama); ?></h2>
        </div>
        <button class="icon-button" type="button" data-close-detail aria-label="Tutup detail">
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>
    </header>
    <div class="quick-view-body">
        <?php if($item->foto_path): ?>
            <img class="quick-view-photo" src="<?php echo e(asset('storage/'.$item->foto_path)); ?>?v=<?php echo e(sha1($item->foto_path)); ?>" alt="Foto <?php echo e($item->nama); ?>">
        <?php else: ?>
            <div class="quick-view-photo quick-view-photo-placeholder">
                <i class="fa-solid fa-box-open" aria-hidden="true"></i>
                <span>Foto belum tersedia</span>
            </div>
        <?php endif; ?>
        <div class="quick-view-info">
            <div class="inventory-counts">
                <div><strong><?php echo e($item->total_units); ?></strong><span>Total unit</span></div>
                <div class="available"><strong><?php echo e($item->available_units); ?></strong><span>Tersedia</span></div>
                <div class="borrowed"><strong><?php echo e($item->borrowed_units); ?></strong><span>Dipinjam</span></div>
            </div>
            <p class="quick-view-description"><?php echo e($item->deskripsi ?: 'Belum ada deskripsi tambahan untuk jenis inventaris ini.'); ?></p>
            <dl class="quick-view-meta">
                <div><dt>Kode barang</dt><dd><?php echo e($item->kode_item); ?></dd></div>
                <div><dt>Kategori</dt><dd><?php echo e($item->category?->nama ?? '—'); ?></dd></div>
                <div><dt>Status</dt><dd><?php echo e($item->status === 'ACTIVE' ? 'Aktif' : 'Nonaktif'); ?></dd></div>
            </dl>
            <div class="actions">
                <a class="btn btn-primary" href="<?php echo e(route('inventory-items.show', $item)); ?>">Jadwal & detail unit</a>
                <button class="btn btn-secondary" type="button" data-close-detail>Tutup</button>
            </div>
        </div>
    </div>
</article>
<?php /**PATH D:\Projects\Laravel\Inventory\resources\views/inventory-items/_quick-view.blade.php ENDPATH**/ ?>