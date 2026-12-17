@extends('layouts.app')
@section('title', 'Daftar Inventaris')
@section('content')
<div class="page-heading">
    <div><div class="eyebrow">ASSET DIRECTORY</div><h1>Daftar inventaris</h1><p class="muted">Jelajahi jenis barang dan pantau ketersediaan unit fisik ENT.</p></div>
    @if($canManage)<div class="actions"><a class="btn btn-secondary" href="{{ route('reports.index') }}"><i class="fa-solid fa-file-export"></i> Laporan</a><a class="btn btn-secondary" href="{{ route('inventory-items.import') }}"><i class="fa-solid fa-file-import"></i> Import CSV</a><a class="btn btn-primary" href="{{ route('inventory-items.create') }}"><i class="fa-solid fa-plus"></i> Tambah inventaris</a></div>@endif
</div>
@if(auth()->user()->roles()->where('nama', 'USER')->exists())
    @include('partials.checkout-steps', ['currentStep' => 1])
@endif
<section class="panel">
    <div class="table-tools"><div><h2>Inventaris terdaftar</h2><p class="muted" style="font-size:12px;margin:4px 0 0">{{ $items->total() }} jenis inventaris ditemukan</p></div>
        <form method="GET" data-live-filter class="actions inventory-filters"><div class="search-field"><i class="fa-solid fa-magnifying-glass"></i><input name="q" value="{{ request('q') }}" placeholder="Cari kode atau nama..."></div>
            <select name="kategori" data-searchable-select data-search-placeholder="Cari kategori..." aria-label="Filter kategori" style="width:auto;min-width:145px"><option value="">Semua kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(request('kategori')==$category->id)>{{ $category->nama }}</option>@endforeach</select>
            @if($isManager)<select name="status" data-searchable-select data-search-placeholder="Cari status..." aria-label="Filter status" style="width:auto"><option value="">Semua status</option><option value="ACTIVE" @selected(request('status')==='ACTIVE')>Aktif</option><option value="INACTIVE" @selected(request('status')==='INACTIVE')>Nonaktif</option></select>@endif
            <button class="btn btn-primary btn-sm" type="submit"><i class="fa-solid fa-filter"></i> Filter</button><a class="btn btn-ghost btn-sm" href="{{ route('inventory-items.index') }}">Reset</a>
        </form>
    </div>
    @if($canManage)
    <form method="POST" action="{{ route('inventory-items.bulk-deactivate') }}" data-confirm="Nonaktifkan semua jenis inventaris yang dipilih? Unit yang sedang direservasi atau dipinjam akan membatalkan seluruh proses.">@csrf
    <div class="table-tools"><span class="muted" style="font-size:12px"><strong id="bulkCount">0</strong> dipilih</span><button class="btn btn-danger btn-sm" type="submit" id="bulkDeactivateButton" disabled><i class="fa-solid fa-box-archive"></i> Nonaktifkan terpilih</button></div>
    @endif
    @php
        $resolveCategoryIcon = static function (?string $categoryName): string {
            $name = mb_strtolower((string) $categoryName);

            return match (true) {
                str_contains($name, 'kamera') || str_contains($name, 'camera') => 'fa-camera',
                str_contains($name, 'lensa') || str_contains($name, 'lens') => 'fa-circle-dot',
                str_contains($name, 'audio') || str_contains($name, 'recorder') || str_contains($name, 'mikrofon') => 'fa-microphone-lines',
                str_contains($name, 'baterai') || str_contains($name, 'charger') => 'fa-battery-three-quarters',
                str_contains($name, 'lighting') || str_contains($name, 'lampu') || str_contains($name, 'flash') => 'fa-lightbulb',
                str_contains($name, 'media') || str_contains($name, 'penyimpanan') || str_contains($name, 'memori') => 'fa-sd-card',
                str_contains($name, 'rigging') || str_contains($name, 'stabilizer') || str_contains($name, 'gimbal') => 'fa-video',
                str_contains($name, 'pakaian') || str_contains($name, 'seragam') || str_contains($name, 'rompi') => 'fa-shirt',
                str_contains($name, 'tripod') || str_contains($name, 'penyangga') => 'fa-compass-drafting',
                default => 'fa-box-open',
            };
        };
    @endphp
    <div class="inventory-grid">
    @forelse($items as $item)
        @php
            $available = (int) $item->available_units;
            $categoryName = $item->category?->nama ?? 'Tanpa kategori';
            $categoryIcon = $resolveCategoryIcon($item->category?->nama);
            $stockClass = $available >= 2 ? 'is-available' : ($available === 1 ? 'is-low' : 'is-empty');
            $stockLabel = $available >= 2 ? "{$available} tersedia" : ($available === 1 ? 'Sisa 1' : 'Habis');
        @endphp
        <article class="inventory-card">
            <div class="inventory-photo {{ $item->foto_path ? '' : 'is-empty' }}">
                <span class="inventory-stock-pill {{ $stockClass }}">{{ $stockLabel }}</span>
                <a class="inventory-photo-link" href="{{ route('inventory-items.show', $item) }}" aria-label="Lihat detail {{ $item->nama }}">
                    @if($item->foto_path)
                        <img src="{{ asset('storage/'.$item->foto_path) }}?v={{ sha1($item->foto_path) }}" alt="Foto {{ $item->nama }}" loading="lazy">
                    @else
                        <div class="inventory-photo-placeholder">
                            <span class="inventory-placeholder-icon"><i class="fa-solid {{ $categoryIcon }}" aria-hidden="true"></i></span>
                        </div>
                    @endif
                </a>
            </div>
            <div class="inventory-card-content">
                <div class="inventory-card-top">
                    <span class="inventory-category-chip">{{ $categoryName }}</span>
                    <div class="inventory-card-meta-right">
                        @if($item->status !== 'ACTIVE')
                            <span class="status status-danger">Nonaktif</span>
                        @endif
                        @if($canManage)
                            <label class="bulk-check"><input class="bulk-row" type="checkbox" name="ids[]" value="{{ $item->id }}" data-count-selection="#bulkCount" data-selector=".bulk-row" aria-label="Pilih {{ $item->nama }}" @disabled($item->status !== 'ACTIVE')></label>
                        @endif
                    </div>
                </div>
                <h3 class="inventory-card-name">
                    <a href="{{ route('inventory-items.show', $item) }}">{{ $item->nama }}</a>
                </h3>
                <span class="inventory-code">{{ $item->kode_item }}</span>
                @if($item->deskripsi)
                    <p class="inventory-description">{{ $item->deskripsi }}</p>
                @else
                    <p class="inventory-description is-muted">Belum ada deskripsi.</p>
                @endif
                <div class="inventory-card-footer">
                    <div class="inventory-card-actions">
                        @if(auth()->user()->roles()->where('nama', 'USER')->exists())
                            <form method="POST" action="{{ route('loan-cart.add', $item) }}" class="quick-add-form" data-quick-add>
                                @csrf
                                <input type="hidden" name="jumlah" value="1">
                                <button class="btn {{ $available > 0 && $item->status === 'ACTIVE' ? 'btn-primary' : 'btn-secondary' }} btn-sm" type="submit" @disabled($available < 1 || $item->status !== 'ACTIVE')>
                                    <i class="fa-solid {{ $available > 0 && $item->status === 'ACTIVE' ? 'fa-cart-plus' : 'fa-ban' }}" aria-hidden="true"></i>
                                    {{ $item->status !== 'ACTIVE' ? 'Nonaktif' : ($available < 1 ? 'Habis' : 'Tambah') }}
                                </button>
                            </form>
                            <a class="btn btn-ghost btn-sm" href="{{ route('inventory-items.show', $item) }}" data-item-detail-url="{{ route('inventory-items.quick-view', $item) }}">Detail</a>
                        @else
                            <a class="btn btn-ghost btn-sm inventory-detail-fill" href="{{ route('inventory-items.show', $item) }}" data-item-detail-url="{{ route('inventory-items.quick-view', $item) }}">Detail</a>
                            @if($canManage)
                                <a class="btn btn-secondary btn-sm" href="{{ route('inventory-items.edit', $item) }}" title="Edit inventaris" aria-label="Edit {{ $item->nama }}"><i class="fa-solid fa-pen"></i></a>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </article>
    @empty
        <div class="empty-state inventory-empty-state"><i class="fa-solid fa-box-open"></i><strong>Inventaris tidak ditemukan</strong><span>Coba ubah kata kunci atau reset filter.</span></div>
    @endforelse
    </div>
    @if($canManage)</form>@endif
    <div class="pagination">{{ $items->onEachSide(1)->links() }}</div>
</section>
<dialog class="inventory-detail-dialog" id="inventoryDetailDialog" aria-label="Detail inventaris">
    <div class="inventory-detail-content" id="inventoryDetailContent" aria-live="polite"></div>
</dialog>
<div class="toast-stack" id="inventoryToast" aria-live="polite"></div>
@endsection
@push('head')
<style>
.inventory-filters{justify-content:flex-end}
.inventory-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:18px}
.inventory-grid>.inventory-empty-state{grid-column:1/-1;min-height:180px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px}
.inventory-grid>.inventory-empty-state i{margin-bottom:0}
.inventory-grid>.inventory-empty-state span{max-width:48ch}
.inventory-card{height:100%;padding:0;overflow:hidden;display:flex;flex-direction:column;min-width:0;background:var(--surface);border:1px solid var(--line);border-radius:14px;box-shadow:0 4px 16px rgba(24,53,77,.06);transition:transform .16s ease,box-shadow .16s ease,border-color .16s ease}
.inventory-card:hover{transform:translateY(-3px);border-color:color-mix(in srgb,var(--teal),var(--line) 45%);box-shadow:0 12px 26px rgba(24,53,77,.12)}
.inventory-card:focus-within{border-color:var(--teal);box-shadow:0 0 0 3px color-mix(in srgb,var(--teal),transparent 80%)}
.inventory-photo{position:relative;aspect-ratio:4/3;margin:0;overflow:hidden;background:var(--surface-2)}
.inventory-photo-link{display:block;width:100%;height:100%}
.inventory-photo img{display:block;width:100%;height:100%;object-fit:cover;transition:transform .28s ease}
.inventory-card:hover .inventory-photo img{transform:scale(1.03)}
.inventory-photo.is-empty{aspect-ratio:auto;height:112px;background:linear-gradient(145deg,var(--surface-2),color-mix(in srgb,var(--blue-soft),var(--teal-soft) 50%))}
.inventory-photo-placeholder{height:100%;display:flex;align-items:center;justify-content:center}
.inventory-placeholder-icon{width:48px;height:48px;display:grid;place-items:center;border:1px solid color-mix(in srgb,var(--teal),transparent 72%);border-radius:14px;background:var(--surface);color:var(--teal);font-size:20px;box-shadow:0 4px 12px rgba(24,53,77,.06)}
.inventory-stock-pill{position:absolute;top:10px;left:10px;z-index:2;display:inline-flex;align-items:center;padding:4px 10px;border-radius:999px;font-size:12px;font-weight:750;line-height:1.25;border:1px solid transparent;box-shadow:0 2px 8px rgba(15,23,42,.12);pointer-events:none}
.inventory-stock-pill.is-available{background:var(--success-soft);color:var(--success);border-color:color-mix(in srgb,var(--success),transparent 70%)}
.inventory-stock-pill.is-low{background:var(--warning-soft);color:var(--warning);border-color:color-mix(in srgb,var(--warning),transparent 65%)}
.inventory-stock-pill.is-empty{background:var(--surface-2);color:var(--muted);border-color:var(--line)}
.inventory-card-content{flex:1;display:flex;flex-direction:column;padding:15px}
.inventory-card-top{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:8px}
.inventory-category-chip{display:inline-flex;align-items:center;max-width:100%;padding:3px 9px;border-radius:999px;background:var(--blue-soft);color:var(--navy);font-size:12px;font-weight:700;line-height:1.3}
html[data-theme="dark"] .inventory-category-chip{color:#9DD7DB}
.inventory-card-meta-right{display:flex;align-items:center;gap:6px;flex:none}
.bulk-check{padding:2px;display:inline-flex;align-items:center}
.inventory-card-name{margin:0 0 4px;font-size:17px;font-weight:800;line-height:1.3;letter-spacing:-.02em;color:var(--text)}
.inventory-card-name a{color:var(--text);display:block}
.inventory-card-name a:hover{color:var(--teal)}
.inventory-code{display:block;font-family:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,"Liberation Mono",monospace;font-size:12px;font-weight:600;letter-spacing:.03em;color:var(--muted);margin-bottom:8px}
.inventory-description{display:-webkit-box;-webkit-box-orient:vertical;-webkit-line-clamp:2;overflow:hidden;min-height:36px;margin:0 0 14px;color:var(--muted);font-size:12px;line-height:1.5}
.inventory-description.is-muted{opacity:.8}
.inventory-card-footer{margin-top:auto;padding-top:12px;border-top:1px solid var(--line)}
.inventory-card-actions{display:flex;align-items:center;gap:8px}
.inventory-card-actions .btn{min-height:38px;font-size:13px}
.quick-add-form{flex:1;min-width:0;margin:0}
.quick-add-form .btn{width:100%}
.inventory-detail-fill{flex:1}
.inventory-detail-dialog{width:min(760px,calc(100vw - 28px));max-height:calc(100dvh - 28px);padding:0;border:1px solid var(--line);border-radius:18px;background:var(--surface);color:var(--text);box-shadow:0 24px 80px rgba(0,0,0,.3)}
.inventory-detail-dialog::backdrop{background:rgba(5,15,28,.62);backdrop-filter:blur(3px)}
.inventory-detail-content{padding:22px}
.inventory-detail-loading{min-height:180px;display:grid;place-items:center;color:var(--muted)}
.quick-view-heading{display:flex;align-items:flex-start;justify-content:space-between;gap:14px;margin-bottom:18px}
.quick-view-heading h2{margin:5px 0 0;font-size:23px}
.quick-view-body{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.2fr);gap:20px}
.quick-view-photo{width:100%;height:300px;object-fit:cover;border-radius:13px;background:var(--surface-2)}
.quick-view-photo-placeholder{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:9px;color:var(--muted)}
.quick-view-photo-placeholder i{font-size:38px;color:var(--teal)}
.quick-view-description{font-size:13px;line-height:1.65;color:var(--muted);margin:14px 0}
.quick-view-meta{margin:0 0 18px}
.quick-view-meta div{display:flex;justify-content:space-between;gap:12px;padding:9px 0;border-bottom:1px solid var(--line)}
.quick-view-meta dt{font-size:12px;color:var(--muted)}
.quick-view-meta dd{margin:0;font-size:12px;font-weight:700;text-align:right}
.inventory-counts{display:grid;grid-template-columns:repeat(3,1fr);background:var(--surface-2);border:1px solid var(--line);border-radius:10px;padding:12px 6px}
.inventory-counts>div{text-align:center;display:grid;gap:2px;border-right:1px solid var(--line)}
.inventory-counts>div:last-child{border:0}
.inventory-counts strong{font-size:22px;line-height:1.2}
.inventory-counts span{font-size:12px;color:var(--muted)}
.inventory-counts .available strong{color:var(--success)}
.inventory-counts .borrowed strong{color:var(--warning)}
@media(max-width:650px){
    .inventory-grid{gap:14px}
    .inventory-filters{width:100%}
    .inventory-filters .search-field{min-width:100%}
    .inventory-photo.is-empty{height:98px}
    .inventory-detail-content{padding:16px}
    .quick-view-body{grid-template-columns:1fr}
    .quick-view-photo{height:210px}
    .quick-view-heading h2{font-size:20px}
}
@media(prefers-reduced-motion:reduce){
    .inventory-card,.inventory-photo img{transition:none}
    .inventory-card:hover{transform:none}
    .inventory-card:hover .inventory-photo img{transform:none}
}
</style>
@endpush
@push('scripts')
<script>
const detailDialog=document.getElementById('inventoryDetailDialog');
const detailContent=document.getElementById('inventoryDetailContent');
document.querySelectorAll('[data-item-detail-url]').forEach(link=>link.addEventListener('click',async event=>{
    event.preventDefault();
    detailDialog.showModal();
    detailContent.innerHTML='<div class="inventory-detail-loading" role="status">Memuat detail inventaris...</div>';
    try{
        const response=await fetch(link.dataset.itemDetailUrl,{headers:{'Accept':'text/html','X-Requested-With':'XMLHttpRequest'}});
        if(!response.ok)throw new Error('Detail inventaris tidak dapat dimuat.');
        detailContent.innerHTML=await response.text();
    }catch(error){
        detailContent.innerHTML='<div class="empty-state"><i class="fa-solid fa-triangle-exclamation"></i><strong>Detail tidak dapat dimuat</strong><span></span><a class="btn btn-secondary btn-sm" href="'+link.href+'">Buka halaman detail</a></div>';
        detailContent.querySelector('.empty-state span').textContent=error.message;
    }
}));
detailDialog?.addEventListener('click',event=>{if(event.target===detailDialog)detailDialog.close()});
detailDialog?.addEventListener('click',event=>{if(event.target.closest('[data-close-detail]'))detailDialog.close()});
document.querySelectorAll('[data-quick-add]').forEach(form=>form.addEventListener('submit',async event=>{event.preventDefault();const button=form.querySelector('button');const original=button.innerHTML;button.disabled=true;button.innerHTML='<i class="fa-solid fa-spinner fa-spin"></i>';
try{const response=await fetch(form.action,{method:'POST',body:new FormData(form),headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content}});const result=await response.json();if(!response.ok)throw new Error(result.message||'Barang tidak dapat ditambahkan.');window.updateFloatingCart?.(result.cart_count);const toast=document.createElement('div');toast.className='alert';toast.textContent=`${result.message} Total keranjang: ${result.cart_count} unit.`;document.getElementById('inventoryToast').appendChild(toast);setTimeout(()=>toast.remove(),4000);}catch(error){const toast=document.createElement('div');toast.className='alert error';toast.textContent=error.message;document.getElementById('inventoryToast').appendChild(toast);setTimeout(()=>toast.remove(),5000);}finally{button.disabled=false;button.innerHTML=original;}}));
</script>
@endpush
