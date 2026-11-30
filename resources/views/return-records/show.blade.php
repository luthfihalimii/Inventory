@extends('layouts.app')
@section('title','Detail Pengembalian')
@section('content')
<div class="page-heading"><div><div class="eyebrow">RETURN INSPECTION</div><h1>Detail pengembalian</h1><p class="muted">Detail barang yang dikembalikan dan hasil pemeriksaan.</p></div></div>
<section class="panel">
    <dl class="detail-list">
        <div><dt>Kode peminjaman</dt><dd>{{ $return->loanRequest?->kode_pengajuan }}</dd></div>
        <div><dt>Pengaju</dt><dd>{{ $return->applicant?->nama }}</dd></div>
        <div><dt>Status pengembalian</dt><dd>{{ $return->status }}</dd></div>
        <div><dt>Waktu pengembalian diminta</dt><dd>{{ $return->waktu_pengembalian_diminta?->locale('id')->translatedFormat('D, j M Y \j\a\m H.i') ?? '—' }} WIB</dd></div>
        <div><dt>Pengajuan dikirim</dt><dd>{{ $return->waktu_pengajuan?->locale('id')->translatedFormat('D, j M Y \j\a\m H.i') ?? '—' }} WIB</dd></div>
        <div><dt>Catatan pengguna</dt><dd>{{ $return->catatan_pengguna ?? '—' }}</dd></div>
    </dl>
</section>
<section class="panel">
    <h2>Foto kondisi barang saat dikembalikan</h2>
    <p class="muted">Foto ini diunggah oleh peminjam dan hanya dapat dilihat oleh peminjam terkait serta pengelola yang berwenang.</p>
    @forelse($return->photos as $photo)
        <a href="{{ route('return-photos.show', $photo) }}" target="_blank" rel="noopener"
           title="Buka foto {{ $loop->iteration }}"
           style="display:inline-block; width:min(100%, 280px); margin:8px 10px 8px 0; vertical-align:top;">
            <img src="{{ route('return-photos.show', $photo) }}"
                 alt="Foto kondisi barang saat pengembalian {{ $loop->iteration }}"
                 loading="lazy"
                 style="display:block; width:100%; height:210px; object-fit:cover; border:1px solid var(--border, #d7dee8); border-radius:12px; background:#f3f4f6;">
            <span class="muted" style="display:block; padding-top:6px;">Foto {{ $loop->iteration }} · Klik untuk memperbesar</span>
        </a>
    @empty
        <p class="muted">Tidak ada foto terlampir.</p>
    @endforelse
</section>
@if(auth()->user()->roles()->where('nama','ADMIN')->exists())
<section class="panel"><h2>Pemeriksaan unit</h2>
    <form method="POST" action="{{ route('return-records.verify',$return) }}">@csrf
        <div class="table-wrap"><table><thead><tr><th>Unit</th><th>Kondisi hasil pemeriksaan</th><th>Catatan</th></tr></thead><tbody>
        @foreach($return->loanRequest->details as $detail)
            @foreach($detail->allocatedUnits as $allocation)
                <tr><td>{{ $allocation->inventoryUnit?->kode_unit }}</td><td><select name="units[{{ $allocation->inventory_unit_id }}][kondisi]"><option value="GOOD">Baik</option><option value="MINOR_DAMAGE">Rusak ringan</option><option value="DAMAGED">Rusak</option></select></td><td><input name="units[{{ $allocation->inventory_unit_id }}][catatan]"></td></tr>
            @endforeach
        @endforeach
        </tbody></table></div>
        <div class="field" style="margin:14px 0"><label>Catatan Admin</label><textarea name="catatan_admin"></textarea></div>
        <div class="field" style="margin:14px 0"><label>Hasil verifikasi</label><select name="hasil"><option value="VERIFIED">Terverifikasi</option><option value="ISSUE_FOUND">Ditemukan masalah</option></select></div>
        <button class="btn btn-primary" type="submit">Simpan verifikasi</button>
    </form>
</section>
@endif
@endsection
