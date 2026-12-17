<div class="form-grid">
    <div class="field full">
        <label for="unit-inventory-item">Jenis barang</label>
        <select id="unit-inventory-item" name="inventory_item_id" required>
            <option value="">Pilih barang</option>
            @foreach($items as $item)
                <option
                    value="{{ $item->id }}"
                    data-unit-prefix="{{ \App\Support\InventoryUnitCodeGenerator::prefixForItem($item->id) }}"
                    @selected(old('inventory_item_id', $unit->inventory_item_id ?? request('inventory_item_id', '')) == $item->id)
                >
                    {{ $item->nama }} ({{ $item->kode_item }})
                </option>
            @endforeach
        </select>
    </div>

    <div class="field">
        <label for="unit-code-preview">Kode unit</label>
        @if(isset($unit))
            <input
                id="unit-code-preview"
                type="text"
                value="{{ $unit->kode_unit }}"
                readonly
                disabled
                aria-disabled="true"
                tabindex="-1"
                style="background:var(--surface-2);color:var(--muted);cursor:not-allowed;"
            >
            <small>Kode unit bersifat permanen dan tidak dapat diubah.</small>
        @else
            <input
                id="unit-code-preview"
                type="text"
                value="Pilih jenis barang terlebih dahulu"
                readonly
                disabled
                aria-disabled="true"
                tabindex="-1"
                style="background:var(--surface-2);color:var(--muted);cursor:not-allowed;"
            >
            <small>Nomor urut dibuat otomatis saat unit disimpan.</small>
        @endif
    </div>

    <div class="field">
        <label for="unit-price">Harga pembelian</label>
        <input id="unit-price" type="number" min="0" step="0.01" name="harga_pembelian" value="{{ old('harga_pembelian', $unit->harga_pembelian ?? '') }}">
    </div>

    <div class="field">
        <label for="unit-purchase-date">Tanggal pembelian</label>
        <input id="unit-purchase-date" type="date" name="tanggal_pembelian" value="{{ old('tanggal_pembelian', isset($unit) && $unit->tanggal_pembelian ? $unit->tanggal_pembelian->format('Y-m-d') : '') }}">
    </div>

    <div class="field">
        <label for="unit-condition">Kondisi</label>
        <select id="unit-condition" name="kondisi" required>
            @foreach(['GOOD' => 'Baik', 'MINOR_DAMAGE' => 'Rusak ringan', 'DAMAGED' => 'Rusak'] as $value => $label)
                <option value="{{ $value }}" @selected(old('kondisi', $unit->kondisi ?? 'GOOD') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="field full">
        <label for="unit-notes">Catatan</label>
        <textarea id="unit-notes" name="catatan">{{ old('catatan', $unit->catatan ?? '') }}</textarea>
    </div>
</div>

@if(!isset($unit))
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const itemSelect = document.getElementById('unit-inventory-item');
    const codePreview = document.getElementById('unit-code-preview');
    if (!itemSelect || !codePreview) {
        return;
    }

    function updateUnitCodePreview() {
        const selected = itemSelect.options[itemSelect.selectedIndex];
        const prefix = selected ? selected.dataset.unitPrefix : '';
        codePreview.value = prefix ? `${prefix}(otomatis)` : 'Pilih jenis barang terlebih dahulu';
    }

    itemSelect.addEventListener('change', updateUnitCodePreview);
    updateUnitCodePreview();
});
</script>
@endpush
@endif
