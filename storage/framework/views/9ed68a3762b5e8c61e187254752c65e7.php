<?php $__env->startSection('title','Checkout Peminjaman'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-heading"><div><div class="eyebrow">LOAN CHECKOUT</div><h1>Formulir pengajuan peminjaman</h1><p class="muted">Lengkapi jadwal peminjaman untuk seluruh barang dalam satu pengajuan.</p></div></div>
<?php if($items->isEmpty()): ?><section class="panel"><div class="empty-state"><i class="fa-solid fa-cart-shopping"></i><strong>Keranjang kosong</strong><a class="btn btn-primary" href="<?php echo e(route('inventory-items.index')); ?>">Pilih inventaris</a></div></section><?php else: ?>
<?php ($cart=session('loan_cart',[])); ?>
<section class="panel"><div class="panel-heading"><div><h2>Ringkasan barang</h2><p><?php echo e($items->count()); ?> jenis barang · <?php echo e(collect($cart)->sum()); ?> unit diminta</p></div><span class="icon-tile"><i class="fa-solid fa-boxes-stacked"></i></span></div><div class="checkout-items"><?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php ($available=$item->units->where('status','AVAILABLE')->where('kondisi','!=','DAMAGED')->count()); ?><div><span><strong><?php echo e($item->nama); ?></strong><small><?php echo e($item->kode_item); ?> · <?php echo e($available); ?> unit tersedia saat ini</small></span><b><?php echo e($cart[$item->id] ?? 0); ?> unit</b></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div><p class="hint">Keranjang belum menjadi reservasi. Ketersediaan diperiksa kembali saat pengajuan dan persetujuan ADMIN/Korlab.</p></section>
<form class="panel" method="POST" action="<?php echo e(route('loan-requests.store')); ?>" data-loan-checkout><?php echo csrf_field(); ?>
<h2>Informasi pengajuan</h2><p class="muted" style="font-size:11px">Identitas peminjam dan divisi diambil dari akun yang sedang digunakan.</p>
<div class="form-grid" style="margin-top:16px">
    <div class="field field-readonly"><label>Nama peminjam <span class="readonly-hint"><i class="fa-solid fa-lock"></i> Otomatis dari akun</span></label><input class="input-readonly" value="<?php echo e(auth()->user()->member?->nama ?? auth()->user()->username); ?>" disabled aria-disabled="true" tabindex="-1"></div>
    <div class="field field-readonly"><label>NRP <span class="readonly-hint"><i class="fa-solid fa-lock"></i> Otomatis dari akun</span></label><input class="input-readonly" value="<?php echo e(auth()->user()->member?->nrp ?? 'Akun pengelola'); ?>" disabled aria-disabled="true" tabindex="-1"></div>
    <div class="field field-readonly"><label>Divisi <span class="readonly-hint"><i class="fa-solid fa-lock"></i> Otomatis dari akun</span></label><input class="input-readonly" value="<?php echo e(auth()->user()->member?->division?->nama ?? '—'); ?>" disabled aria-disabled="true" tabindex="-1"></div>
    <div class="field">
        <label for="loanCategory">Kategori peminjaman</label>
        <select id="loanCategory" name="kategori" data-loan-category required>
            <option value="SCHEDULED" <?php if(old('kategori','SCHEDULED')==='SCHEDULED'): echo 'selected'; endif; ?>>Terjadwal</option>
            <option value="URGENT" <?php if(old('kategori')==='URGENT'): echo 'selected'; endif; ?>>Mendadak</option>
        </select>
        <small>Terjadwal mengikuti H-2. Mendadak merupakan pengecualian sesuai SOP.</small>
    </div>
    <div class="field">
        <label for="loanStart">Waktu mulai peminjaman</label>
        <input id="loanStart" type="datetime-local" name="waktu_mulai" value="<?php echo e(old('waktu_mulai')); ?>" data-loan-start required>
        <small data-loan-start-hint>Tanggal mulai terjadwal sebelum H-2 dinonaktifkan.</small>
    </div>
    <div class="field">
        <label for="loanEnd">Waktu berakhir peminjaman</label>
        <input id="loanEnd" type="datetime-local" name="waktu_selesai" value="<?php echo e(old('waktu_selesai')); ?>" data-loan-end required>
    </div>
    <div class="field full"><label>Keterangan tambahan <span class="muted">(opsional)</span></label><textarea name="catatan" rows="3" maxlength="2000" placeholder="Jelaskan kebutuhan atau informasi tambahan..."><?php echo e(old('catatan')); ?></textarea></div>
</div>
<div class="checkout-confirm"><i class="fa-solid fa-circle-info"></i><span>Setelah dikirim, pengajuan berstatus <strong>Menunggu Persetujuan</strong>. Barang belum dapat diambil sampai ADMIN/Korlab menyetujui pengajuan.</span></div>
<div class="form-actions"><a class="btn btn-secondary" href="<?php echo e(route('loan-cart.index')); ?>">Kembali ke keranjang</a><button class="btn btn-primary" type="submit"><i class="fa-solid fa-paper-plane"></i> Kirim pengajuan</button></div>
</form>
<?php endif; ?>
<?php $__env->startPush('styles'); ?><style>.field-readonly label{display:flex;align-items:center;justify-content:space-between;gap:8px}.readonly-hint{display:inline-flex;align-items:center;gap:5px;font-size:10px;font-weight:600;color:var(--muted);background:var(--surface-2);border:1px solid var(--line);padding:3px 7px;border-radius:999px}.field input.input-readonly:disabled{background:var(--surface-2);border-color:var(--line);color:var(--muted);opacity:1;cursor:not-allowed;box-shadow:inset 3px 0 0 var(--teal)}.checkout-items{display:grid;gap:9px}.checkout-items>div{display:flex;justify-content:space-between;align-items:center;padding:10px 12px;border:1px solid var(--line);border-radius:9px}.checkout-items small{display:block;font-size:10px;color:var(--muted)}.checkout-items b{font-size:12px;white-space:nowrap}.checkout-confirm{display:flex;gap:10px;padding:13px;background:var(--blue-soft);border-radius:10px;color:var(--navy);font-size:11px;margin:18px 0}.checkout-confirm i{margin-top:2px}</style><?php $__env->stopPush(); ?>
<?php $__env->startPush('scripts'); ?>
<script>
(()=>{
    const form=document.querySelector('[data-loan-checkout]');
    if(!form)return;

    const category=form.querySelector('[data-loan-category]');
    const start=form.querySelector('[data-loan-start]');
    const end=form.querySelector('[data-loan-end]');
    const hint=form.querySelector('[data-loan-start-hint]');
    const pad=value=>String(value).padStart(2,'0');
    const toLocalDateTime=date=>`${date.getFullYear()}-${pad(date.getMonth()+1)}-${pad(date.getDate())}T${pad(date.getHours())}:${pad(date.getMinutes())}`;
    const nextMinute=()=>{
        const date=new Date();
        date.setSeconds(0,0);
        date.setMinutes(date.getMinutes()+1);
        return date;
    };
    const updateDateConstraints=()=>{
        if(category.value==='SCHEDULED'){
            const earliestStart=new Date();
            earliestStart.setDate(earliestStart.getDate()+2);
            const hasSubMinuteTime=earliestStart.getSeconds()!==0||earliestStart.getMilliseconds()!==0;
            earliestStart.setSeconds(0,0);
            if(hasSubMinuteTime)earliestStart.setMinutes(earliestStart.getMinutes()+1);
            start.min=toLocalDateTime(earliestStart);
            hint.textContent='Tanggal mulai terjadwal sebelum H-2 dinonaktifkan.';
        }else{
            start.removeAttribute('min');
            hint.textContent='Pengajuan mendadak dikecualikan dari batas H-2.';
        }

        let earliestEnd=nextMinute();
        if(start.value){
            const afterStart=new Date(start.value);
            if(!Number.isNaN(afterStart.getTime())){
                afterStart.setMinutes(afterStart.getMinutes()+1);
                if(afterStart>earliestEnd)earliestEnd=afterStart;
            }
        }
        end.min=toLocalDateTime(earliestEnd);
    };

    category.addEventListener('change',updateDateConstraints);
    start.addEventListener('input',updateDateConstraints);
    start.addEventListener('change',updateDateConstraints);
    window.addEventListener('focus',updateDateConstraints);
    updateDateConstraints();
})();
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Projects\Laravel\Inventory\resources\views/loan-requests/create.blade.php ENDPATH**/ ?>