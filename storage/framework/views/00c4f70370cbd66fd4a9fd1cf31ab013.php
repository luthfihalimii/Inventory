<?php
    $generationCodeYears = ['Gen 19' => 2024, 'Gen 20' => 2025, 'Gen 21' => 2026];
?>
<div class="form-grid">
    <div class="field">
        <label for="member-code-preview">Kode anggota</label>
        <?php if(isset($member)): ?>
            <input id="member-code-preview" value="<?php echo e($member->kode); ?>" readonly>
            <small>Kode anggota bersifat permanen dan tidak dapat diubah.</small>
        <?php else: ?>
            <input id="member-code-preview" value="Pilih generasi terlebih dahulu" readonly>
            <small>Nomor urut dibuat otomatis saat anggota disimpan.</small>
        <?php endif; ?>
    </div>
    <div class="field"><label for="member-nrp">NRP</label><input id="member-nrp" name="nrp" value="<?php echo e(old('nrp', $member->nrp ?? '')); ?>" required></div>
    <div class="field"><label for="member-name">Nama lengkap</label><input id="member-name" name="nama" value="<?php echo e(old('nama', $member->nama ?? '')); ?>" required></div>
    <div class="field"><label for="member-division">Divisi</label><select id="member-division" name="divisi_id" required><option value="">Pilih divisi</option><?php $__currentLoopData = $divisions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $division): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($division->id); ?>" <?php if(old('divisi_id', $member->divisi_id ?? '') == $division->id): echo 'selected'; endif; ?>><?php echo e($division->nama); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
    <div class="field"><label for="member-position">Jabatan</label><select id="member-position" name="jabatan_id"><option value="">Pilih jabatan (opsional)</option><?php $__currentLoopData = $positions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $position): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($position->id); ?>" <?php if(old('jabatan_id', $member->jabatan_id ?? '') == $position->id): echo 'selected'; endif; ?>><?php echo e($position->nama); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select><small>Urutan jabatan mengikuti struktur organisasi ENT.</small></div>
    <div class="field">
        <label for="member-generation">Generasi</label>
        <?php if(isset($member)): ?>
            <input value="<?php echo e($member->generation->nama ?? '-'); ?>" readonly>
            <input type="hidden" name="generasi_id" value="<?php echo e($member->generasi_id); ?>">
            <small>Generasi tidak dapat diubah setelah kode anggota diterbitkan.</small>
        <?php else: ?>
            <select id="member-generation" name="generasi_id" required>
                <option value="">Pilih generasi</option>
                <?php $__currentLoopData = $generations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $generation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($generation->id); ?>" data-year="<?php echo e($generationCodeYears[$generation->nama] ?? ''); ?>" <?php if(old('generasi_id') == $generation->id): echo 'selected'; endif; ?>><?php echo e($generation->nama); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        <?php endif; ?>
    </div>
    <div class="field"><label for="member-status">Status keanggotaan</label><select id="member-status" name="status" required><option value="ACTIVE" <?php if(old('status', $member->status ?? 'ACTIVE') === 'ACTIVE'): echo 'selected'; endif; ?>>Aktif</option><option value="INACTIVE" <?php if(old('status', $member->status ?? '') === 'INACTIVE'): echo 'selected'; endif; ?>>Nonaktif</option></select></div>
</div>

<?php if(!isset($member)): ?>
<?php $__env->startPush('scripts'); ?>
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
<?php $__env->stopPush(); ?>
<?php endif; ?>
<?php /**PATH C:\wamp64\www\inventarisENT\resources\views/members/_form.blade.php ENDPATH**/ ?>