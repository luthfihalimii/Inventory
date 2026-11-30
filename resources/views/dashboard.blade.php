@extends('layouts.app')
@section('title','Dashboard')
@section('content')
@php($memberName=auth()->user()->member?->nama ?? auth()->user()->username)

<div class="page-heading dashboard-heading"><div><div class="eyebrow">OVERVIEW / WORKSPACE</div><h1>Selamat datang, {{ $memberName }}</h1><p class="muted">{{ now()->translatedFormat('D, j M Y') }} · Berikut ringkasan aktivitas ENT Inventory.</p></div><div class="actions"><a class="btn btn-secondary" href="{{ route('sop') }}"><i class="fa-regular fa-file-lines"></i> Lihat SOP</a>@if($isMember)<a class="btn btn-primary" href="{{ route('inventory-items.index') }}"><i class="fa-solid fa-plus"></i> Ajukan peminjaman</a>@endif</div></div>
<section class="panel dashboard-period"><div class="table-tools"><div><h2>Ringkasan periode</h2><p class="muted">Jumlah pengajuan dibuat dalam rentang tanggal yang dipilih.</p></div><form method="GET" data-live-filter class="actions"><input type="date" name="from" value="{{ $periodFrom->format('Y-m-d') }}" aria-label="Tanggal mulai"><input type="date" name="to" value="{{ $periodTo->format('Y-m-d') }}" aria-label="Tanggal akhir"><button class="btn btn-primary btn-sm"><i class="fa-solid fa-calendar-days"></i> Terapkan</button><a class="btn btn-ghost btn-sm" href="{{ route('dashboard') }}">Reset</a></form></div><div class="dashboard-period-total"><strong>{{ number_format($pengajuanPeriode,0,',','.') }}</strong><span class="muted">pengajuan · {{ $periodFrom->locale('id')->translatedFormat('D, j M Y') }} – {{ $periodTo->locale('id')->translatedFormat('D, j M Y') }}</span></div></section>
@if($isAdmin)
<div class="stats-grid"><article class="stat-card"><div class="stat-top">Jenis inventaris aktif <span class="stat-icon"><i class="fa-solid fa-boxes-stacked"></i></span></div><strong class="stat-value" data-count="{{ $totalInventaris }}">{{ $totalInventaris }}</strong><div class="stat-foot">{{ $totalUnit }} unit fisik terdaftar</div></article><article class="stat-card"><div class="stat-top">Unit tersedia <span class="stat-icon"><i class="fa-solid fa-box-open"></i></span></div><strong class="stat-value" data-count="{{ $unitTersedia }}">{{ $unitTersedia }}</strong><div class="stat-foot">Siap diajukan untuk peminjaman</div></article><article class="stat-card"><div class="stat-top">Pengajuan menunggu <span class="stat-icon"><i class="fa-regular fa-clock"></i></span></div><strong class="stat-value" data-count="{{ $pengajuanMenunggu }}">{{ $pengajuanMenunggu }}</strong><div class="stat-foot">Memerlukan keputusan Korlab</div></article><article class="stat-card"><div class="stat-top">Pengembalian menunggu <span class="stat-icon"><i class="fa-solid fa-arrow-rotate-left"></i></span></div><strong class="stat-value" data-count="{{ $pengembalianMenunggu }}">{{ $pengembalianMenunggu }}</strong><div class="stat-foot">Menunggu verifikasi kondisi</div></article></div>
@elseif($isSuper)
<div class="stats-grid"><article class="stat-card"><div class="stat-top">Total anggota <span class="stat-icon"><i class="fa-solid fa-users"></i></span></div><strong class="stat-value" data-count="{{ $totalAnggota }}">{{ $totalAnggota }}</strong><div class="stat-foot">Seluruh data keanggotaan ENT</div></article><article class="stat-card"><div class="stat-top">Anggota aktif <span class="stat-icon"><i class="fa-solid fa-user-check"></i></span></div><strong class="stat-value" data-count="{{ $anggotaAktif }}">{{ $anggotaAktif }}</strong><div class="stat-foot">Status keanggotaan aktif</div></article><article class="stat-card"><div class="stat-top">Aktivitas tercatat <span class="stat-icon"><i class="fa-solid fa-list-check"></i></span></div><strong class="stat-value" data-count="{{ \App\Models\AuditLog::count() }}">{{ \App\Models\AuditLog::count() }}</strong><div class="stat-foot">Seluruh catatan audit sistem</div></article><article class="stat-card"><div class="stat-top">Notifikasi belum dibaca <span class="stat-icon"><i class="fa-regular fa-bell"></i></span></div><strong class="stat-value" data-count="{{ $unreadNotificationCount }}">{{ $unreadNotificationCount }}</strong><div class="stat-foot"><a href="{{ route('notifications.index') }}">Buka pusat informasi</a></div></article></div>
@else
<div class="stats-grid"><article class="stat-card"><div class="stat-top">Total pengajuan saya <span class="stat-icon"><i class="fa-solid fa-clipboard-list"></i></span></div><strong class="stat-value" data-count="{{ $totalPengajuan }}">{{ $totalPengajuan }}</strong><div class="stat-foot">Seluruh pengajuan tercatat</div></article><article class="stat-card"><div class="stat-top">Menunggu keputusan <span class="stat-icon"><i class="fa-regular fa-clock"></i></span></div><strong class="stat-value" data-count="{{ $pengajuanMenunggu }}">{{ $pengajuanMenunggu }}</strong><div class="stat-foot">Sedang ditinjau Korlab</div></article><article class="stat-card"><div class="stat-top">Peminjaman aktif <span class="stat-icon"><i class="fa-solid fa-box"></i></span></div><strong class="stat-value" data-count="{{ $peminjamanAktif }}">{{ $peminjamanAktif }}</strong><div class="stat-foot">Barang dalam proses peminjaman</div></article><article class="stat-card"><div class="stat-top">Pengembalian menunggu <span class="stat-icon"><i class="fa-solid fa-arrow-rotate-left"></i></span></div><strong class="stat-value" data-count="{{ $pengembalianMenunggu }}">{{ $pengembalianMenunggu }}</strong><div class="stat-foot">Menunggu pemeriksaan Korlab</div></article></div>
@endif
<div class="dashboard-grid">
<section class="panel dashboard-trend"><div class="panel-heading"><div><h2>Tren peminjaman</h2><p>Jumlah pengajuan dalam enam bulan terakhir.</p></div><a class="btn btn-secondary btn-sm" href="{{ route('loan-requests.index') }}">Lihat riwayat</a></div>
@php($maxLoan=max(1,$monthlyLoanCounts->max('total')))<div style="display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:12px;align-items:end;height:190px;padding-top:12px">@foreach($monthlyLoanCounts as $month)<div style="display:flex;flex-direction:column;align-items:center;justify-content:end;height:100%;gap:7px"><strong style="font-size:11px">{{ $month['total'] }}</strong><div title="{{ $month['total'] }} pengajuan" style="width:min(34px,70%);height:{{ max(5,($month['total']/$maxLoan)*125) }}px;background:var(--teal);border-radius:7px 7px 2px 2px"></div><span class="muted" style="font-size:10px">{{ $month['label'] }}</span></div>@endforeach</div></section>
<section class="panel dashboard-operations"><div class="panel-heading"><div><h2>Ringkasan operasional</h2><p>Hal yang perlu diperhatikan.</p></div></div><div class="stats-grid dashboard-operational-stats"><article class="stat-card"><div class="stat-top">Pengembalian melewati jadwal</div><strong class="stat-value">{{ $overdueReturns }}</strong><div class="stat-foot">Perlu ditindaklanjuti</div></article></div><h3 class="dashboard-condition-title">Ringkasan kondisi unit</h3><div class="actions">@foreach(['GOOD'=>'Baik','MINOR_DAMAGE'=>'Rusak ringan','DAMAGED'=>'Rusak'] as $key=>$label)<span class="status status-info">{{ $label }}: {{ $conditionSummary[$key] ?? 0 }}</span>@endforeach</div>@if($isAdmin)<p class="dashboard-operational-actions"><a class="btn btn-secondary btn-sm" href="{{ route('item-issues.index') }}">Pelaporan masalah</a></p>@endif</section>
@if($isSuper)<section class="panel dashboard-activity"><div class="panel-heading"><div><h2>Aktivitas sistem</h2><p>Pemantauan aktivitas seluruh sistem.</p></div><a class="btn btn-secondary btn-sm" href="{{ route('audit-logs.index') }}">Buka audit log</a></div><div class="table-wrap"><table><thead><tr><th>Waktu</th><th>Aktor</th><th>Aktivitas</th><th>Entitas</th></tr></thead><tbody>@forelse($recentActivity as $log)<tr><td>{{ $log->created_at?->locale('id')->translatedFormat('D, j M Y \j\a\m H.i') }} WIB</td><td>{{ $log->actor?->member?->nama ?? 'Sistem' }}</td><td>{{ str_replace('_',' ',$log->aksi) }}</td><td>{{ $log->jenis_entitas }}</td></tr>@empty<tr><td colspan="4" class="muted">Belum ada aktivitas tercatat.</td></tr>@endforelse</tbody></table></div></section>@endif
</div>
@endsection
@push('styles')
<style>
.dashboard-heading { margin-bottom: 20px; }
.panel.dashboard-period { padding: 20px 24px; background: var(--navy); border: 0; color: #fff; }
.panel.dashboard-period h2 { color: #fff; }
.panel.dashboard-period .table-tools { align-items: center; margin-bottom: 0; }
.panel.dashboard-period .table-tools > div > p { font-size: 11px; margin: 4px 0 0; color: rgba(255,255,255,.72); }
.dashboard-period .actions { gap: 8px; }
.dashboard-period input[type="date"] { width: auto; min-width: 145px; background: rgba(255,255,255,.1); border-color: rgba(255,255,255,.28); color: #fff; }
.dashboard-period input[type="date"]::-webkit-calendar-picker-indicator { filter: invert(1); }
.dashboard-period .btn-primary { background: var(--teal); color: #103B52; }
.dashboard-period-total { display: flex; align-items: baseline; gap: 10px; margin-top: 14px; }
.dashboard-period-total strong { font: 800 30px/1.1 Manrope, "DM Sans", sans-serif; letter-spacing: -1px; }
.dashboard-period-total .muted { font-size: 11px; color: rgba(255,255,255,.72); }
.dashboard-grid { display: grid; grid-template-columns: minmax(0,1.45fr) minmax(280px,.85fr); gap: 16px; align-items: start; }
.dashboard-grid > .panel { min-width: 0; }
.dashboard-activity { grid-column: 1/-1; }
.stats-grid.dashboard-operational-stats { grid-template-columns: 1fr; margin: 0; }
.dashboard-operational-stats .stat-card { padding: 14px; }
.dashboard-operational-stats .stat-value { margin-top: 9px; }
.dashboard-condition-title { font-size: 12px; margin: 18px 0 8px; }
.dashboard-operational-actions { margin-top: 16px; }
.dashboard-announcement { padding: 13px 0; border-bottom: 1px solid var(--line); }
.dashboard-announcement:last-of-type { border-bottom: 0; }
.dashboard-announcement .eyebrow { font-size: 9px; }
.dashboard-announcement strong { display: block; font-size: 12px; margin: 4px 0; }
.dashboard-announcement p { font-size: 11px; margin: 0; line-height: 1.55; }

@media(max-width:760px) {
    .panel.dashboard-period .table-tools { align-items: stretch; flex-direction: column; }
    .panel.dashboard-period .table-tools form { justify-content: flex-start; }
    .dashboard-grid { grid-template-columns: 1fr; }
    .dashboard-activity { grid-column: auto; }
}

@media(max-width:480px) {
    .panel.dashboard-period { padding: 17px; }
    .dashboard-period .actions { display: grid; grid-template-columns: 1fr 1fr; }
    .dashboard-period input[type="date"] { min-width: 0; width: 100%; }
    .dashboard-period-total { align-items: flex-start; flex-direction: column; gap: 4px; }
    .dashboard-operational-stats .stat-card { padding: 11px; }
}
</style>
@endpush
@push('scripts')<script>document.querySelectorAll('[data-count]').forEach(el=>{const target=Number(el.dataset.count||0);if(!target)return;const start=performance.now(),duration=650;function tick(now){const p=Math.min((now-start)/duration,1);el.textContent=Math.round(target*(1-Math.pow(1-p,3))).toLocaleString('id-ID');if(p<1)requestAnimationFrame(tick)}requestAnimationFrame(tick)});</script>@endpush
