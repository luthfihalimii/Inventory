@extends('layouts.app')
@section('title','Keranjang Peminjaman')
@section('content')
<div class="page-heading"><div><div class="eyebrow">LOAN CART</div><h1>Keranjang peminjaman</h1><p class="muted">Periksa jenis barang dan jumlah unit sebelum melanjutkan pengajuan.</p></div><a class="btn btn-secondary" href="{{ route('inventory-items.index') }}"><i class="fa-solid fa-plus"></i> Tambah barang</a></div>
@include('partials.checkout-steps', ['currentStep' => 2])
@php($totalUnits=$cart->sum())
@if($items->isEmpty())<section class="panel cart-empty-panel"><div class="cart-empty-state"><span class="cart-empty-icon"><i class="fa-solid fa-cart-shopping"></i></span><div class="cart-empty-copy"><h2>Keranjang masih kosong</h2><p>Pilih barang dari inventaris untuk memulai pengajuan.</p></div><a class="btn btn-primary" href="{{ route('inventory-items.index') }}">Lihat inventaris <i class="fa-solid fa-arrow-right"></i></a></div></section>
@else
<form method="POST" action="{{ route('loan-cart.update') }}" class="panel">@csrf @method('PUT')
<div class="cart-summary"><div><span>Jenis barang</span><strong>{{ $items->count() }}</strong></div><div><span>Total unit diminta</span><strong>{{ $totalUnits }}</strong></div></div>
<div class="cart-items">@foreach($cart as $id=>$qty)@php($item=$items->get($id))@if($item)@php($available=$item->units->where('status','AVAILABLE')->where('kondisi','!=','DAMAGED')->count())<article class="cart-item"><div class="cart-item-main"><span class="inventory-code">{{ $item->kode_item }} · {{ $item->category?->nama ?? 'Tanpa kategori' }}</span><h3>{{ $item->nama }}</h3><span class="status {{ $available>0?'status-success':'status-danger' }}">{{ $available }} unit tersedia</span></div><div class="cart-quantity"><label for="qty-{{ $id }}">Jumlah unit</label><input id="qty-{{ $id }}" type="number" name="items[{{ $id }}]" min="0" max="{{ $available }}" value="{{ $qty }}" required></div><button class="btn btn-ghost btn-sm" type="submit" form="remove-{{ $id }}"><i class="fa-regular fa-trash-can"></i> Hapus</button></article>@endif @endforeach</div>
<div class="actions cart-update"><button class="btn btn-secondary" type="submit"><i class="fa-solid fa-rotate"></i> Perbarui keranjang</button><span class="muted">Masukkan 0 untuk menghapus barang melalui pembaruan.</span></div>
</form>
<section class="panel sop-consent"><div class="panel-heading"><div><h2><i class="fa-solid fa-clipboard-check"></i> Persetujuan SOP Peminjaman</h2><p>Baca ketentuan sebelum melanjutkan ke formulir pengajuan.</p></div><span class="icon-tile"><i class="fa-solid fa-file-lines"></i></span></div><div class="sop-preview"><p>SOP mencakup ketentuan pengajuan, waktu peminjaman, persetujuan ADMIN/Korlab, penggunaan, dan pengembalian barang.</p><a href="{{ route('sop') }}" target="_blank" rel="noopener">Baca SOP Peminjaman lengkap <i class="fa-solid fa-arrow-up-right-from-square"></i></a></div><form method="POST" action="{{ route('loan-cart.accept-sop') }}" class="sop-accept-form">@csrf<label class="sop-check"><input type="checkbox" name="sop_accepted" value="1" required><span><strong>Saya telah membaca, memahami, dan menyetujui SOP Peminjaman Barang ENT.</strong><small>Persetujuan ini dicatat sebelum checkout. Jika isi keranjang berubah, persetujuan perlu dilakukan kembali.</small></span></label><button class="btn btn-primary" type="submit"><i class="fa-solid fa-arrow-right"></i> Lanjut ke Checkout</button></form></section>
@endif
@foreach($cart as $id=>$qty)<form id="remove-{{ $id }}" method="POST" action="{{ route('loan-cart.remove',$id) }}" hidden>@csrf @method('DELETE')</form>@endforeach
@push('styles')<style>.cart-summary{display:flex;gap:12px;margin-bottom:18px}.cart-summary>div{flex:1;padding:15px;background:var(--surface-2);border:1px solid var(--line);border-radius:11px}.cart-summary span,.cart-quantity label{display:block;color:var(--muted);font-size:10px}.cart-summary strong{font-size:24px}.cart-items{display:grid;gap:10px}.cart-item{display:grid;grid-template-columns:1fr 130px auto;gap:16px;align-items:center;padding:15px;border:1px solid var(--line);border-radius:12px}.cart-item h3{font-size:14px;margin:4px 0 8px}.cart-quantity input{margin-top:5px}.cart-update{margin-top:15px}.cart-update span{font-size:10px}.sop-consent{border-color:var(--teal)}.sop-preview{padding:14px;background:var(--surface-2);border-radius:10px;font-size:11px}.sop-preview p{margin:0 0 8px;color:var(--muted)}.sop-preview a{font-weight:700}.sop-accept-form{display:flex;justify-content:space-between;align-items:center;gap:18px;margin-top:16px}.sop-check{display:flex;align-items:flex-start;gap:10px;max-width:700px}.sop-check input{margin-top:3px}.sop-check strong,.sop-check small{display:block}.sop-check strong{font-size:12px}.sop-check small{font-size:10px;color:var(--muted);margin-top:4px}@media(max-width:650px){.cart-item{grid-template-columns:1fr 100px}.cart-item>button{grid-column:1/-1;justify-self:start}.sop-accept-form{align-items:stretch;flex-direction:column}.cart-summary{gap:8px}}</style>@endpush
@push('styles')
<style>
.panel.cart-empty-panel { padding: 0; }
.cart-empty-state { display: grid; grid-template-columns: 52px minmax(0,1fr) auto; align-items: center; gap: 18px; padding: 22px 24px; text-align: left; }
.cart-empty-icon { width: 48px; height: 48px; display: grid; place-items: center; border-radius: 14px; background: var(--teal-soft); color: var(--navy); font-size: 19px; }
.cart-empty-copy h2 { margin: 0 0 4px; font-size: 19px; line-height: 1.3; }
.cart-empty-copy p { margin: 0; color: var(--muted); font-size: 14px; line-height: 1.45; }
.cart-empty-state .btn { white-space: nowrap; }

@media(max-width:650px) {
    .cart-empty-state { grid-template-columns: 42px minmax(0,1fr); gap: 12px; padding: 18px; }
    .cart-empty-icon { width: 40px; height: 40px; border-radius: 12px; font-size: 16px; }
    .cart-empty-copy h2 { font-size: 17px; }
    .cart-empty-copy p { font-size: 13px; }
    .cart-empty-state .btn { grid-column: 2; justify-self: start; }
}
</style>
@endpush
@endsection
