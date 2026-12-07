@extends('layouts.app')

@section('title', 'Detail Peminjaman')

@section('content')
<div class="page-head">
    <div>
        <div class="eyebrow">LOAN MANAGEMENT</div>
        <h1>Detail Peminjaman</h1>
        <p class="sub">Informasi pengajuan, barang, keputusan, dan riwayat status.</p>
    </div>
    <a href="{{ route('loan-requests.index') }}" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke daftar
    </a>
</div>

<section class="card">
    <div class="section-heading">
        <div>
            <h2>Informasi pengajuan</h2>
            <p class="muted">Ringkasan identitas dan jadwal peminjaman.</p>
        </div>
        <span class="status {{ in_array($loan->status, ['PENDING', 'NEEDS_ADJUSTMENT'], true) ? 'status-warning' : (in_array($loan->status, ['REJECTED', 'CANCELLED'], true) ? 'status-danger' : (in_array($loan->status, ['APPROVED', 'BORROWED', 'COMPLETED'], true) ? 'status-success' : 'status-info')) }}">
            {{ $loan->pendingCancellationRequest ? 'PERMOHONAN PEMBATALAN' : str_replace('_', ' ', $loan->status) }}
        </span>
    </div>

    <div class="form-grid">
        <div><span class="muted">Kode pengajuan</span><p><strong>{{ $loan->kode_pengajuan }}</strong></p></div>
        <div><span class="muted">Pengaju</span><p>{{ $loan->user?->member?->nama ?? $loan->user?->username ?? '—' }}</p></div>
        <div><span class="muted">Kategori</span><p>{{ $loan->kategori === 'URGENT' ? 'Mendadak' : 'Terjadwal' }}</p></div>
        <div><span class="muted">Waktu mulai</span><p>{{ $loan->waktu_mulai?->locale('id')->translatedFormat('D, j M Y \j\a\m H.i') ?? '—' }} WIB</p></div>
        <div><span class="muted">Waktu selesai</span><p>{{ $loan->waktu_selesai?->locale('id')->translatedFormat('D, j M Y \j\a\m H.i') ?? '—' }} WIB</p></div>
        <div style="grid-column:1/-1"><span class="muted">Catatan peminjam</span><p>{{ $loan->catatan ?: '—' }}</p></div>
        @if($loan->status === 'REJECTED')
            <div style="grid-column:1/-1">
                <span class="muted">Alasan penolakan</span>
                <p>{{ $loan->alasan_penolakan ?: '—' }}</p>
            </div>
        @endif
    </div>
</section>

@if($loan->pendingCancellationRequest)
<section class="card cancellation-pending">
    <div class="section-heading"><div><h2>Permohonan pembatalan sedang ditinjau</h2><p class="muted">Pengajuan masih berstatus APPROVED dan reservasi tetap berlaku sampai Korlab mengambil keputusan.</p></div><span class="status status-warning">Menunggu Korlab</span></div>
    <p><strong>Alasan pengguna:</strong> {{ $loan->pendingCancellationRequest->reason }}</p>
    @if(auth()->user()->roles()->where('nama', 'ADMIN')->exists())
    <form method="POST" action="{{ route('loan-requests.cancellation-review', $loan) }}" class="form-stack">
        @csrf
        <div class="field"><label for="review_reason">Catatan keputusan <span class="required">*</span></label><textarea id="review_reason" name="review_reason" rows="3" minlength="5" maxlength="2000" required placeholder="Tuliskan alasan persetujuan atau penolakan agar pemohon memahami keputusan Korlab..."></textarea></div>
        <div class="actions"><button class="btn btn-primary" name="decision" value="approve" type="submit" onclick="return confirm('Setujui pembatalan dan lepaskan seluruh unit yang direservasi?')"><i class="fa-solid fa-check"></i> Setujui pembatalan</button><button class="btn btn-danger" name="decision" value="reject" type="submit" onclick="return confirm('Tolak permohonan pembatalan? Pengajuan akan tetap APPROVED.')"><i class="fa-solid fa-xmark"></i> Tolak permohonan</button></div>
    </form>
    @endif
</section>
@endif

@if($loan->cancellationRequests->isNotEmpty())
<section class="card"><h2>Riwayat permohonan pembatalan</h2><div class="activity-list">
@foreach($loan->cancellationRequests as $cancellation)
<div class="activity-item"><div><strong>{{ $cancellation->status === 'PENDING' ? 'Menunggu keputusan' : ($cancellation->status === 'APPROVED' ? 'Disetujui' : 'Ditolak') }}</strong><p class="muted">Diajukan oleh {{ $cancellation->requester?->member?->nama ?? $cancellation->requester?->username ?? 'Pengguna' }} · {{ $cancellation->created_at?->locale('id')->translatedFormat('D, j M Y \j\a\m H.i') }} WIB</p><p>Alasan: {{ $cancellation->reason }}</p>@if($cancellation->review_reason)<p class="muted">Catatan Korlab: {{ $cancellation->review_reason }}</p>@endif</div><span class="status {{ $cancellation->status === 'PENDING' ? 'status-warning' : ($cancellation->status === 'APPROVED' ? 'status-success' : 'status-danger') }}">{{ $cancellation->status }}</span></div>
@endforeach
</div></section>
@endif

<section class="card">
    <h2>Barang yang diajukan</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Barang</th><th>Jumlah</th><th>Unit dialokasikan</th></tr>
            </thead>
            <tbody>
                @forelse($loan->details as $detail)
                    <tr>
                        <td>{{ $detail->inventoryItem?->nama ?? 'Inventaris tidak ditemukan' }}</td>
                        <td>{{ $detail->jumlah }} unit</td>
                        <td>
                            @forelse($detail->allocatedUnits as $allocation)
                                <span class="status status-info">{{ $allocation->inventoryUnit?->kode_unit ?? '—' }}</span>
                            @empty
                                <span class="muted">Belum dialokasikan</span>
                            @endforelse
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="muted">Tidak ada detail barang.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>


@if($loan->user_id === auth()->id() && in_array($loan->status, ['PENDING', 'APPROVED', 'NEEDS_ADJUSTMENT'], true) && !$loan->pendingCancellationRequest)
@php($requiresCancellationApproval = in_array($loan->status, ['APPROVED', 'NEEDS_ADJUSTMENT'], true))
<section class="card cancellation-card">
    <h2>{{ $requiresCancellationApproval ? 'Ajukan pembatalan' : 'Batalkan pengajuan' }}</h2>
    @if($requiresCancellationApproval)
        <p class="muted">Pengajuan sudah diproses. Pembatalan harus dimohonkan kepada Korlab dan tidak langsung mengubah status pengajuan.</p>
    @else
        <p class="muted">Pengajuan masih menunggu persetujuan sehingga dapat dibatalkan langsung.</p>
    @endif
    <form method="POST" action="{{ route('loan-requests.cancel', $loan) }}" class="form-stack" onsubmit="return confirm('{{ $requiresCancellationApproval ? 'Kirim permohonan pembatalan kepada Korlab?' : 'Batalkan pengajuan ini?' }}')">
        @csrf
        <div class="field"><label for="alasan_pembatalan">{{ $requiresCancellationApproval ? 'Alasan permohonan pembatalan' : 'Alasan (opsional)' }} @if($requiresCancellationApproval)<span class="required">*</span>@endif</label><textarea id="alasan_pembatalan" name="alasan_pembatalan" rows="3" minlength="{{ $requiresCancellationApproval ? 5 : 0 }}" maxlength="2000" {{ $requiresCancellationApproval ? 'required' : '' }} placeholder="Jelaskan alasan pembatalan...">{{ old('alasan_pembatalan') }}</textarea>@error('alasan_pembatalan')<small class="field-error">{{ $message }}</small>@enderror</div>
        <div><button class="btn btn-danger" type="submit"><i class="fa-solid fa-ban"></i> {{ $requiresCancellationApproval ? 'Kirim permohonan pembatalan' : 'Batalkan pengajuan' }}</button></div>
    </form>
</section>
@endif

@if(auth()->user()->roles()->where('nama', 'ADMIN')->exists() && in_array($loan->status, ['APPROVED', 'NEEDS_ADJUSTMENT'], true) && !$loan->pendingCancellationRequest)
<section class="card cancellation-card"><h2>Pembatalan oleh Korlab</h2><p class="muted">Korlab dapat membatalkan pengajuan sebelum barang diserahkan. Alasan wajib dicatat dan unit yang masih direservasi akan dilepas.</p><form method="POST" action="{{ route('loan-requests.cancel-admin', $loan) }}" class="form-stack" onsubmit="return confirm('Batalkan pengajuan ini dan lepaskan seluruh unit yang masih direservasi?')">@csrf<div class="field"><label for="admin_alasan_pembatalan">Alasan pembatalan <span class="required">*</span></label><textarea id="admin_alasan_pembatalan" name="alasan_pembatalan" rows="3" minlength="5" maxlength="2000" required placeholder="Tuliskan alasan pembatalan oleh Korlab..."></textarea>@error('alasan_pembatalan')<small class="field-error">{{ $message }}</small>@enderror</div><button class="btn btn-danger" type="submit"><i class="fa-solid fa-ban"></i> Batalkan pengajuan</button></form></section>
@endif

@if($loan->status === 'BORROWED' && !$loan->returnRecord && $loan->user_id === auth()->id())
<section class="card return-request-card">
    <div class="section-heading">
        <div>
            <h2>Ajukan Pengembalian</h2>
            <p class="muted">Tentukan kapan barang akan dikembalikan. Jika lebih awal dari jadwal, sistem akan meminta konfirmasi.</p>
        </div>
        <span class="status status-info">Dapat diajukan</span>
    </div>

    <div class="return-sop-note"><strong><i class="fa-solid fa-clipboard-list"></i> Sebelum mengajukan pengembalian</strong><p>Periksa kondisi dan kelengkapan barang, tentukan waktu pengembalian, lalu lampirkan foto kondisi barang (wajib). Pengembalian baru selesai setelah diperiksa dan diverifikasi Korlab.</p><a href="{{ route('sop') }}#sop-pengembalian" target="_blank" rel="noopener">Baca SOP pengembalian <i class="fa-solid fa-arrow-up-right-from-square"></i></a></div>
    @php($defaultReturnAt = ($loan->waktu_selesai && $loan->waktu_selesai->lt(now())) ? now()->format('Y-m-d\TH:i') : $loan->waktu_selesai?->format('Y-m-d\TH:i'))

    <form method="POST" action="{{ route('return-records.store', $loan) }}" enctype="multipart/form-data" id="returnRequestForm" class="form-stack">
        @csrf
        <div class="form-grid">
            <div>
                <span class="muted">Jadwal pengembalian semula</span>
                <p><strong>{{ $loan->waktu_selesai?->locale('id')->translatedFormat('D, j M Y \j\a\m H.i') }} WIB</strong></p>
            </div>
            <div class="field">
                <label for="waktu_pengembalian_diminta">Waktu pengembalian yang direncanakan <span class="required">*</span></label>
                <input type="datetime-local" id="waktu_pengembalian_diminta" name="waktu_pengembalian_diminta"
                       min="{{ now()->format('Y-m-d\TH:i') }}"
                       value="{{ old('waktu_pengembalian_diminta', $defaultReturnAt) }}" required>
                @error('waktu_pengembalian_diminta')<small class="field-error">{{ $message }}</small>@enderror
            </div>
        </div>

        <div id="earlyReturnNotice" class="early-return-notice" hidden>
            <strong><i class="fa-solid fa-circle-info"></i> Pengembalian lebih awal</strong>
            <p>Waktu yang kamu pilih lebih awal dari jadwal semula. Sistem akan mencatat tanggal dan jam yang kamu pilih sebagai waktu pengembalian yang direncanakan.</p>
            <label class="confirm-early">
                <input type="checkbox" name="konfirmasi_pengembalian_awal" value="1" @checked(old('konfirmasi_pengembalian_awal'))>
                Saya mengonfirmasi pengembalian lebih awal pada tanggal dan waktu tersebut.
            </label>
            @error('konfirmasi_pengembalian_awal')<small class="field-error">{{ $message }}</small>@enderror
        </div>

        <div class="field">
            <label for="catatan_pengguna">Catatan tambahan (opsional)</label>
            <textarea id="catatan_pengguna" name="catatan_pengguna" rows="3" maxlength="3000" placeholder="Informasi kondisi barang atau catatan untuk Korlab...">{{ old('catatan_pengguna') }}</textarea>
        </div>
        <div class="field">
            <label for="photos">Foto kondisi seluruh barang yang dikembalikan <span class="required">*</span></label>
            <input id="photos" type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple required>
            <small class="muted">Wajib melampirkan minimal 1 foto dan maksimal 10 foto. Pilih seluruh foto barang sekaligus sebelum mengirim pengajuan. Format JPG, PNG, atau WEBP; maksimal 5 MB per foto.</small>
            @error('photos')<small class="field-error">{{ $message }}</small>@enderror
            @error('photos.*')<small class="field-error">{{ $message }}</small>@enderror
        </div>
        <div>
            <button class="btn btn-primary" type="submit" onclick="return confirm('Kirim pengajuan pengembalian sesuai tanggal dan waktu yang dipilih?')">
                <i class="fa-solid fa-rotate-left"></i> Kirim pengajuan pengembalian
            </button>
        </div>
    </form>
</section>
@elseif($loan->returnRecord)
<section class="card">
    <h2>Status pengembalian</h2>
    <div class="form-grid">
        <div><span class="muted">Status</span><p><span class="status status-info">{{ str_replace('_', ' ', $loan->returnRecord->status) }}</span></p></div>
        <div><span class="muted">Waktu pengembalian yang diminta</span><p><strong>{{ $loan->returnRecord->waktu_pengembalian_diminta?->locale('id')->translatedFormat('D, j M Y \j\a\m H.i') ?? '—' }} WIB</strong></p></div>
        <div><span class="muted">Pengajuan dikirim</span><p>{{ $loan->returnRecord->waktu_pengajuan?->locale('id')->translatedFormat('D, j M Y \j\a\m H.i') ?? '—' }} WIB</p></div>
        @if($loan->returnRecord->waktu_pengembalian_diminta && $loan->returnRecord->waktu_pengembalian_diminta->lt($loan->waktu_selesai))
            <div style="grid-column:1/-1" class="early-return-notice">
                <strong>Pengembalian lebih awal dari jadwal</strong>
                <p>Jadwal semula: {{ $loan->waktu_selesai?->locale('id')->translatedFormat('D, j M Y \j\a\m H.i') }} WIB. Waktu yang diminta: {{ $loan->returnRecord->waktu_pengembalian_diminta->locale('id')->translatedFormat('D, j M Y \j\a\m H.i') }} WIB.</p>
            </div>
        @endif
    </div>
    <a class="btn btn-secondary" href="{{ route('return-records.show', $loan->returnRecord) }}">Lihat detail pengembalian</a>
</section>
@endif

@if($loan->statusHistories->isNotEmpty())
<section class="card">
    <h2>Riwayat status</h2>
    <div class="activity-list">
        @foreach($loan->statusHistories as $history)
            <div class="activity-item">
                <div>
                    <strong>{{ str_replace('_', ' ', $history->status_sesudahnya) }}</strong>
                    <p class="muted">{{ $history->changedBy?->member?->nama ?? $history->changedBy?->username ?? 'Sistem' }}</p>
                </div>
                <span class="muted">{{ ($history->waktu_perubahan ?? $history->created_at)?->locale('id')->translatedFormat('D, j M Y \j\a\m H.i') }} WIB</span>
            </div>
        @endforeach
    </div>
</section>
@endif

@if(auth()->user()->roles()->where('nama', 'ADMIN')->exists() && $loan->status === 'APPROVED' && !$loan->pendingCancellationRequest)
<section class="card">
    <h2>Penyerahan Barang</h2>
    <p class="muted">Pengajuan sudah disetujui dan unit telah direservasi. Setelah barang benar-benar diserahkan kepada pengguna, konfirmasikan tindakan berikut.</p>
    <div class="alert alert-info" role="status">
        Status saat ini: <strong>APPROVED</strong>. Unit masih <strong>RESERVED</strong> dan belum dihitung sebagai barang yang sedang dipinjam.
    </div>
    <form method="POST" action="{{ route('loan-requests.mark-borrowed', $loan) }}"
          onsubmit="return confirm('Konfirmasi bahwa seluruh barang pada pengajuan ini sudah diserahkan kepada peminjam? Status pengajuan dan unit akan berubah menjadi BORROWED.')">
        @csrf
        <button class="btn btn-primary" type="submit">
            <i class="fa-solid fa-hand-holding"></i> Konfirmasi Penyerahan Barang
        </button>
    </form>
</section>
@endif

@if(auth()->user()->roles()->where('nama', 'ADMIN')->exists() && $loan->status === 'NEEDS_ADJUSTMENT')
<section class="card">
    <h2>Penyesuaian Alokasi Unit</h2>
    <p class="muted">Sebagian unit pada pengajuan ini dialihkan untuk kebutuhan mendadak. Pilih unit pengganti yang tersedia untuk mengembalikan status pengajuan menjadi APPROVED.</p>
    <form method="POST" action="{{ route('loan-requests.resolve-adjustment', $loan) }}" class="form-stack" onsubmit="return confirm('Simpan alokasi unit pengganti dan setujui kembali pengajuan ini?')">
        @csrf
        @forelse($loan->details as $detail)
            @php($opt = $adjustmentUnitOptions->get($detail->id))
            @if($opt)
                <div style="padding:12px;border:1px solid var(--line);border-radius:10px">
                    <strong>{{ $detail->inventoryItem?->nama ?? 'Barang' }}</strong>
                    <span class="muted" style="display:block;margin:4px 0 8px">Membutuhkan tepat {{ $opt['shortage'] }} unit pengganti.</span>
                    @forelse($opt['units'] as $unit)
                        <label style="display:flex;align-items:center;gap:8px;margin:4px 0">
                            <input type="checkbox" name="allocations[{{ $detail->id }}][]" value="{{ $unit->id }}" @checked(in_array($unit->id, old("allocations.{$detail->id}", [])))>
                            <span><strong>{{ $unit->kode_unit }}</strong> · Kondisi {{ str_replace('_', ' ', $unit->kondisi) }}</span>
                        </label>
                    @empty
                        <p class="muted" style="margin:0">Belum ada unit tersedia untuk jenis barang ini.</p>
                    @endforelse
                </div>
            @endif
        @empty
            <p class="muted">Tidak ada detail barang.</p>
        @endforelse
        @if($adjustmentUnitOptions->isNotEmpty())
            <div>
                <button class="btn btn-primary" type="submit"><i class="fa-solid fa-check"></i> Selesaikan penyesuaian</button>
            </div>
        @endif
    </form>
</section>
@endif

@if(auth()->user()->roles()->where('nama', 'ADMIN')->exists() && $loan->status === 'PENDING')
<section class="card">
    <h2>Tindakan Korlab</h2>
    <p class="muted">Periksa ketersediaan dan detail barang sebelum mengambil keputusan.</p>

    <div class="actions" style="align-items:flex-start;flex-wrap:wrap">
        <form method="POST" action="{{ route('loan-requests.approve', $loan) }}" class="form-stack" style="width:100%"
              onsubmit="return confirm('Setujui pengajuan ini?')">
            @csrf
            @if($urgentOverrideOptions->isNotEmpty())
                <div style="padding:12px;border:1px solid #f0b44d;border-radius:10px;background:var(--warning-soft)">
                    <strong>Pengalihan unit RESERVED (Khusus URGENT)</strong>
                    <p class="muted" style="margin:4px 0 10px">Unit tersedia saat ini tidak mencukupi. Pilih unit yang sedang direservasi pada pengajuan terjadwal untuk dialihkan.</p>
                    @foreach($loan->details as $detail)
                        @php($overrideOpt = $urgentOverrideOptions->get($detail->id))
                        @if($overrideOpt)
                            <div style="margin-bottom:10px">
                                <strong>{{ $detail->inventoryItem?->nama }} — pilih tepat {{ $overrideOpt['shortage'] }} unit RESERVED (tersedia {{ $overrideOpt['available'] }} dari {{ $detail->jumlah }})</strong>
                                @forelse($overrideOpt['units'] as $reservedUnit)
                                    @php($holderLoan = $reservedUnit->loanDetailUnits->first()?->loanDetail?->loanRequest)
                                    <label style="display:flex;align-items:center;gap:8px;margin:4px 0">
                                        <input type="checkbox" name="override_unit_ids[]" value="{{ $reservedUnit->id }}" @checked(in_array($reservedUnit->id, old('override_unit_ids', [])))>
                                        <span><strong>{{ $reservedUnit->kode_unit }}</strong> @if($holderLoan)(saat ini di {{ $holderLoan->kode_pengajuan }} · {{ $holderLoan->user?->member?->nama ?? $holderLoan->user?->username }})@endif</span>
                                    </label>
                                @empty
                                    <p class="muted" style="margin:4px 0 0">Tidak ada unit RESERVED yang dapat dialihkan.</p>
                                @endforelse
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif
            <div>
                <button class="btn btn-primary" type="submit">
                    <i class="fa-solid fa-check"></i> Setujui pengajuan
                </button>
            </div>
        </form>
    </div>

    <form method="POST" action="{{ route('loan-requests.cancel-admin', $loan) }}" class="form-stack" style="margin-top:18px" onsubmit="return confirm('Batalkan pengajuan PENDING ini?')">
        @csrf
        <div class="field"><label for="admin_cancel_pending_reason">Alasan pembatalan oleh Korlab <span class="required">*</span></label><textarea id="admin_cancel_pending_reason" name="alasan_pembatalan" rows="3" minlength="5" maxlength="2000" required placeholder="Tuliskan alasan pembatalan..."></textarea></div>
        <button class="btn btn-danger" type="submit"><i class="fa-solid fa-ban"></i> Batalkan pengajuan</button>
    </form>

    <form method="POST" action="{{ route('loan-requests.reject', $loan) }}" class="form-stack"
          style="margin-top:18px"
          onsubmit="return confirm('Tolak pengajuan ini dengan alasan yang sudah diisi?')">
        @csrf
        <div class="field">
            <label for="alasan_penolakan">Alasan penolakan <span class="required">*</span></label>
            <textarea id="alasan_penolakan" name="alasan_penolakan" rows="4" minlength="5" maxlength="2000"
                      required placeholder="Tuliskan alasan penolakan secara jelas...">{{ old('alasan_penolakan') }}</textarea>
            @error('alasan_penolakan')
                <small class="field-error">{{ $message }}</small>
            @else
                <small class="muted">Wajib diisi, minimal 5 karakter. Alasan akan ditampilkan kepada pemohon.</small>
            @enderror
        </div>
        <div>
            <button class="btn btn-danger" type="submit">
                <i class="fa-solid fa-xmark"></i> Tolak pengajuan
            </button>
        </div>
    </form>
</section>
@endif

<section class="card">
    <h2>Komentar &amp; Koordinasi</h2>
    <div class="activity-list" style="margin-bottom:14px">
        @forelse($loan->comments as $comment)
            <div class="activity-item">
                <div>
                    <strong>{{ $comment->user?->member?->nama ?? $comment->user?->username ?? 'Pengguna' }}</strong>
                    <p style="white-space:pre-line">{{ $comment->isi }}</p>
                </div>
                <span class="muted">{{ $comment->created_at?->locale('id')->translatedFormat('D, j M Y \j\a\m H.i') }} WIB</span>
            </div>
        @empty
            <p class="muted">Belum ada komentar pada pengajuan ini.</p>
        @endforelse
    </div>
    <form method="POST" action="{{ route('loan-requests.comments.store', $loan) }}" class="form-stack">
        @csrf
        <div class="field">
            <label for="comment_isi">Tambahkan komentar</label>
            <textarea id="comment_isi" name="isi" rows="3" maxlength="5000" required placeholder="Tulis catatan atau koordinasi terkait pengajuan ini...">{{ old('isi') }}</textarea>
            @error('isi')<small class="field-error">{{ $message }}</small>@enderror
        </div>
        <div>
            <button class="btn btn-secondary" type="submit"><i class="fa-regular fa-comment-dots"></i> Kirim komentar</button>
        </div>
    </form>
</section>

<style>
    .section-heading{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;margin-bottom:18px}
    .section-heading h2{margin:0 0 4px}
    .section-heading p{margin:0}
    .form-stack{display:flex;flex-direction:column;gap:12px}
    .field-error{display:block;color:#b42318;font-weight:600;margin-top:6px}
    .required{color:#b42318}
    .activity-list{display:flex;flex-direction:column;gap:12px}
    .activity-item{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;padding:10px 0;border-bottom:1px solid var(--line)}
    .activity-item:last-child{border-bottom:0}
    .activity-item p{margin:4px 0 0}
    @media(max-width:640px){.section-heading,.activity-item{flex-direction:column}}
.cancellation-card{border-color:#efc5c5}.cancellation-pending{border-color:#e9c77c;background:linear-gradient(135deg,var(--surface),var(--surface-2))}.return-sop-note{padding:13px 15px;border:1px solid var(--line);border-radius:12px;background:var(--surface-2);margin:12px 0}.return-sop-note p{margin:5px 0;font-size:12px;color:var(--muted)}.return-sop-note a{font-size:12px;font-weight:700}.early-return-notice{padding:14px 16px;border:1px solid #f0b44d;background:#fff8e6;border-radius:12px;color:#854d0e}
    .early-return-notice p{margin:6px 0 10px}
    .confirm-early{display:flex;align-items:flex-start;gap:8px;font-weight:600}
    .confirm-early input{margin-top:3px}
    .return-request-card{border-color:#b8d8f3}
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('waktu_pengembalian_diminta');
    const notice = document.getElementById('earlyReturnNotice');
    const checkbox = notice?.querySelector('input[name="konfirmasi_pengembalian_awal"]');
    const scheduled = @json($loan->waktu_selesai?->format('Y-m-d\\TH:i'));
    const isOverdue = @json($loan->waktu_selesai?->lt(now()) ?? false);
    if (!input || !notice || !scheduled) return;
    const updateEarlyReturnNotice = () => {
        const early = !isOverdue && input.value !== '' && input.value < scheduled;
        notice.hidden = !early;
        if (checkbox) {
            checkbox.required = early;
            if (!early) checkbox.checked = false;
        }
    };
    input.addEventListener('input', updateEarlyReturnNotice);
    input.addEventListener('change', updateEarlyReturnNotice);
    updateEarlyReturnNotice();
});
</script>
@endsection
