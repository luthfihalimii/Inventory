<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($reportTitle); ?> · ENT Inventory</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 28px; background: #edf1f4; color: #17212b; font-family: "Times New Roman", Times, serif; }
        .sheet { max-width: 1240px; margin: 0 auto; padding: 30px 34px; background: #fff; box-shadow: 0 8px 30px rgba(20,35,48,.12); }
        .actions { display: flex; max-width: 1240px; gap: 8px; margin: 0 auto 14px; }
        .btn { padding: 10px 14px; border: 1px solid #1d3445; border-radius: 5px; background: #1d3445; color: #fff; font: 600 12px Arial, Helvetica, sans-serif; cursor: pointer; }
        .btn.secondary { background: #fff; color: #1d3445; }
        .letterhead { display: grid; grid-template-columns: 132px 5px minmax(0, 1fr); align-items: center; gap: 17px; padding: 0 0 17px; border-bottom: 2px solid #17212b; }
        .letterhead-logo { display: grid; place-items: center; }
        .letterhead-logo img { display: block; width: 124px; height: 100px; object-fit: contain; }
        .letterhead-rule { width: 5px; height: 94px; background: #194a75; box-shadow: 7px 6px 0 #28abb3; }
        .letterhead-copy { min-width: 0; font-family: Arial, Helvetica, sans-serif; }
        .letterhead-copy h2, .letterhead-copy strong { display: block; margin: 0; color: #15191e; font-weight: 800; line-height: 1.3; }
        .letterhead-copy h2 { font-size: 16px; letter-spacing: .045em; }
        .letterhead-copy strong { margin-top: 3px; font-size: 14px; }
        .letterhead-copy p { margin: 7px 0 5px; font-size: 11px; }
        .contacts { display: flex; flex-wrap: wrap; gap: 4px 13px; color: #263d52; font-size: 10px; }
        .report-title { margin: 20px 0 14px; text-align: center; }
        .report-title h1 { display: inline-block; margin: 0; border-bottom: 1px solid currentColor; font-size: 20px; line-height: 1.3; text-transform: uppercase; }
        .report-title p { margin: 5px 0 0; color: #38444e; font-size: 11px; }
        .report-meta { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 6px 28px; margin: 0 0 12px; font-size: 11px; }
        .report-meta div { display: grid; grid-template-columns: 118px minmax(0, 1fr); gap: 8px; }
        .report-meta span { color: #37424c; }
        .report-meta strong { font-weight: 600; overflow-wrap: anywhere; }
        .summary { display: flex; flex-wrap: wrap; gap: 7px 22px; margin: 12px 0; padding: 9px 0; border-top: 1px solid #6f7a82; border-bottom: 1px solid #6f7a82; font-size: 10px; }
        .summary strong { margin-right: 4px; }
        .table-wrap { overflow: visible; }
        table { width: 100%; border-collapse: collapse; table-layout: auto; font-size: 10px; }
        thead { display: table-header-group; }
        th, td { padding: 7px 6px; border: 1px solid #252b30; text-align: left; vertical-align: top; overflow-wrap: anywhere; }
        th { background: #f1f3f4; font-size: 9px; font-weight: 700; text-align: center; text-transform: uppercase; }
        tbody tr:nth-child(even) { background: #f8f9fa; }
        .row-number { width: 38px; text-align: center; white-space: nowrap; }
        .empty { padding: 24px; text-align: center; color: #4b5964; }
        .footer { margin-top: 18px; color: #4b5964; font: 9px Arial, Helvetica, sans-serif; }
        .footer-copy { display: flex; justify-content: space-between; gap: 12px; padding-top: 8px; border-top: 1px solid #6f7a82; }
        .footer-accent { display: flex; align-items: center; gap: 8px; height: 11px; margin-top: 20px; }
        .footer-accent span { display: block; height: 11px; }
        .footer-accent .gold { width: 13px; background: #a7863d; }
        .footer-accent .teal { width: 56px; background: #28abb3; }
        .footer-accent .navy { flex: 1; background: #194a75; }
        @page { size: A4 landscape; margin: 10mm; @bottom-right { content: "Halaman " counter(page) " dari " counter(pages); font-size: 8px; color: #4b5964; } }
        @media (max-width: 700px) {
            body { padding: 12px; }
            .sheet { padding: 20px 14px; }
            .letterhead { grid-template-columns: 78px 4px minmax(0, 1fr); gap: 12px; }
            .letterhead-logo img { width: 76px; height: 78px; }
            .letterhead-rule { height: 78px; }
            .letterhead-copy h2 { font-size: 12px; }
            .letterhead-copy strong { font-size: 10px; }
            .letterhead-copy p, .contacts { font-size: 9px; }
            .report-meta { grid-template-columns: 1fr; gap: 6px; }
            .table-wrap { overflow-x: auto; }
            table { min-width: 700px; }
        }
        @media (max-width: 420px) {
            .letterhead { grid-template-columns: 1fr; justify-items: center; text-align: center; }
            .letterhead-rule { display: none; }
            .letterhead-copy h2 { font-size: 14px; }
            .letterhead-copy strong { font-size: 11px; }
            .contacts { justify-content: center; }
            .report-meta div { grid-template-columns: 105px minmax(0, 1fr); }
        }
        @media print {
            body { padding: 0; background: #fff; }
            .sheet { max-width: none; padding: 0; box-shadow: none; }
            .actions { display: none; }
            .table-wrap { overflow: visible; }
            table { min-width: 0; }
            tr { break-inside: avoid; }
            body { print-color-adjust: exact; -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body>
    <div class="actions">
        <button class="btn" type="button" onclick="window.print()">Cetak / Simpan sebagai PDF</button>
        <button class="btn secondary" type="button" onclick="history.back()">Kembali</button>
    </div>
    <main class="sheet">
        <header class="letterhead">
            <div class="letterhead-logo">
                <img src="<?php echo e(asset('images/ent-logo.svg')); ?>" alt="Logo EEPIS News and Network Team">
            </div>
            <div class="letterhead-rule" aria-hidden="true"></div>
            <div class="letterhead-copy">
                <h2>EEPIS NEWS AND NETWORK TEAM</h2>
                <strong>POLITEKNIK ELEKTRONIKA NEGERI SURABAYA</strong>
                <p>Ruang ENT, Kampus PENS, Jl. Raya ITS, Sukolilo, Surabaya 60111</p>
                <div class="contacts">
                    <span>ent.pens.ac.id</span>
                    <span>ent.eepis@gmail.com</span>
                    <span>youtube.com/penstv</span>
                    <span>@entcrews</span>
                </div>
            </div>
        </header>
        <section class="report-title">
            <h1><?php echo e($reportTitle); ?></h1>
            <p><?php echo e($subtitle ?? 'Laporan sistem inventaris dan peminjaman ENT'); ?></p>
        </section>
        <section class="report-meta" aria-label="Informasi dokumen">
            <div>
                <span>Tanggal cetak</span>
                <strong><?php echo e(now()->locale('id')->translatedFormat('D, j M Y \j\a\m H.i')); ?> WIB</strong>
            </div>
            <div>
                <span>Jumlah baris data</span>
                <strong><?php echo e(count($rows)); ?></strong>
            </div>
        </section>
        <?php if(isset($summary) && count($summary)): ?>
            <section class="summary" aria-label="Ringkasan laporan">
                <?php $__currentLoopData = $summary; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <span><strong><?php echo e($label); ?>:</strong> <?php echo e($value); ?></span>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </section>
        <?php endif; ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th class="row-number">No.</th><?php $__currentLoopData = $columns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $column): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><th><?php echo e($column); ?></th><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="row-number"><?php echo e($loop->iteration); ?></td>
                            <?php $__currentLoopData = $row; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cell): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><td><?php echo e($cell ?? '—'); ?></td><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td class="empty" colspan="<?php echo e(count($columns) + 1); ?>">Tidak ada data untuk ditampilkan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <footer class="footer">
            <div class="footer-copy">
                <span>ENT Inventory · Dokumen yang dihasilkan sistem</span>
                <span>Dokumen internal · <?php echo e(now()->format('Y')); ?></span>
            </div>
            <div class="footer-accent" aria-hidden="true">
                <span class="gold"></span>
                <span class="teal"></span>
                <span class="navy"></span>
            </div>
        </footer>
    </main>
    <script>window.addEventListener('load', () => setTimeout(() => window.print(), 350));</script>
</body>
</html>
<?php /**PATH C:\wamp64\www\inventarisENT\resources\views/reports/print.blade.php ENDPATH**/ ?>