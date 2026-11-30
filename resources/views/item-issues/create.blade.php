@extends('layouts.app')
@section('title', 'Laporkan Masalah Barang')
@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">PELAPORAN INVENTARIS</div>
        <h1>Laporkan masalah barang</h1>
        <p class="muted">Jelaskan kondisi atau kendala barang agar pengurus dapat menindaklanjutinya.</p>
    </div>
    <a class="btn btn-secondary" href="{{ route('item-issues.index') }}"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Kembali ke laporan</a>
</div>
<form class="panel issue-create-form" method="POST" action="{{ route('item-issues.store') }}">
    @csrf
    <div class="issue-form-intro">
        <span class="issue-form-icon"><i class="fa-solid fa-screwdriver-wrench" aria-hidden="true"></i></span>
        <div><h2>Informasi masalah</h2><p class="muted">Kolom bertanda * wajib diisi.</p></div>
    </div>
    <div class="form-grid">
        <div class="field">
            <label for="inventory_item_id">Jenis barang <span aria-hidden="true">*</span></label>
            <select id="inventory_item_id" name="inventory_item_id" required aria-describedby="item-help item-error">
                <option value="">Pilih jenis barang</option>
                @foreach($items as $item)
                    <option value="{{ $item->id }}" @selected(old('inventory_item_id') == $item->id)>{{ $item->kode_item }} · {{ $item->nama }}</option>
                @endforeach
            </select>
            <small id="item-help" class="muted">Pilih barang yang mengalami masalah.</small>
            @error('inventory_item_id')<small id="item-error" class="field-error">{{ $message }}</small>@enderror
        </div>
        <div class="field">
            <label for="inventory_unit_id">Unit fisik <span class="muted">(opsional)</span></label>
            <select id="inventory_unit_id" name="inventory_unit_id" aria-describedby="unit-help unit-error">
                <option value="">Tidak spesifik / semua unit</option>
                @foreach($units as $unit)
                    <option value="{{ $unit->id }}" data-inventory-item="{{ $unit->inventory_item_id }}" @selected(old('inventory_unit_id') == $unit->id)>{{ $unit->kode_unit }} · {{ $unit->inventoryItem?->nama }}</option>
                @endforeach
            </select>
            <small id="unit-help" class="muted">Daftar unit menyesuaikan jenis barang yang dipilih.</small>
            @error('inventory_unit_id')<small id="unit-error" class="field-error">{{ $message }}</small>@enderror
        </div>
        <div class="field full">
            <label for="judul">Judul masalah <span aria-hidden="true">*</span></label>
            <input id="judul" name="judul" value="{{ old('judul') }}" maxlength="160" required placeholder="Contoh: Kabel daya terkelupas" aria-describedby="title-error">
            @error('judul')<small id="title-error" class="field-error">{{ $message }}</small>@enderror
        </div>
        <div class="field full">
            <label for="deskripsi">Deskripsi masalah <span aria-hidden="true">*</span></label>
            <textarea id="deskripsi" name="deskripsi" rows="5" maxlength="3000" required placeholder="Ceritakan gejala, lokasi, dan kapan masalah ditemukan..." aria-describedby="description-help description-error">{{ old('deskripsi') }}</textarea>
            <small id="description-help" class="muted">Jangan sertakan informasi pribadi. Maksimal 3.000 karakter.</small>
            @error('deskripsi')<small id="description-error" class="field-error">{{ $message }}</small>@enderror
        </div>
    </div>
    <div class="issue-form-actions">
        <a class="btn btn-ghost" href="{{ route('item-issues.index') }}">Batal</a>
        <button class="btn btn-primary" type="submit"><i class="fa-solid fa-paper-plane" aria-hidden="true"></i> Kirim laporan</button>
    </div>
</form>
@endsection
@push('styles')
<style>
.issue-create-form{max-width:860px;margin-inline:auto}
.issue-form-intro{display:flex;align-items:center;gap:12px;margin-bottom:20px;padding-bottom:16px;border-bottom:1px solid var(--line)}
.issue-form-icon{display:grid;place-items:center;width:42px;height:42px;border-radius:12px;background:var(--blue-soft);color:var(--navy);font-size:17px}
.issue-form-intro h2{margin:0;font-size:17px}
.issue-form-intro p{margin:3px 0 0;font-size:12px}
.issue-create-form .field label span[aria-hidden]{color:var(--danger)}
.issue-create-form .field .field-error{color:var(--danger);font-size:11px}
.issue-form-actions{display:flex;justify-content:flex-end;gap:8px;margin-top:20px;padding-top:16px;border-top:1px solid var(--line)}
@media(max-width:600px){.page-heading{align-items:flex-start;flex-direction:column}.issue-form-actions{flex-direction:column-reverse}.issue-form-actions .btn{width:100%}}
</style>
@endpush
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded',()=>{
    const itemSelect=document.getElementById('inventory_item_id');
    const unitSelect=document.getElementById('inventory_unit_id');
    if(!itemSelect||!unitSelect)return;
    const filterUnits=()=>{
        Array.from(unitSelect.options).forEach(option=>{
            if(!option.value)return;
            const matches=option.dataset.inventoryItem===itemSelect.value;
            option.hidden=!matches;
            option.disabled=!matches;
            if(!matches&&option.selected)unitSelect.value='';
        });
    };
    itemSelect.addEventListener('change',filterUnits);
    filterUnits();
});
</script>
@endpush
