
<div class="form-grid">
    <div class="field">
        @if(isset($item))
            <label for="item-code-readonly">Kode barang</label>
            <input
                id="item-code-readonly"
                type="text"
                value="{{ $item->kode_item }}"
                readonly
                disabled
                aria-disabled="true"
                tabindex="-1"
                style="background:var(--surface-2);color:var(--muted);cursor:not-allowed;"
            >
            <small>Kode barang bersifat permanen dan tidak dapat diubah.</small>
        @else
            <label for="item-code-suffix">Kode barang</label>
            <div class="code-prefix-group">
                <span class="code-prefix-addon" aria-hidden="true">ENT-</span>
                <input
                    id="item-code-suffix"
                    type="text"
                    name="kode_item_suffix"
                    value="{{ old('kode_item_suffix', '') }}"
                    maxlength="46"
                    placeholder="Contoh: INV-001"
                    autocomplete="off"
                    autocapitalize="characters"
                    required
                >
            </div>
            <small>Awalan <code>ENT-</code> ditambahkan otomatis. Gunakan huruf kapital, angka, <code>-</code>, atau <code>_</code>.</small>
        @endif
    </div>
    @push('styles')
    <style>
    .code-prefix-group{display:flex;align-items:stretch;width:100%}
    .code-prefix-addon{display:inline-flex;align-items:center;padding:0 12px;min-height:40px;border:1px solid var(--line);border-right:0;border-radius:9px 0 0 9px;background:var(--surface-2);color:var(--muted);font-weight:750;font-size:13px;letter-spacing:.04em;user-select:none;flex:none}
    .code-prefix-group input{border-radius:0 9px 9px 0;min-width:0;flex:1;text-transform:uppercase}
    .inventory-photo-current,.inventory-photo-preview{display:flex;align-items:center;gap:12px;margin-top:12px;padding:12px;border:1px solid var(--line);border-radius:11px;background:var(--surface-2)}
    .inventory-photo-current[hidden],.inventory-photo-preview[hidden]{display:none!important}
    .inventory-photo-current img,.inventory-photo-preview img{width:120px;height:86px;flex:none;object-fit:cover;border-radius:8px;background:var(--surface)}
    .inventory-photo-current label{display:flex;align-items:center;gap:8px;font-size:12px}
    .inventory-photo-preview-copy{display:grid;gap:3px;flex:1;min-width:0}
    .inventory-photo-preview-copy strong{font-size:12px}
    .inventory-photo-preview-copy span{overflow-wrap:anywhere;color:var(--muted);font-size:11px}
    @media(max-width:480px){.inventory-photo-current,.inventory-photo-preview{align-items:flex-start;flex-wrap:wrap}.inventory-photo-current img,.inventory-photo-preview img{width:100%;height:auto;max-height:220px;aspect-ratio:4/3}}
    </style>
    @endpush

    <div class="field">
        <label>Nama barang</label>
        <input
            type="text"
            name="nama"
            value="{{ old('nama', $item->nama ?? '') }}"
            required
        >
    </div>

    <div class="field">
        <label>Kategori</label>
        <select name="kategori_id" required>
            <option value="">Pilih kategori</option>

            @foreach ($categories as $category)
                <option
                    value="{{ $category->id }}"
                    @selected(old('kategori_id', $item->kategori_id ?? '') == $category->id)
                >
                    {{ $category->nama }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="field">
        <label>Status</label>
        <select name="status">
            <option
                value="ACTIVE"
                @selected(old('status', $item->status ?? 'ACTIVE') === 'ACTIVE')
            >
                Aktif
            </option>

            <option
                value="INACTIVE"
                @selected(old('status', $item->status ?? '') === 'INACTIVE')
            >
                Tidak aktif
            </option>
        </select>
    </div>

    <div class="field full">
        <label>Deskripsi</label>
        <textarea name="deskripsi">{{ old('deskripsi', $item->deskripsi ?? '') }}</textarea>
    </div>

    <div class="field full">
        <label for="inventory-photo">Foto barang</label>
        <input id="inventory-photo" type="file" name="foto" accept="image/jpeg,image/png,image/webp">
        <small class="muted">JPG, PNG, atau WebP · maksimal 5 MB. Pratinjau akan muncul setelah foto dipilih.</small>
        <div class="inventory-photo-current" data-current-photo @if(!isset($item) || !$item->foto_path) hidden @endif>
            @if(isset($item) && $item->foto_path)
                <img src="{{ asset('storage/'.$item->foto_path) }}?v={{ sha1($item->foto_path) }}" alt="Foto {{ $item->nama }}">
                <label><input type="checkbox" name="hapus_foto" value="1"> Hapus foto saat ini</label>
            @endif
        </div>
        <div class="inventory-photo-preview" data-photo-preview aria-live="polite" hidden>
            <img data-photo-preview-image alt="Pratinjau foto barang yang dipilih">
            <div class="inventory-photo-preview-copy">
                <strong>Pratinjau foto baru</strong>
                <span data-photo-preview-name></span>
            </div>
            <button class="btn btn-secondary btn-sm" type="button" data-clear-photo-preview>Batalkan</button>
        </div>
    </div>
</div>
@push('scripts')
<script>
(()=>{
    const codeSuffix=document.getElementById('item-code-suffix');
    if(codeSuffix){
        codeSuffix.addEventListener('input',()=>{
            const start=codeSuffix.selectionStart;
            const end=codeSuffix.selectionEnd;
            const upper=codeSuffix.value.toUpperCase();
            if(codeSuffix.value!==upper){
                codeSuffix.value=upper;
                if(start!==null&&end!==null)codeSuffix.setSelectionRange(start,end);
            }
        });
    }
})();
(()=>{
    const input=document.getElementById('inventory-photo');
    const currentPreview=document.querySelector('[data-current-photo]');
    const selectedPreview=document.querySelector('[data-photo-preview]');
    const previewImage=document.querySelector('[data-photo-preview-image]');
    const previewName=document.querySelector('[data-photo-preview-name]');
    const clearButton=document.querySelector('[data-clear-photo-preview]');
    if(!input||!selectedPreview||!previewImage||!previewName)return;

    const hasCurrentPhoto=Boolean(currentPreview?.querySelector('img'));
    let previewUrl=null;
    const clearPreview=()=>{
        if(previewUrl){URL.revokeObjectURL(previewUrl);previewUrl=null}
        selectedPreview.hidden=true;
        previewImage.removeAttribute('src');
        previewName.textContent='';
        if(currentPreview)currentPreview.hidden=!hasCurrentPhoto;
    };

    input.addEventListener('change',()=>{
        const file=input.files?.[0];
        if(!file){clearPreview();return}
        const supportedMimeTypes=['image/jpeg','image/png','image/webp'];
        const isSupportedType=file.type
            ? supportedMimeTypes.includes(file.type)
            : /\.(jpe?g|png|webp)$/i.test(file.name);
        if(!isSupportedType){clearPreview();return}

        if(previewUrl)URL.revokeObjectURL(previewUrl);
        previewUrl=URL.createObjectURL(file);
        previewImage.src=previewUrl;
        previewName.textContent=file.name;
        selectedPreview.hidden=false;
        if(currentPreview)currentPreview.hidden=true;
    });

    clearButton?.addEventListener('click',()=>{
        input.value='';
        clearPreview();
        input.focus();
    });

    window.addEventListener('pagehide',()=>{
        if(previewUrl)URL.revokeObjectURL(previewUrl);
    });
})();
</script>
@endpush
