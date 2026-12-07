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
    <div class="field loan-datetime-field">
        <label>Waktu mulai peminjaman</label>
        <div class="loan-datetime-controls">
            <input id="loanStartDate" type="date" data-loan-start-date aria-label="Tanggal mulai peminjaman" required>
            <input id="loanStartTime" type="time" data-loan-start-time aria-label="Jam mulai peminjaman" required>
        </div>
        <small class="loan-date-summary" data-loan-start-summary aria-live="polite"></small>
        <small data-loan-start-hint>Tanggal mulai terjadwal sebelum H-2 dinonaktifkan.</small>
        <input type="datetime-local" name="waktu_mulai" value="<?php echo e(old('waktu_mulai')); ?>" data-loan-start hidden>
    </div>
    <div class="field loan-datetime-field">
        <label>Waktu berakhir peminjaman</label>
        <div class="loan-datetime-controls">
            <input id="loanEndDate" type="date" data-loan-end-date aria-label="Tanggal berakhir peminjaman" required>
            <input id="loanEndTime" type="time" data-loan-end-time aria-label="Jam berakhir peminjaman" required>
        </div>
        <small class="loan-date-summary" data-loan-end-summary aria-live="polite"></small>
        <input type="datetime-local" name="waktu_selesai" value="<?php echo e(old('waktu_selesai')); ?>" data-loan-end hidden>
    </div>
    <div class="field full"><label>Keterangan tambahan <span class="muted">(opsional)</span></label><textarea name="catatan" rows="3" maxlength="2000" placeholder="Jelaskan kebutuhan atau informasi tambahan..."><?php echo e(old('catatan')); ?></textarea></div>
</div>
<div class="checkout-confirm"><i class="fa-solid fa-circle-info"></i><span>Setelah dikirim, pengajuan berstatus <strong>Menunggu Persetujuan</strong>. Barang belum dapat diambil sampai ADMIN/Korlab menyetujui pengajuan.</span></div>
<div class="form-actions"><a class="btn btn-secondary" href="<?php echo e(route('loan-cart.index')); ?>">Kembali ke keranjang</a><button class="btn btn-primary" type="submit"><i class="fa-solid fa-paper-plane"></i> Kirim pengajuan</button></div>
</form>
<?php endif; ?>
<?php $__env->startPush('styles'); ?><style>.field-readonly label{display:flex;align-items:center;justify-content:space-between;gap:8px}.readonly-hint{display:inline-flex;align-items:center;gap:5px;font-size:10px;font-weight:600;color:var(--muted);background:var(--surface-2);border:1px solid var(--line);padding:3px 7px;border-radius:999px}.field input.input-readonly:disabled{background:var(--surface-2);border-color:var(--line);color:var(--muted);opacity:1;cursor:not-allowed;box-shadow:inset 3px 0 0 var(--teal)}.checkout-items{display:grid;gap:9px}.checkout-items>div{display:flex;justify-content:space-between;align-items:center;padding:10px 12px;border:1px solid var(--line);border-radius:9px}.checkout-items small{display:block;font-size:10px;color:var(--muted)}.checkout-items b{font-size:12px;white-space:nowrap}.loan-datetime-controls{display:grid;grid-template-columns:minmax(0,1.35fr) minmax(110px,.75fr);gap:8px;align-items:center}.loan-datetime-controls>.date-picker-wrap{width:100%;min-width:0;flex:1}.loan-datetime-controls input[type=time]{width:100%;min-width:0}.loan-date-summary{min-height:16px;color:var(--text)!important;font-size:11px!important;font-weight:700}.checkout-confirm{display:flex;gap:10px;padding:13px;background:var(--surface-2);border:1px solid var(--line);border-radius:10px;color:var(--text);font-size:12px;line-height:1.55;margin:18px 0}.checkout-confirm i{flex:none;margin-top:2px;color:var(--teal)}@media(max-width:480px){.loan-datetime-controls{grid-template-columns:minmax(0,1fr) minmax(100px,.7fr);gap:6px}}</style><?php $__env->stopPush(); ?>
<?php $__env->startPush('scripts'); ?>
<script>
(()=>{
    const form=document.querySelector('[data-loan-checkout]');
    if(!form)return;

    const category=form.querySelector('[data-loan-category]');
    const start=form.querySelector('[data-loan-start]');
    const end=form.querySelector('[data-loan-end]');
    const startDate=form.querySelector('[data-loan-start-date]');
    const startTime=form.querySelector('[data-loan-start-time]');
    const endDate=form.querySelector('[data-loan-end-date]');
    const endTime=form.querySelector('[data-loan-end-time]');
    const startSummary=form.querySelector('[data-loan-start-summary]');
    const endSummary=form.querySelector('[data-loan-end-summary]');
    const hint=form.querySelector('[data-loan-start-hint]');
    const pad=value=>String(value).padStart(2,'0');
    const toLocalDateTime=date=>`${date.getFullYear()}-${pad(date.getMonth()+1)}-${pad(date.getDate())}T${pad(date.getHours())}:${pad(date.getMinutes())}`;
    const dateTimeValue=(date,time)=>date&&time?`${date}T${time}`:'';
    const dateSummary=value=>{
        if(!value)return'';
        const [year,month,day]=value.split('-').map(Number);
        return new Intl.DateTimeFormat('id-ID',{weekday:'short',day:'numeric',month:'short',year:'numeric'}).format(new Date(year,month-1,day));
    };
    const syncVisibleDateTime=(native,dateInput,timeInput,summary)=>{
        const [date='',time='']=native.value.split('T');
        dateInput.value=date;
        if(date){dateInput.dispatchEvent(new Event('change',{bubbles:true}));}
        timeInput.value=time.slice(0,5);
        summary.textContent=dateSummary(date)+(date&&timeInput.value?' · '+timeInput.value+' WIB':'');
    };
    const syncNativeDateTime=(native,dateInput,timeInput,summary)=>{
        native.value=dateTimeValue(dateInput.value,timeInput.value);
        summary.textContent=dateSummary(dateInput.value)+(dateInput.value&&timeInput.value?' · '+timeInput.value+' WIB':'');
    };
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
            startDate.min=start.min.slice(0,10);
            startTime.min=startDate.value===startDate.min?start.min.slice(11):'';
            hint.textContent='Tanggal mulai terjadwal sebelum H-2 dinonaktifkan.';
        }else{
            start.removeAttribute('min');
            startDate.removeAttribute('min');
            startTime.removeAttribute('min');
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
        endDate.min=end.min.slice(0,10);
        endTime.min=endDate.value===endDate.min?end.min.slice(11):'';
    };

    category.addEventListener('change',updateDateConstraints);
    syncVisibleDateTime(start,startDate,startTime,startSummary);
    syncVisibleDateTime(end,endDate,endTime,endSummary);
    [startDate,startTime].forEach(input=>input.addEventListener('input',()=>{
        syncNativeDateTime(start,startDate,startTime,startSummary);
        updateDateConstraints();
    }));
    [startDate,startTime].forEach(input=>input.addEventListener('change',()=>{
        syncNativeDateTime(start,startDate,startTime,startSummary);
        updateDateConstraints();
    }));
    [endDate,endTime].forEach(input=>input.addEventListener('input',()=>{
        syncNativeDateTime(end,endDate,endTime,endSummary);
        updateDateConstraints();
    }));
    [endDate,endTime].forEach(input=>input.addEventListener('change',()=>{
        syncNativeDateTime(end,endDate,endTime,endSummary);
        updateDateConstraints();
    }));
    window.addEventListener('focus',updateDateConstraints);
    updateDateConstraints();
})();
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\inventarisENT\resources\views/loan-requests/create.blade.php ENDPATH**/ ?>