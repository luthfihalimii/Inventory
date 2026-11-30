@php
    $statusLabels = [
        'PENDING' => 'Menunggu keputusan',
        'APPROVED' => 'Disetujui',
        'NEEDS_ADJUSTMENT' => 'Perlu penyesuaian',
        'REJECTED' => 'Ditolak',
        'BORROWED' => 'Sedang dipinjam',
        'RETURN_PENDING' => 'Menunggu pengembalian',
        'RETURN_ISSUE' => 'Perlu pemeriksaan',
        'COMPLETED' => 'Selesai',
        'CANCELLED' => 'Dibatalkan',
    ];
    $statusClass = in_array($loan->status, ['REJECTED', 'RETURN_ISSUE'], true)
        ? 'status-danger'
        : (in_array($loan->status, ['PENDING', 'NEEDS_ADJUSTMENT', 'RETURN_PENDING'], true)
            ? 'status-warning'
            : (in_array($loan->status, ['APPROVED', 'BORROWED', 'COMPLETED'], true) ? 'status-success' : 'status-info'));
@endphp
<article class="loan-quick-view">
    <header class="loan-quick-view-header">
        <div>
            <span class="eyebrow">RINGKASAN PENGAJUAN</span>
            <h2 id="loanQuickViewTitle">{{ $loan->kode_pengajuan }}</h2>
        </div>
        <button class="icon-button" type="button" data-close-loan-detail aria-label="Tutup detail pengajuan">
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>
    </header>
    <div class="loan-quick-view-status">
        <span class="status {{ $statusClass }}">{{ $loan->pendingCancellationRequest ? 'Pembatalan diajukan' : ($statusLabels[$loan->status] ?? str_replace('_', ' ', $loan->status)) }}</span>
        <span class="status {{ $loan->kategori === 'URGENT' ? 'status-warning' : 'status-info' }}">{{ $loan->kategori === 'URGENT' ? 'Mendesak' : 'Terjadwal' }}</span>
    </div>
    <dl class="loan-quick-view-meta">
        <div><dt>Pengaju</dt><dd>{{ $loan->user?->member?->nama ?? $loan->user?->username ?? '—' }}</dd></div>
        <div><dt>Mulai</dt><dd>{{ $loan->waktu_mulai?->locale('id')->translatedFormat('D, j M Y \j\a\m H.i') ?? '—' }} WIB</dd></div>
        <div><dt>Selesai</dt><dd>{{ $loan->waktu_selesai?->locale('id')->translatedFormat('D, j M Y \j\a\m H.i') ?? '—' }} WIB</dd></div>
    </dl>
    @if($loan->catatan)
        <section class="loan-quick-view-note">
            <strong>Catatan peminjam</strong>
            <p>{{ $loan->catatan }}</p>
        </section>
    @endif
    @if($loan->pendingCancellationRequest)
        <section class="loan-quick-view-note is-warning">
            <strong>Alasan pembatalan</strong>
            <p>{{ $loan->pendingCancellationRequest->reason }}</p>
        </section>
    @endif
    <section class="loan-quick-view-items">
        <div class="loan-quick-view-section-heading">
            <div><h3>Barang yang diajukan</h3><span>{{ $loan->details->count() }} jenis barang</span></div>
        </div>
        @forelse($loan->details as $detail)
            <article class="loan-quick-view-item">
                <div><strong>{{ $detail->inventoryItem?->nama ?? 'Inventaris tidak ditemukan' }}</strong><span>{{ $detail->inventoryItem?->kode_item ?? '—' }}</span></div>
                <span class="status status-info">{{ $detail->jumlah }} unit</span>
                @if($detail->allocatedUnits->isNotEmpty())
                    <div class="loan-quick-view-allocations">
                        @foreach($detail->allocatedUnits as $allocation)
                            <span>{{ $allocation->inventoryUnit?->kode_unit ?? 'Unit' }}</span>
                        @endforeach
                    </div>
                @endif
            </article>
        @empty
            <p class="muted">Belum ada detail barang pada pengajuan ini.</p>
        @endforelse
    </section>
    <footer class="loan-quick-view-footer">
        <a class="btn btn-primary" href="{{ route('loan-requests.show', $loan) }}">Buka detail &amp; tindak lanjut</a>
        <button class="btn btn-secondary" type="button" data-close-loan-detail>Tutup</button>
    </footer>
</article>
