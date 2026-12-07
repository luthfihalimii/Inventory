@extends('layouts.app')
@section('title', 'Pusat Laporan')
@section('content')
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
    <form method="GET" action="{{ route('reports.export') }}" id="reportExportForm" class="report-form">
        <div class="field">
            <label for="report-type">Data laporan</label>
            <select id="report-type" name="type">
                <option value="inventory" @selected(old('type', 'inventory') === 'inventory')>Inventaris</option>
                <option value="loans" @selected(old('type') === 'loans')>Riwayat peminjaman</option>
            </select>
        </div>
        <div class="field">
            <label for="report-format">Format keluaran</label>
            <select id="report-format" name="format">
                <option value="csv" @selected(old('format', 'csv') === 'csv')>CSV (.csv)</option>
                <option value="pdf" @selected(old('format') === 'pdf')>PDF / siap cetak</option>
            </select>
        </div>
        <div class="report-loan-filters" id="reportLoanFilters" hidden>
            <div class="field">
                <label for="report-from">Dari tanggal</label>
                <input id="report-from" type="date" name="from" value="{{ old('from') }}">
            </div>
            <div class="field">
                <label for="report-to">Sampai tanggal</label>
                <input id="report-to" type="date" name="to" value="{{ old('to') }}">
            </div>
            <div class="field">
                <label for="report-status">Status peminjaman</label>
                <select id="report-status" name="status">
                    <option value="">Semua status</option>
                    @foreach(['PENDING', 'APPROVED', 'NEEDS_ADJUSTMENT', 'CANCELLATION_REQUESTED', 'REJECTED', 'BORROWED', 'RETURN_PENDING', 'RETURN_ISSUE', 'COMPLETED', 'CANCELLED'] as $status)
                        <option value="{{ $status }}" @selected(old('status') === $status)>{{ $status === 'CANCELLATION_REQUESTED' ? 'Permohonan pembatalan' : str_replace('_', ' ', $status) }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="report-form-actions">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-download" aria-hidden="true"></i> Buat laporan</button>
            <a class="btn btn-secondary" href="{{ route('dashboard') }}">Kembali ke dashboard</a>
        </div>
    </form>
</section>
@endsection
@push('styles')
<style>
.report-hub{max-width:850px;margin-inline:auto;padding:28px}.report-hub-intro{display:flex;align-items:center;gap:14px;padding-bottom:22px;border-bottom:1px solid var(--line)}.report-hub-intro .icon-tile{width:48px;height:48px;flex:none}.report-hub-intro h2{margin:0 0 4px}.report-hub-intro p{margin:0;font-size:13px}.report-form{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px;padding-top:22px}.report-form .field{min-width:0}.report-loan-filters{grid-column:1/-1;display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}.report-form-actions{grid-column:1/-1;display:flex;gap:10px;flex-wrap:wrap;padding-top:4px}@media(max-width:640px){.report-hub{padding:18px}.report-form,.report-loan-filters{grid-template-columns:1fr}.report-loan-filters,.report-form-actions{grid-column:auto}.report-form-actions>*{flex:1}}
</style>
@endpush
@push('scripts')
<script>
const reportType=document.getElementById('report-type');
const reportFormat=document.getElementById('report-format');
const reportFilters=document.getElementById('reportLoanFilters');
const syncReportForm=()=>{const showLoanFilters=reportType.value==='loans';reportFilters.hidden=!showLoanFilters;reportFilters.querySelectorAll('input,select').forEach(field=>field.disabled=!showLoanFilters);document.getElementById('reportExportForm').target=reportFormat.value==='pdf'?'_blank':'_self'};
reportType.addEventListener('change',syncReportForm);
reportFormat.addEventListener('change',syncReportForm);
syncReportForm();
</script>
@endpush
