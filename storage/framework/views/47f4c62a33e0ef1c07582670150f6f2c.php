<?php $__env->startSection('title', 'SOP Peminjaman'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-heading">
    <div>
        <div class="eyebrow">PANDUAN PEMINJAMAN</div>
        <h1>SOP Peminjaman Inventaris</h1>
        <p class="muted">Ketentuan pengajuan, penggunaan, dan pengembalian barang inventaris ENT.</p>
    </div>
    <button class="btn btn-secondary" type="button" id="sopPrint"><i class="fa-solid fa-print" aria-hidden="true"></i> Cetak SOP</button>
</div>

<section class="panel sop-panel">
    <div class="table-tools sop-tools">
        <div>
            <h2>Ketentuan peminjaman</h2>
            <p class="muted">Pilih bagian untuk membaca detail prosedur.</p>
        </div>
        <div class="actions sop-actions">
            <div class="search-field sop-search">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                <input id="sopSearch" type="search" placeholder="Cari di SOP..." autocomplete="off" aria-label="Cari di dalam SOP">
            </div>
            <button class="btn btn-secondary btn-sm" type="button" id="sopExpandAll">Buka semua</button>
            <button class="btn btn-ghost btn-sm" type="button" id="sopCollapseAll">Tutup semua</button>
        </div>
    </div>
    <div class="sop-sections" id="sopSections">
            <article class="sop-section" id="sop-umum" data-sop-section>
                <details class="sop-details" open>
                    <summary>
                        <span class="sop-section-number">01</span>
                        <span class="sop-section-heading"><strong>Ketentuan umum</strong><small>4 ketentuan</small></span>
                        <i class="fa-solid fa-chevron-down sop-chevron" aria-hidden="true"></i>
                    </summary>
                    <div class="sop-section-content"><ol>
                        <li>Pengajuan dilakukan melalui akun USER milik anggota yang bersangkutan.</li>
                        <li>Akun ADMIN/Korlab dan SUPER_ADMIN/WM tidak digunakan untuk mengajukan peminjaman. Pengelola yang hendak meminjam wajib menggunakan akun USER.</li>
                        <li>Barang digunakan untuk kegiatan ENT sesuai kebutuhan dan tanggung jawab peminjam.</li>
                        <li>Peminjam bertanggung jawab menjaga barang dan seluruh kelengkapannya selama masa peminjaman.</li>
                    </ol></div>
                </details>
            </article>

            <article class="sop-section" id="sop-pengajuan" data-sop-section>
                <details class="sop-details">
                    <summary>
                        <span class="sop-section-number">02</span>
                        <span class="sop-section-heading"><strong>Pengajuan melalui keranjang</strong><small>6 langkah</small></span>
                        <i class="fa-solid fa-chevron-down sop-chevron" aria-hidden="true"></i>
                    </summary>
                    <div class="sop-section-content"><ol>
                        <li>Buka Daftar Inventaris, pilih jenis barang, dan periksa kalender ketersediaan.</li>
                        <li>Tambahkan barang yang diperlukan ke keranjang. Satu keranjang dapat berisi beberapa jenis barang dengan jumlah unit berbeda.</li>
                        <li>Periksa kembali jenis barang dan kuantitas sebelum checkout.</li>
                        <li>Isi kategori pengajuan (terjadwal atau mendadak), waktu mulai dan selesai, serta keterangan tambahan bila diperlukan.</li>
                        <li>Satu checkout menghasilkan satu pengajuan yang memuat seluruh detail barang di keranjang.</li>
                        <li>Barang di dalam keranjang belum dipesan dan belum mengurangi ketersediaan unit.</li>
                    </ol></div>
                </details>
            </article>

            <article class="sop-section" id="sop-waktu" data-sop-section>
                <details class="sop-details">
                    <summary>
                        <span class="sop-section-number">03</span>
                        <span class="sop-section-heading"><strong>Waktu dan ketersediaan</strong><small>5 ketentuan</small></span>
                        <i class="fa-solid fa-chevron-down sop-chevron" aria-hidden="true"></i>
                    </summary>
                    <div class="sop-section-content"><ol>
                        <li>Pengajuan terjadwal diajukan paling lambat H-2 sebelum waktu penggunaan.</li>
                        <li>Pengajuan mendadak merupakan pengecualian H-2 dan diprioritaskan berdasarkan kebutuhan serta pertimbangan operasional ADMIN/Korlab.</li>
                        <li>Kalender menampilkan jadwal peminjaman yang telah disetujui. Pengajuan yang masih menunggu keputusan bukan reservasi final.</li>
                        <li>Ketersediaan unit diperiksa kembali saat pengajuan diproses. Unit yang sedang dipinjam, direservasi, atau rusak tidak dapat dialokasikan.</li>
                        <li>Jadwal dan jumlah unit yang disetujui mengikuti hasil pemeriksaan ADMIN/Korlab.</li>
                    </ol></div>
                </details>
            </article>

            <article class="sop-section" id="sop-persetujuan" data-sop-section>
                <details class="sop-details">
                    <summary>
                        <span class="sop-section-number">04</span>
                        <span class="sop-section-heading"><strong>Persetujuan dan pengambilan</strong><small>4 langkah</small></span>
                        <i class="fa-solid fa-chevron-down sop-chevron" aria-hidden="true"></i>
                    </summary>
                    <div class="sop-section-content"><ol>
                        <li>ADMIN/Korlab memeriksa dan memutuskan pengajuan.</li>
                        <li>Barang hanya boleh diambil setelah pengajuan disetujui.</li>
                        <li>Peminjam mengambil barang sesuai waktu dan lokasi yang tercatat.</li>
                        <li>Sebelum membawa barang, peminjam memeriksa kondisi dan kelengkapan bersama petugas. Ketidaksesuaian harus dilaporkan sebelum barang digunakan.</li>
                    </ol></div>
                </details>
            </article>

            <article class="sop-section" id="sop-penggunaan" data-sop-section>
                <details class="sop-details">
                    <summary>
                        <span class="sop-section-number">05</span>
                        <span class="sop-section-heading"><strong>Penggunaan dan pengembalian</strong><small>5 ketentuan</small></span>
                        <i class="fa-solid fa-chevron-down sop-chevron" aria-hidden="true"></i>
                    </summary>
                    <div class="sop-section-content"><ol>
                        <li>Gunakan barang sesuai peruntukan dan jangan memindahtangankannya tanpa koordinasi dengan ADMIN/Korlab.</li>
                        <li>Barang dikembalikan sesuai waktu selesai pada pengajuan.</li>
                        <li>Ajukan pengembalian melalui sistem dan sertakan foto kondisi barang sesuai instruksi pada formulir pengembalian.</li>
                        <li>Pengembalian belum selesai sebelum diperiksa dan diverifikasi ADMIN/Korlab.</li>
                        <li>Jika ditemukan kerusakan atau kelengkapan tidak sesuai, hasil pemeriksaan dicatat dan unit dapat ditahan dari status tersedia sampai tindak lanjut selesai.</li>
                    </ol></div>
                </details>
            </article>

            <article class="sop-section" id="sop-pengembalian" data-sop-section>
                <details class="sop-details">
                    <summary>
                        <span class="sop-section-number">06</span>
                        <span class="sop-section-heading"><strong>Prosedur pengembalian barang</strong><small>7 langkah</small></span>
                        <i class="fa-solid fa-chevron-down sop-chevron" aria-hidden="true"></i>
                    </summary>
                    <div class="sop-section-content">
                        <ol>
                            <li>Pastikan seluruh barang dan kelengkapannya siap dikembalikan sesuai waktu selesai pada pengajuan.</li>
                            <li>Buka detail pengajuan yang berstatus BORROWED, lalu pilih formulir Ajukan Pengembalian.</li>
                            <li>Tentukan waktu pengembalian yang direncanakan. Jika lebih awal dari jadwal semula, baca pemberitahuan dan berikan konfirmasi pada sistem.</li>
                            <li>Isi catatan kondisi barang atau informasi yang perlu diketahui Korlab. Foto kondisi barang dapat dilampirkan sesuai instruksi formulir.</li>
                            <li>Kirim pengajuan pengembalian melalui sistem. Status pengembalian akan menunggu pemeriksaan ADMIN/Korlab.</li>
                            <li>Serahkan barang beserta seluruh kelengkapannya kepada ADMIN/Korlab untuk diperiksa. Pengembalian belum dianggap selesai sebelum diverifikasi.</li>
                            <li>Jika ditemukan kerusakan atau kelengkapan tidak sesuai, hasil pemeriksaan dicatat dan unit dapat ditahan dari status tersedia sampai tindak lanjut selesai.</li>
                        </ol>
                    </div>
                </details>
            </article>

            <article class="sop-section" id="sop-kendala" data-sop-section>
                <details class="sop-details">
                    <summary>
                        <span class="sop-section-number">07</span>
                        <span class="sop-section-heading"><strong>Keterlambatan dan kendala</strong><small>3 ketentuan</small></span>
                        <i class="fa-solid fa-chevron-down sop-chevron" aria-hidden="true"></i>
                    </summary>
                    <div class="sop-section-content"><ol>
                        <li>Jika berpotensi terlambat, segera hubungi ADMIN/Korlab sebelum batas pengembalian.</li>
                        <li>Perpanjangan waktu tidak berlaku otomatis dan harus mendapat persetujuan ADMIN/Korlab.</li>
                        <li>Kerusakan, kehilangan, atau kendala selama penggunaan harus segera dilaporkan melalui fitur Pelaporan Masalah dan disampaikan kepada ADMIN/Korlab.</li>
                    </ol></div>
                </details>
            </article>

            <div class="empty-state sop-no-results" id="sopNoResults" hidden>
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                <strong>Tidak ada bagian yang cocok</strong>
                <p class="muted">Coba kata kunci lain, misalnya “pengembalian” atau “H-2”.</p>
            </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
.sop-tools{align-items:flex-start}
.sop-tools>div:first-child p{margin:4px 0 0;font-size:11px}
.sop-actions{justify-content:flex-end}
.sop-search{min-width:220px;max-width:300px}
.sop-search input{min-height:34px;padding-top:7px;padding-bottom:7px;font-size:12px}
.sop-sections{display:grid}
.sop-section{border-top:1px solid var(--line)}
.sop-section[hidden],.sop-no-results[hidden]{display:none}
.sop-details>summary{display:flex;align-items:center;gap:12px;padding:13px 2px;list-style:none;cursor:pointer}
.sop-details>summary::-webkit-details-marker{display:none}
.sop-section-number{width:24px;flex:none;color:var(--muted);font-size:11px;font-weight:700}
.sop-section-heading{display:flex;align-items:baseline;gap:8px;flex:1;min-width:0}
.sop-section-heading strong{font-size:13px}
.sop-section-heading small{color:var(--muted);font-size:10px}
.sop-chevron{color:var(--muted);font-size:10px;transition:transform .15s}
.sop-details[open] .sop-chevron{transform:rotate(180deg)}
.sop-section-content{padding:0 12px 12px 36px}
.sop-section-content ol{margin:0;padding-left:18px}
.sop-section-content li{padding:4px 0 4px 4px;color:var(--text);font-size:12px;line-height:1.55}
.sop-draft-note{margin:14px 0 0;padding-top:12px;border-top:1px solid var(--line);font-size:11px;line-height:1.55}
.sop-draft-note i{margin-right:5px}
.empty-state.sop-no-results{padding:24px 12px}
.sop-no-results p{margin:4px 0 0}
@media(max-width:760px){.sop-actions{width:100%;justify-content:flex-start}.sop-search{max-width:none;flex:1}}
@media(max-width:480px){.sop-tools>div:first-child{width:100%}.sop-actions{align-items:stretch}.sop-search{min-width:100%}.sop-section-heading{align-items:flex-start;flex-direction:column;gap:2px}.sop-section-content{padding-left:24px}}
@page{
    size:A4 portrait;
    margin:0;
}
@media print{
    .main-area .content-wrap{padding:14mm 17mm 16mm!important}
    .main-area .content-wrap .print-brand{gap:16px;padding-bottom:10px;margin-bottom:8mm;border-bottom:2px solid #194A75}
    .main-area .content-wrap .print-brand img{width:64px;height:64px;object-fit:contain}
    .main-area .content-wrap .print-brand strong{font-family:Georgia,"Times New Roman",serif;font-size:13pt;letter-spacing:.3px;text-transform:uppercase}
    .main-area .content-wrap .print-brand span{font-size:8pt!important}
    .main-area .content-wrap .page-heading{display:block;margin:0 0 7mm;padding:0 0 4mm;text-align:center;border-bottom:1px solid #194A75}
    .main-area .content-wrap .page-heading .eyebrow{display:none}
    .main-area .content-wrap .page-heading h1{margin:0 0 2mm;font-family:Georgia,"Times New Roman",serif;font-size:18pt;letter-spacing:0;text-decoration:underline;text-underline-offset:3px;text-transform:uppercase}
    .main-area .content-wrap .page-heading p{font-size:10pt;color:#333!important}
    .main-area .content-wrap .sop-panel{margin:0;padding:0;border:0;border-radius:0}
    .sop-tools{display:none!important}
    .sop-sections{display:block}
    .sop-section{break-inside:avoid;border-color:#AAB8C3}
    .sop-details>summary{padding:2.5mm 1mm;color:#194A75}
    .sop-section-number{color:#194A75;font-size:10pt}
    .sop-section-heading strong{font-size:11pt}
    .sop-section-heading small,.sop-chevron{display:none}
    .sop-section-content{display:block!important;padding:0 1mm 4mm 8mm}
    .sop-section-content li{padding:1mm 0;color:#222;font-family:Georgia,"Times New Roman",serif;font-size:10pt;line-height:1.45}
    .sop-no-results{display:none!important}
    a{color:inherit;text-decoration:none}
    .main-area .content-wrap .print-brand,.main-area .content-wrap .page-heading,.sop-section{break-inside:avoid}
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
(()=>{
    const search=document.getElementById('sopSearch');
    const sections=[...document.querySelectorAll('[data-sop-section]')];
    const noResults=document.getElementById('sopNoResults');
    let printState=null;
    const visibleSections=()=>sections.filter(section=>!section.hidden);
    const filterSections=()=>{
        const query=search.value.trim().toLocaleLowerCase('id-ID');
        let matches=0;
        sections.forEach(section=>{
            const match=section.textContent.toLocaleLowerCase('id-ID').includes(query);
            section.hidden=!match;
            if(query&&match)section.querySelector('details').open=true;
            if(match)matches++;
        });
        noResults.hidden=matches>0;
    };
    search.addEventListener('input',filterSections);
    search.addEventListener('keydown',event=>{if(event.key==='Escape'){search.value='';filterSections();search.blur()}});
    document.getElementById('sopExpandAll').addEventListener('click',()=>visibleSections().forEach(section=>{section.querySelector('details').open=true}));
    document.getElementById('sopCollapseAll').addEventListener('click',()=>visibleSections().forEach(section=>{section.querySelector('details').open=false}));
    document.getElementById('sopPrint').addEventListener('click',()=>window.print());
    window.addEventListener('beforeprint',()=>{
        if(printState)return;
        printState={
            sections:sections.map(section=>({
                open:section.querySelector('details').open,
                hidden:section.hidden
            })),
            noResultsHidden:noResults.hidden
        };
        sections.forEach(section=>{
            section.hidden=false;
            section.querySelector('details').open=true;
        });
        noResults.hidden=true;
    });
    window.addEventListener('afterprint',()=>{
        if(!printState)return;
        sections.forEach((section,index)=>{
            section.hidden=printState.sections[index].hidden;
            section.querySelector('details').open=printState.sections[index].open;
        });
        noResults.hidden=printState.noResultsHidden;
        printState=null;
    });
    filterSections();
})();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Projects\Laravel\Inventory\resources\views/pages/sop.blade.php ENDPATH**/ ?>