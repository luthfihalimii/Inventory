@php
    $generationCodeYears = ['Gen 19' => 2024, 'Gen 20' => 2025, 'Gen 21' => 2026];
@endphp
<div class="form-grid">
    <div class="field">
        <label for="member-code-preview">Kode anggota</label>
        @if(isset($member))
            <input id="member-code-preview" value="{{ $member->kode }}" readonly>
            <small>Kode anggota bersifat permanen dan tidak dapat diubah.</small>
        @else
            <input id="member-code-preview" value="Pilih generasi terlebih dahulu" readonly>
            <small>Nomor urut dibuat otomatis saat anggota disimpan.</small>
        @endif
    </div>
    <div class="field"><label for="member-nrp">NRP</label><input id="member-nrp" name="nrp" value="{{ old('nrp', $member->nrp ?? '') }}" required></div>
    <div class="field"><label for="member-name">Nama lengkap</label><input id="member-name" name="nama" value="{{ old('nama', $member->nama ?? '') }}" required></div>
    <div class="field"><label for="member-division">Divisi</label><select id="member-division" name="divisi_id" required><option value="">Pilih divisi</option>@foreach($divisions as $division)<option value="{{ $division->id }}" @selected(old('divisi_id', $member->divisi_id ?? '') == $division->id)>{{ $division->nama }}</option>@endforeach</select></div>
    <div class="field"><label for="member-position">Jabatan</label><select id="member-position" name="jabatan_id"><option value="">Pilih jabatan (opsional)</option>@foreach($positions as $position)<option value="{{ $position->id }}" @selected(old('jabatan_id', $member->jabatan_id ?? '') == $position->id)>{{ $position->nama }}</option>@endforeach</select><small>Urutan jabatan mengikuti struktur organisasi ENT.</small></div>
    <div class="field">
        <label for="member-generation">Generasi</label>
        @if(isset($member))
            <input value="{{ $member->generation->nama ?? '-' }}" readonly>
            <input type="hidden" name="generasi_id" value="{{ $member->generasi_id }}">
            <small>Generasi tidak dapat diubah setelah kode anggota diterbitkan.</small>
        @else
            <select id="member-generation" name="generasi_id" required>
                <option value="">Pilih generasi</option>
                @foreach($generations as $generation)
                    <option value="{{ $generation->id }}" data-year="{{ $generationCodeYears[$generation->nama] ?? '' }}" @selected(old('generasi_id') == $generation->id)>{{ $generation->nama }}</option>
                @endforeach
            </select>
        @endif
    </div>
    <div class="field"><label for="member-status">Status keanggotaan</label><select id="member-status" name="status" required><option value="ACTIVE" @selected(old('status', $member->status ?? 'ACTIVE') === 'ACTIVE')>Aktif</option><option value="INACTIVE" @selected(old('status', $member->status ?? '') === 'INACTIVE')>Nonaktif</option></select></div>
</div>

@if(!isset($member))
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const generationSelect = document.getElementById('member-generation');
    const codePreview = document.getElementById('member-code-preview');
    if (!generationSelect || !codePreview) return;
    function updateMemberCodePreview() {
        const selected = generationSelect.options[generationSelect.selectedIndex];
        const year = selected ? selected.dataset.year : '';
        codePreview.value = year ? `ENT-${year}-(otomatis)` : 'Pilih generasi terlebih dahulu';
    }
    generationSelect.addEventListener('change', updateMemberCodePreview);
    updateMemberCodePreview();
});
</script>
@endpush
@endif
