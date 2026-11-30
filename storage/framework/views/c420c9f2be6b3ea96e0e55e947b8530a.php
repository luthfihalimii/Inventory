<?php $__env->startSection('title', 'Pusat Laporan'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-heading">
    <div>
        <div class="eyebrow">MONITORING &amp; LAPORAN</div>
        <h1>Pusat laporan</h1>
        <p class="muted">Pilih satu jenis data dan format keluaran dalam satu tempat.</p>
    </div>
</div>
<section class="panel report-hub">
    <div class="report-hub-intro">
        <span class="icon-tile"><i class="fa-solid fa-file-export" aria-hidden="true"></i></span>
        <div>
            <h2>Siapkan laporan</h2>
            <p class="muted">CSV untuk pengolahan data, atau versi siap cetak untuk disimpan sebagai PDF.</p>
        </div>
    </div>
    <form method="GET" action="<?php echo e(route('reports.export')); ?>" id="reportExportForm" class="report-form">
        <div class="field">
            <label for="report-type">Data laporan</label>
            <select id="report-type" name="type">
                <option value="inventory" <?php if(old('type', 'inventory') === 'inventory'): echo 'selected'; endif; ?>>Inventaris</option>
                <option value="loans" <?php if(old('type') === 'loans'): echo 'selected'; endif; ?>>Riwayat peminjaman</option>
            </select>
        </div>
        <div class="field">
            <label for="report-format">Format keluaran</label>
            <select id="report-format" name="format">
                <option value="csv" <?php if(old('format', 'csv') === 'csv'): echo 'selected'; endif; ?>>CSV (.csv)</option>
                <option value="pdf" <?php if(old('format') === 'pdf'): echo 'selected'; endif; ?>>PDF / siap cetak</option>
            </select>
        </div>
        <div class="report-loan-filters" id="reportLoanFilters" hidden>
            <div class="field">
                <label for="report-from">Dari tanggal</label>
                <input id="report-from" type="date" name="from" value="<?php echo e(old('from')); ?>">
            </div>
            <div class="field">
                <label for="report-to">Sampai tanggal</label>
                <input id="report-to" type="date" name="to" value="<?php echo e(old('to')); ?>">
            </div>
            <div class="field">
                <label for="report-status">Status peminjaman</label>
                <select id="report-status" name="status">
                    <option value="">Semua status</option>
                    <?php $__currentLoopData = ['PENDING', 'APPROVED', 'CANCELLATION_REQUESTED', 'REJECTED', 'BORROWED', 'RETURN_PENDING', 'RETURN_ISSUE', 'COMPLETED', 'CANCELLED']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($status); ?>" <?php if(old('status') === $status): echo 'selected'; endif; ?>><?php echo e($status === 'CANCELLATION_REQUESTED' ? 'Permohonan pembatalan' : str_replace('_', ' ', $status)); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
        </div>
        <div class="report-form-actions">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-download" aria-hidden="true"></i> Buat laporan</button>
            <a class="btn btn-secondary" href="<?php echo e(route('dashboard')); ?>">Kembali ke dashboard</a>
        </div>
    </form>
</section>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('styles'); ?>
<style>
.report-hub{max-width:850px;margin-inline:auto;padding:28px}.report-hub-intro{display:flex;align-items:center;gap:14px;padding-bottom:22px;border-bottom:1px solid var(--line)}.report-hub-intro .icon-tile{width:48px;height:48px;flex:none}.report-hub-intro h2{margin:0 0 4px}.report-hub-intro p{margin:0;font-size:13px}.report-form{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px;padding-top:22px}.report-form .field{min-width:0}.report-loan-filters{grid-column:1/-1;display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}.report-form-actions{grid-column:1/-1;display:flex;gap:10px;flex-wrap:wrap;padding-top:4px}@media(max-width:640px){.report-hub{padding:18px}.report-form,.report-loan-filters{grid-template-columns:1fr}.report-loan-filters,.report-form-actions{grid-column:auto}.report-form-actions>*{flex:1}}
</style>
<?php $__env->stopPush(); ?>
<?php $__env->startPush('scripts'); ?>
<script>
const reportType=document.getElementById('report-type');
const reportFormat=document.getElementById('report-format');
const reportFilters=document.getElementById('reportLoanFilters');
const syncReportForm=()=>{const showLoanFilters=reportType.value==='loans';reportFilters.hidden=!showLoanFilters;reportFilters.querySelectorAll('input,select').forEach(field=>field.disabled=!showLoanFilters);document.getElementById('reportExportForm').target=reportFormat.value==='pdf'?'_blank':'_self'};
reportType.addEventListener('change',syncReportForm);
reportFormat.addEventListener('change',syncReportForm);
syncReportForm();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Projects\Laravel\Inventory\resources\views/reports/index.blade.php ENDPATH**/ ?>