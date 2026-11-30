<article class="inventory-quick-view">
    <header class="quick-view-heading">
        <div>
            <span class="eyebrow">{{ $item->category?->nama ?? 'Tanpa kategori' }} · {{ $item->kode_item }}</span>
            <h2 id="inventoryQuickViewTitle">{{ $item->nama }}</h2>
        </div>
        <button class="icon-button" type="button" data-close-detail aria-label="Tutup detail">
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>
    </header>
    <div class="quick-view-body">
        @if($item->foto_path)
            <img class="quick-view-photo" src="{{ asset('storage/'.$item->foto_path) }}?v={{ sha1($item->foto_path) }}" alt="Foto {{ $item->nama }}">
        @else
            <div class="quick-view-photo quick-view-photo-placeholder">
                <i class="fa-solid fa-box-open" aria-hidden="true"></i>
                <span>Foto belum tersedia</span>
            </div>
        @endif
        <div class="quick-view-info">
            <div class="inventory-counts">
                <div><strong>{{ $item->total_units }}</strong><span>Total unit</span></div>
                <div class="available"><strong>{{ $item->available_units }}</strong><span>Tersedia</span></div>
                <div class="borrowed"><strong>{{ $item->borrowed_units }}</strong><span>Dipinjam</span></div>
            </div>
            <p class="quick-view-description">{{ $item->deskripsi ?: 'Belum ada deskripsi tambahan untuk jenis inventaris ini.' }}</p>
            <dl class="quick-view-meta">
                <div><dt>Kode barang</dt><dd>{{ $item->kode_item }}</dd></div>
                <div><dt>Kategori</dt><dd>{{ $item->category?->nama ?? '—' }}</dd></div>
                <div><dt>Status</dt><dd>{{ $item->status === 'ACTIVE' ? 'Aktif' : 'Nonaktif' }}</dd></div>
            </dl>
            <div class="actions">
                <a class="btn btn-primary" href="{{ route('inventory-items.show', $item) }}">Jadwal & detail unit</a>
                <button class="btn btn-secondary" type="button" data-close-detail>Tutup</button>
            </div>
        </div>
    </div>
</article>
