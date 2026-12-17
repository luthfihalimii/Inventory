@extends('layouts.app')
@section('title','Detail Pengembalian')
@section('content')
<div class="page-heading"><div><div class="eyebrow">RETURN INSPECTION</div><h1>Detail pengembalian</h1><p class="muted">Detail barang yang dikembalikan dan hasil pemeriksaan.</p></div></div>
<section class="panel">
    <dl class="detail-list">
        <div><dt>Kode peminjaman</dt><dd>{{ $return->loanRequest?->kode_pengajuan }}</dd></div>
        <div><dt>Pengaju</dt><dd>{{ $return->applicant?->member?->nama ?? $return->applicant?->username ?? '—' }}</dd></div>
        <div><dt>Status pengembalian</dt><dd>{{ str_replace('_', ' ', $return->status) }}</dd></div>
        @if($return->verifier)
            <div><dt>Diverifikasi oleh</dt><dd>{{ $return->verifier->member?->nama ?? $return->verifier->username ?? '—' }}</dd></div>
        @endif
        @if($return->waktu_verifikasi)
            <div><dt>Waktu verifikasi</dt><dd>{{ $return->waktu_verifikasi->locale('id')->translatedFormat('D, j M Y \j\a\m H.i') }} WIB</dd></div>
        @endif
        @if($return->catatan_admin)
            <div><dt>Catatan Korlab</dt><dd>{{ $return->catatan_admin }}</dd></div>
        @endif
        <div><dt>Waktu pengembalian diminta</dt><dd>{{ $return->waktu_pengembalian_diminta?->locale('id')->translatedFormat('D, j M Y \j\a\m H.i') ?? '—' }} WIB</dd></div>
        <div><dt>Pengajuan dikirim</dt><dd>{{ $return->waktu_pengajuan?->locale('id')->translatedFormat('D, j M Y \j\a\m H.i') ?? '—' }} WIB</dd></div>
        <div><dt>Catatan pengguna</dt><dd>{{ $return->catatan_pengguna ?? '—' }}</dd></div>
    </dl>
</section>
<section class="panel">
    <h2>Foto kondisi barang saat dikembalikan</h2>
    <p class="muted">Foto kondisi barang yang dilampirkan saat pengajuan pengembalian.</p>
    @forelse($return->photos as $photo)
        @php
            $photoUrl = asset('storage/' . ltrim($photo->file_path, '/'));
        @endphp
        <a href="{{ $photoUrl }}" target="_blank" rel="noopener"
           title="Buka foto {{ $loop->iteration }}"
           style="display:inline-block; width:min(100%, 280px); margin:8px 10px 8px 0; vertical-align:top;">
            <img src="{{ $photoUrl }}"
                 alt="Foto kondisi barang saat pengembalian {{ $loop->iteration }}"
                 loading="lazy"
                 style="display:block; width:100%; height:210px; object-fit:cover; border:1px solid var(--border, #d7dee8); border-radius:12px; background:#f3f4f6;">
            <span class="muted" style="display:block; padding-top:6px;">Foto {{ $loop->iteration }} · Klik untuk memperbesar</span>
        </a>
    @empty
        <p class="muted">Tidak ada foto terlampir.</p>
    @endforelse
</section>
@php
    $inspectionRounds = $return->unitInspections->groupBy('pemeriksaan_ke')->sortKeys();
    $checklistRounds = $return->checklistResults->groupBy('pemeriksaan_ke')->sortKeys();
    $roundNumbers = $inspectionRounds->keys()->merge($checklistRounds->keys())->unique()->sort();
@endphp
@if($roundNumbers->isNotEmpty())
<section class="panel">
    <h2>Riwayat pemeriksaan</h2>
    @foreach($roundNumbers as $round)
        <div style="padding:12px 0;{{ !$loop->first ? 'border-top:1px solid var(--line);' : '' }}">
            <strong style="display:block;margin-bottom:8px">Pemeriksaan ke-{{ $round }}</strong>
            @if(($checklistRounds[$round] ?? collect())->isNotEmpty())
                <ul style="margin:0 0 10px;padding-left:18px;font-size:12px">
                    @foreach($checklistRounds[$round] as $check)
                        <li>
                            <strong>{{ $check->nama_pemeriksaan }}:</strong>
                            {{ $check->is_checked ? 'Sesuai' : 'Tidak sesuai' }}
                            @if($check->catatan) — {{ $check->catatan }} @endif
                        </li>
                    @endforeach
                </ul>
            @endif
            @if(($inspectionRounds[$round] ?? collect())->isNotEmpty())
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Unit</th><th>Kondisi ditemukan</th><th>Catatan</th></tr></thead>
                        <tbody>
                            @foreach($inspectionRounds[$round] as $inspection)
                                <tr>
                                    <td>{{ $inspection->inventoryUnit?->kode_unit ?? '—' }}</td>
                                    <td>{{ str_replace('_', ' ', $inspection->kondisi_ditemukan) }}</td>
                                    <td>{{ $inspection->catatan ?: '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    @endforeach
</section>
@endif

@if(auth()->user()->roles()->where('nama','ADMIN')->exists() && in_array($return->status, ['SUBMITTED', 'ISSUE_FOUND'], true) && in_array($return->loanRequest?->status, ['RETURN_PENDING', 'RETURN_ISSUE'], true))
@php
    $defaultChecklist = $return->status === 'ISSUE_FOUND'
        ? ['Pemeriksaan ulang kondisi fisik', 'Kelengkapan kembali sesuai']
        : ['Barang sesuai pengajuan', 'Kelengkapan dikembalikan', 'Kondisi fisik layak'];
@endphp
<section class="panel"><h2>{{ $return->status === 'ISSUE_FOUND' ? 'Pemeriksaan ulang unit' : 'Pemeriksaan unit' }}</h2>
    <form method="POST" action="{{ route('return-records.verify',$return) }}">@csrf
        <div class="table-wrap" style="margin-bottom:14px">
            <table>
                <thead><tr><th>Checklist pemeriksaan</th><th>Sesuai</th><th>Catatan</th></tr></thead>
                <tbody>
                    @foreach($defaultChecklist as $idx => $checkLabel)
                        <tr>
                            <td>
                                {{ $checkLabel }}
                                <input type="hidden" name="checklist[{{ $idx }}][nama_pemeriksaan]" value="{{ $checkLabel }}">
                            </td>
                            <td>
                                <input type="hidden" name="checklist[{{ $idx }}][is_checked]" value="0">
                                <input type="checkbox" name="checklist[{{ $idx }}][is_checked]" value="1" @checked(old("checklist.{$idx}.is_checked", '1') == '1')>
                            </td>
                            <td>
                                <input name="checklist[{{ $idx }}][catatan]" value="{{ old("checklist.{$idx}.catatan") }}" placeholder="Opsional">
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="table-wrap"><table><thead><tr><th>Unit</th><th>Kondisi hasil pemeriksaan</th><th>Catatan</th></tr></thead><tbody>
        @foreach($return->loanRequest->details as $detail)
            @foreach($detail->allocatedUnits as $allocation)
                <tr><td>{{ $allocation->inventoryUnit?->kode_unit }}</td><td><select name="units[{{ $allocation->inventory_unit_id }}][kondisi]"><option value="GOOD" @selected(old("units.{$allocation->inventory_unit_id}.kondisi", $allocation->inventoryUnit?->kondisi) === 'GOOD')>Baik</option><option value="MINOR_DAMAGE" @selected(old("units.{$allocation->inventory_unit_id}.kondisi", $allocation->inventoryUnit?->kondisi) === 'MINOR_DAMAGE')>Rusak ringan</option><option value="DAMAGED" @selected(old("units.{$allocation->inventory_unit_id}.kondisi", $allocation->inventoryUnit?->kondisi) === 'DAMAGED')>Rusak</option></select></td><td><input name="units[{{ $allocation->inventory_unit_id }}][catatan]" value="{{ old("units.{$allocation->inventory_unit_id}.catatan") }}"></td></tr>
            @endforeach
        @endforeach
        </tbody></table></div>
        <div class="field" style="margin:14px 0"><label>Catatan Admin</label><textarea name="catatan_admin">{{ old('catatan_admin') }}</textarea></div>
        <div class="field" style="margin:14px 0"><label>Hasil verifikasi</label><select name="hasil"><option value="VERIFIED" @selected(old('hasil') === 'VERIFIED')>Terverifikasi</option><option value="ISSUE_FOUND" @selected(old('hasil') === 'ISSUE_FOUND')>Ditemukan masalah</option></select></div>
        <button class="btn btn-primary" type="submit">Simpan verifikasi</button>
    </form>
</section>
@endif
@endsection
