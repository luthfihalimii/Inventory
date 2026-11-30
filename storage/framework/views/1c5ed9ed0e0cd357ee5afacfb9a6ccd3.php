<?php $__env->startSection('title', 'Daftar Inventaris'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-heading">
    <div><div class="eyebrow">ASSET DIRECTORY</div><h1>Daftar inventaris</h1><p class="muted">Jelajahi jenis barang dan pantau ketersediaan unit fisik ENT.</p></div>
    <?php if($canManage): ?><div class="actions"><a class="btn btn-secondary" href="<?php echo e(route('reports.index')); ?>"><i class="fa-solid fa-file-export"></i> Laporan</a><a class="btn btn-secondary" href="<?php echo e(route('inventory-items.import')); ?>"><i class="fa-solid fa-file-import"></i> Import CSV</a><a class="btn btn-primary" href="<?php echo e(route('inventory-items.create')); ?>"><i class="fa-solid fa-plus"></i> Tambah inventaris</a></div><?php endif; ?>
</div>
<section class="panel">
    <div class="table-tools"><div><h2>Inventaris terdaftar</h2><p class="muted" style="font-size:11px;margin:4px 0 0"><?php echo e($items->total()); ?> jenis inventaris ditemukan</p></div>
        <form method="GET" data-live-filter class="actions inventory-filters"><div class="search-field"><i class="fa-solid fa-magnifying-glass"></i><input name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari kode atau nama..."></div>
            <select name="kategori" data-searchable-select data-search-placeholder="Cari kategori..." aria-label="Filter kategori" style="width:auto;min-width:145px"><option value="">Semua kategori</option><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($category->id); ?>" <?php if(request('kategori')==$category->id): echo 'selected'; endif; ?>><?php echo e($category->nama); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
            <?php if($isManager): ?><select name="status" data-searchable-select data-search-placeholder="Cari status..." aria-label="Filter status" style="width:auto"><option value="">Semua status</option><option value="ACTIVE" <?php if(request('status')==='ACTIVE'): echo 'selected'; endif; ?>>Aktif</option><option value="INACTIVE" <?php if(request('status')==='INACTIVE'): echo 'selected'; endif; ?>>Nonaktif</option></select><?php endif; ?>
            <button class="btn btn-primary btn-sm" type="submit"><i class="fa-solid fa-filter"></i> Filter</button><a class="btn btn-ghost btn-sm" href="<?php echo e(route('inventory-items.index')); ?>">Reset</a>
        </form>
    </div>
    <?php if($canManage): ?>
    <form method="POST" action="<?php echo e(route('inventory-items.bulk-deactivate')); ?>" data-confirm="Nonaktifkan semua jenis inventaris yang dipilih? Unit yang sedang direservasi atau dipinjam akan membatalkan seluruh proses."><?php echo csrf_field(); ?>
    <div class="table-tools"><span class="muted" style="font-size:11px"><strong id="bulkCount">0</strong> dipilih</span><button class="btn btn-danger btn-sm" type="submit" id="bulkDeactivateButton" disabled><i class="fa-solid fa-box-archive"></i> Nonaktifkan terpilih</button></div>
    <?php endif; ?>
    <div class="inventory-grid">
    <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php
            $available=(int)$item->available_units;
        ?>
        <article class="inventory-card">
            <div class="inventory-photo <?php echo e($item->foto_path ? '' : 'is-empty'); ?>">
                <?php if($item->foto_path): ?>
                    <img src="<?php echo e(asset('storage/'.$item->foto_path)); ?>?v=<?php echo e(sha1($item->foto_path)); ?>" alt="Foto <?php echo e($item->nama); ?>" loading="lazy">
                <?php else: ?>
                    <div class="inventory-photo-placeholder" aria-label="Foto belum tersedia">
                        <span class="inventory-placeholder-icon"><i class="fa-solid fa-box-open" aria-hidden="true"></i></span>
                        <span>Foto belum tersedia</span>
                    </div>
                <?php endif; ?>
            </div>
            <div class="inventory-card-content">
                <div class="inventory-card-top">
                    <span class="inventory-category"><?php echo e($item->category?->nama ?? 'Tanpa kategori'); ?></span>
                    <?php if($item->status==='ACTIVE'): ?><span class="status status-success">Aktif</span><?php else: ?><span class="status status-danger">Nonaktif</span><?php endif; ?>
                </div>
                <div class="inventory-card-title">
                    <div><span class="inventory-code"><?php echo e($item->kode_item); ?></span><h3><?php echo e($item->nama); ?></h3></div>
                    <?php if($canManage): ?><label class="bulk-check"><input class="bulk-row" type="checkbox" name="ids[]" value="<?php echo e($item->id); ?>" data-count-selection="#bulkCount" data-selector=".bulk-row" aria-label="Pilih <?php echo e($item->nama); ?>" <?php if($item->status!=='ACTIVE'): echo 'disabled'; endif; ?>></label><?php endif; ?>
                </div>
                <div class="inventory-availability <?php echo e($available > 0 && $item->status === 'ACTIVE' ? 'is-available' : 'is-unavailable'); ?>">
                    <i class="fa-solid <?php echo e($available > 0 && $item->status === 'ACTIVE' ? 'fa-circle-check' : 'fa-circle-minus'); ?>" aria-hidden="true"></i>
                    <strong><?php echo e($available); ?></strong><span>unit tersedia</span>
                </div>
                <?php if($item->deskripsi): ?><p class="inventory-description"><?php echo e(\Illuminate\Support\Str::limit($item->deskripsi,90)); ?></p><?php else: ?><p class="inventory-description muted">Belum ada deskripsi.</p><?php endif; ?>
                <div class="inventory-card-footer">
                    <div class="inventory-card-actions">
                        <a class="btn btn-secondary btn-sm" href="<?php echo e(route('inventory-items.show',$item)); ?>" data-item-detail-url="<?php echo e(route('inventory-items.quick-view',$item)); ?>">Detail</a>
                        <?php if(auth()->user()->roles()->where('nama','USER')->exists()): ?>
                            <form method="POST" action="<?php echo e(route('loan-cart.add',$item)); ?>" class="quick-add-form" data-quick-add><?php echo csrf_field(); ?><input type="hidden" name="jumlah" value="1"><button class="btn <?php echo e($available > 0 && $item->status === 'ACTIVE' ? 'btn-primary' : 'btn-secondary'); ?> btn-sm" type="submit" <?php if($available<1 || $item->status!=='ACTIVE'): echo 'disabled'; endif; ?>><i class="fa-solid <?php echo e($available > 0 && $item->status === 'ACTIVE' ? 'fa-cart-plus' : 'fa-ban'); ?>" aria-hidden="true"></i> <?php echo e($item->status !== 'ACTIVE' ? 'Nonaktif' : ($available < 1 ? 'Tidak tersedia' : 'Tambah')); ?></button></form>
                        <?php elseif($canManage): ?><a class="btn btn-ghost btn-sm" href="<?php echo e(route('inventory-items.edit',$item)); ?>" title="Edit inventaris" aria-label="Edit <?php echo e($item->nama); ?>"><i class="fa-solid fa-pen"></i></a><?php endif; ?>
                    </div>
                </div>
            </div>
        </article>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><div class="empty-state inventory-empty-state"><i class="fa-solid fa-box-open"></i><strong>Inventaris tidak ditemukan</strong><span>Coba ubah kata kunci atau reset filter.</span></div><?php endif; ?>
    </div>
    <?php if($canManage): ?></form><?php endif; ?>
    <div class="pagination"><?php echo e($items->onEachSide(1)->links()); ?></div>
</section>
<dialog class="inventory-detail-dialog" id="inventoryDetailDialog" aria-label="Detail inventaris">
    <div class="inventory-detail-content" id="inventoryDetailContent" aria-live="polite"></div>
</dialog>
<div class="toast-stack" id="inventoryToast" aria-live="polite"></div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('styles'); ?>
<style>
.inventory-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px}.inventory-card{background:var(--surface);border:1px solid var(--line);border-radius:14px;padding:17px;display:flex;flex-direction:column;min-width:0;box-shadow:var(--shadow);transition:transform .18s,border-color .18s}.inventory-card:hover{transform:translateY(-2px);border-color:var(--teal)}.inventory-photo{height:170px;margin:-17px -17px 15px;overflow:hidden;border-radius:14px 14px 0 0;background:var(--surface-2)}.inventory-photo img{width:100%;height:100%;object-fit:cover}.inventory-photo-placeholder{height:100%;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;color:var(--muted);font-size:11px}.inventory-photo-placeholder i{font-size:30px;color:var(--teal)}.inventory-card-top,.inventory-card-title,.inventory-card-footer{display:flex;align-items:center;justify-content:space-between;gap:10px}.inventory-category,.inventory-code{font-size:10px;color:var(--muted);font-weight:700}.inventory-card-title{align-items:flex-start;margin:12px 0}.inventory-card-title h3{font-size:16px;line-height:1.35;margin:4px 0 0}.bulk-check{padding:3px}.inventory-counts{display:grid;grid-template-columns:repeat(3,1fr);background:var(--surface-2);border:1px solid var(--line);border-radius:10px;padding:12px 6px}.inventory-counts>div{text-align:center;display:grid;gap:2px;border-right:1px solid var(--line)}.inventory-counts>div:last-child{border:0}.inventory-counts strong{font-size:22px;line-height:1.2}.inventory-counts span{font-size:10px;color:var(--muted)}.inventory-counts .available strong{color:#16A34A}.inventory-counts .borrowed strong{color:#D97706}.inventory-description{font-size:11px;line-height:1.6;min-height:36px;margin:12px 0;color:var(--muted)}.inventory-card-footer{margin-top:auto;padding-top:12px;border-top:1px solid var(--line);align-items:flex-end}.inventory-card-footer>span{font-size:10px}.quick-add-form{margin:0}.inventory-filters{justify-content:flex-end}.inventory-detail-dialog{width:min(760px,calc(100vw - 28px));max-height:calc(100dvh - 28px);padding:0;border:1px solid var(--line);border-radius:18px;background:var(--surface);color:var(--text);box-shadow:0 24px 80px rgba(0,0,0,.3)}.inventory-detail-dialog::backdrop{background:rgba(5,15,28,.62);backdrop-filter:blur(3px)}.inventory-detail-content{padding:22px}.inventory-detail-loading{min-height:180px;display:grid;place-items:center;color:var(--muted)}.quick-view-heading{display:flex;align-items:flex-start;justify-content:space-between;gap:14px;margin-bottom:18px}.quick-view-heading h2{margin:5px 0 0;font-size:23px}.quick-view-body{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.2fr);gap:20px}.quick-view-photo{width:100%;height:300px;object-fit:cover;border-radius:13px;background:var(--surface-2)}.quick-view-photo-placeholder{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:9px;color:var(--muted)}.quick-view-photo-placeholder i{font-size:38px;color:var(--teal)}.quick-view-description{font-size:13px;line-height:1.65;color:var(--muted);margin:14px 0}.quick-view-meta{margin:0 0 18px}.quick-view-meta div{display:flex;justify-content:space-between;gap:12px;padding:9px 0;border-bottom:1px solid var(--line)}.quick-view-meta dt{font-size:12px;color:var(--muted)}.quick-view-meta dd{margin:0;font-size:12px;font-weight:700;text-align:right}.inventory-photo-current{display:flex;align-items:center;gap:14px;margin-top:12px}.inventory-photo-current img{width:110px;height:80px;object-fit:cover;border-radius:8px}.inventory-photo-current label{display:flex;align-items:center;gap:8px;font-size:12px}@media(max-width:1100px){.inventory-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:650px){.inventory-grid{grid-template-columns:1fr}.inventory-card-footer{align-items:flex-start;flex-direction:column}.inventory-filters{width:100%}.inventory-filters .search-field{min-width:100%}.inventory-photo{height:210px}.inventory-detail-content{padding:16px}.quick-view-body{grid-template-columns:1fr}.quick-view-photo{height:210px}.quick-view-heading h2{font-size:20px}}
</style>
<?php $__env->stopPush(); ?>
<?php $__env->startPush('head'); ?>
<style>
.inventory-grid{grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:18px}
.inventory-grid>.inventory-empty-state{grid-column:1/-1;min-height:180px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px}
.inventory-grid>.inventory-empty-state i{margin-bottom:0}
.inventory-grid>.inventory-empty-state span{max-width:48ch}
.inventory-card{height:100%;padding:0;overflow:hidden;border:1px solid var(--line);border-radius:16px;box-shadow:0 8px 22px rgba(24,53,77,.07);transition:transform .18s,border-color .18s,box-shadow .18s}
.inventory-card:hover{transform:translateY(-3px);border-color:color-mix(in srgb,var(--teal),var(--line) 45%);box-shadow:0 16px 32px rgba(24,53,77,.13)}
.inventory-card:focus-within{border-color:var(--teal);box-shadow:0 0 0 3px color-mix(in srgb,var(--teal),transparent 80%)}
.inventory-photo{position:relative;height:156px;margin:0;overflow:hidden;border-radius:0;background:var(--surface-2)}
.inventory-photo img{display:block;width:100%;height:100%;object-fit:cover;transition:transform .35s ease}
.inventory-card:hover .inventory-photo img{transform:scale(1.035)}
.inventory-photo.is-empty{height:108px;background:linear-gradient(145deg,var(--surface-2),var(--teal-soft))}
.inventory-photo-placeholder{height:100%;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;color:var(--muted);font-size:11px;font-weight:650}
.inventory-placeholder-icon{width:42px;height:42px;display:grid;place-items:center;border:1px solid color-mix(in srgb,var(--teal),transparent 76%);border-radius:13px;background:var(--surface);color:var(--teal);font-size:18px;box-shadow:0 4px 12px rgba(24,53,77,.06)}
.inventory-card-content{flex:1;min-height:250px;display:flex;flex-direction:column;padding:15px}
.inventory-card-top{min-height:24px}
.inventory-category{font-size:10px;font-weight:750;color:var(--muted);letter-spacing:.02em}
.inventory-card-title{align-items:flex-start;margin:8px 0 13px}
.inventory-card-title>div{min-width:0}
.inventory-code{font-size:10px;font-weight:750;letter-spacing:.08em;color:var(--muted)}
.inventory-card-title h3{margin:4px 0 0;font-size:17px;line-height:1.28;letter-spacing:-.02em;color:var(--text)}
.bulk-check{padding:3px}
.inventory-availability{display:flex;align-items:center;gap:9px;min-height:48px;padding:9px 11px;border:1px solid color-mix(in srgb,var(--success),transparent 80%);border-radius:11px;background:var(--success-soft)}
.inventory-availability i{font-size:15px}
.inventory-availability strong{font-size:20px;line-height:1;color:var(--success)}
.inventory-availability span{font-size:11px;font-weight:650;color:var(--muted)}
.inventory-availability.is-available i{color:var(--success)}
.inventory-availability.is-unavailable{border-color:var(--line);background:var(--surface-2)}
.inventory-availability.is-unavailable i,.inventory-availability.is-unavailable strong{color:var(--muted)}
.inventory-description{display:-webkit-box;min-height:34px;overflow:hidden;-webkit-box-orient:vertical;-webkit-line-clamp:2;margin:10px 0 12px;color:var(--muted);font-size:11px;line-height:1.5}
.inventory-card-footer{display:grid;gap:12px;align-items:stretch;margin-top:auto;padding-top:12px;border-top:1px solid var(--line)}
.inventory-card-actions{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}
.inventory-card-actions>*{width:100%;min-width:0}
.inventory-card-actions .btn{min-height:39px}
.quick-add-form{width:100%;margin:0}
.quick-add-form .btn{width:100%}
@media(max-width:650px){.inventory-grid{grid-template-columns:1fr;gap:14px}.inventory-photo{height:142px}.inventory-photo.is-empty{height:100px}.inventory-card-content{min-height:242px}}
</style>
<?php $__env->stopPush(); ?>
<?php $__env->startPush('scripts'); ?>
<script>
const detailDialog=document.getElementById('inventoryDetailDialog');
const detailContent=document.getElementById('inventoryDetailContent');
document.querySelectorAll('[data-item-detail-url]').forEach(link=>link.addEventListener('click',async event=>{
    event.preventDefault();
    detailDialog.showModal();
    detailContent.innerHTML='<div class="inventory-detail-loading" role="status">Memuat detail inventaris...</div>';
    try{
        const response=await fetch(link.dataset.itemDetailUrl,{headers:{'Accept':'text/html','X-Requested-With':'XMLHttpRequest'}});
        if(!response.ok)throw new Error('Detail inventaris tidak dapat dimuat.');
        detailContent.innerHTML=await response.text();
    }catch(error){
        detailContent.innerHTML='<div class="empty-state"><i class="fa-solid fa-triangle-exclamation"></i><strong>Detail tidak dapat dimuat</strong><span></span><a class="btn btn-secondary btn-sm" href="'+link.href+'">Buka halaman detail</a></div>';
        detailContent.querySelector('.empty-state span').textContent=error.message;
    }
}));
detailDialog?.addEventListener('click',event=>{if(event.target===detailDialog)detailDialog.close()});
detailDialog?.addEventListener('click',event=>{if(event.target.closest('[data-close-detail]'))detailDialog.close()});
document.querySelectorAll('[data-quick-add]').forEach(form=>form.addEventListener('submit',async event=>{event.preventDefault();const button=form.querySelector('button');const original=button.innerHTML;button.disabled=true;button.innerHTML='<i class="fa-solid fa-spinner fa-spin"></i>';
try{const response=await fetch(form.action,{method:'POST',body:new FormData(form),headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content}});const result=await response.json();if(!response.ok)throw new Error(result.message||'Barang tidak dapat ditambahkan.');window.updateFloatingCart?.(result.cart_count);const toast=document.createElement('div');toast.className='alert';toast.textContent=`${result.message} Total keranjang: ${result.cart_count} unit.`;document.getElementById('inventoryToast').appendChild(toast);setTimeout(()=>toast.remove(),4000);}catch(error){const toast=document.createElement('div');toast.className='alert error';toast.textContent=error.message;document.getElementById('inventoryToast').appendChild(toast);setTimeout(()=>toast.remove(),5000);}finally{button.disabled=false;button.innerHTML=original;}}));
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Projects\Laravel\Inventory\resources\views/inventory-items/index.blade.php ENDPATH**/ ?>