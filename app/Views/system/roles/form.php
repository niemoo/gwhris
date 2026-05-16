<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$isEdit  = !is_null($role);
$perms   = $isEdit ? ($role['permissions'] ?? []) : [];
$isAll   = isset($perms['all']) && $perms['all'] === true;
$actions = ['read', 'write', 'delete', 'print', 'excel', 'approve'];
$actionLabels = [
    'read'    => 'Lihat',
    'write'   => 'Tambah/Edit',
    'delete'  => 'Hapus',
    'print'   => 'Print',
    'excel'   => 'Excel',
    'approve' => 'Approve',
];
$inputStyle = "width:100%; padding:9px 12px; font-size:13px; border:0.5px solid #d1d5db; border-radius:8px; font-family:'Inter',sans-serif; color:#111; outline:none; background:#fff;";
$labelStyle = "display:block; font-size:12px; font-weight:500; color:#374151; margin-bottom:6px;";
?>

<div style="margin-bottom:16px;">
    <a href="/system/roles" style="font-size:12px; color:#6b7280; text-decoration:none; display:inline-flex; align-items:center; gap:4px;">
        <i class="ti ti-arrow-left" style="font-size:14px;"></i> Kembali ke daftar role
    </a>
</div>

<form action="<?= $isEdit ? '/system/roles/update/' . $role['id'] : '/system/roles/store' ?>" method="POST">
    <?= csrf_field() ?>

    <?php if (isset($validation)): ?>
    <div style="background:#FCEBEB; border:0.5px solid #F7C1C1; color:#A32D2D; border-radius:8px; padding:10px 14px; font-size:12px; margin-bottom:16px;">
        <div style="font-weight:500; margin-bottom:4px;"><i class="ti ti-alert-circle"></i> Terdapat kesalahan:</div>
        <?= $validation->listErrors() ?>
    </div>
    <?php endif; ?>

    <!-- Info Role -->
    <div class="card" style="margin-bottom:16px;">
        <div class="card-header-custom">
            <span class="card-title-custom"><?= $isEdit ? 'Edit Role' : 'Tambah Role Baru' ?></span>
        </div>
        <div style="padding:24px; display:grid; grid-template-columns:1fr 1fr; gap:16px;">
            <div>
                <label style="<?= $labelStyle ?>">Nama Role <span style="color:#A32D2D;">*</span></label>
                <input type="text" name="role_name"
                    value="<?= esc(old('role_name', $role['role_name'] ?? '')) ?>"
                    placeholder="Contoh: HR Manager"
                    style="<?= $inputStyle ?>" required maxlength="50"
                    <?= ($isEdit && $role['id'] == 1) ? 'readonly style="background:#f9fafb; color:#6b7280;"' : '' ?>>
            </div>
            <div>
                <label style="<?= $labelStyle ?>">Deskripsi</label>
                <input type="text" name="role_description"
                    value="<?= esc(old('role_description', $role['role_description'] ?? '')) ?>"
                    placeholder="Deskripsi singkat role ini"
                    style="<?= $inputStyle ?>" maxlength="255">
            </div>
        </div>
    </div>

    <!-- Permission Matrix -->
    <div class="card" style="margin-bottom:16px;">
        <div class="card-header-custom">
            <span class="card-title-custom">Pengaturan Permission</span>
            <?php if ($isEdit && $role['id'] == 1): ?>
            <span style="background:#E6F1FB; color:#185FA5; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:500;">
                <i class="ti ti-lock"></i> Full Access — tidak dapat diubah
            </span>
            <?php endif; ?>
        </div>

        <div style="padding:16px; overflow-x:auto;">
            <?php if ($isEdit && $role['id'] == 1): ?>
            <!-- Super Admin: read only -->
            <div style="background:#E6F1FB; border-radius:8px; padding:16px; text-align:center; color:#185FA5; font-size:13px;">
                <i class="ti ti-shield-check" style="font-size:24px; display:block; margin-bottom:8px;"></i>
                Super Admin memiliki akses penuh ke semua menu dan fitur.
            </div>
            <?php else: ?>
            <table style="width:100%; border-collapse:collapse; font-size:13px;">
                <thead>
                    <tr style="background:#f9fafb; border-bottom:0.5px solid #e5e7eb;">
                        <th style="padding:10px 16px; text-align:left; font-weight:500; color:#6b7280; min-width:160px;">Menu</th>
                        <?php foreach ($actions as $action): ?>
                        <th style="padding:10px 12px; text-align:center; font-weight:500; color:#6b7280; white-space:nowrap;">
                            <?= $actionLabels[$action] ?>
                        </th>
                        <?php endforeach; ?>
                        <th style="padding:10px 12px; text-align:center; font-weight:500; color:#6b7280;">Semua</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($menus as $menu): ?>
                    <?php
                    $appid       = $menu['appid'];
                    $menuPerms   = $perms[$appid] ?? [];
                    ?>
                    <tr style="border-bottom:0.5px solid #f3f4f6;">
                        <td style="padding:12px 16px;">
                            <div style="font-weight:500; color:#111; font-size:13px;"><?= esc($menu['appname']) ?></div>
                            <div style="font-size:11px; color:#9ca3af;"><?= esc($appid) ?></div>
                        </td>
                        <?php foreach ($actions as $action): ?>
                        <td style="padding:12px; text-align:center;">
                            <input type="checkbox"
                                name="perm_<?= $appid ?>[]"
                                value="<?= $action ?>"
                                id="perm_<?= $appid ?>_<?= $action ?>"
                                <?= in_array($action, $menuPerms) || $isAll ? 'checked' : '' ?>
                                style="width:16px; height:16px; cursor:pointer; accent-color:#185FA5;">
                        </td>
                        <?php endforeach; ?>
                        <!-- Checkbox "Semua" -->
                        <td style="padding:12px; text-align:center;">
                            <input type="checkbox"
                                id="all_<?= $appid ?>"
                                onchange="toggleAll('<?= $appid ?>')"
                                <?= count($menuPerms) === count($actions) || $isAll ? 'checked' : '' ?>
                                style="width:16px; height:16px; cursor:pointer; accent-color:#185FA5;">
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
    </div>

    <!-- Action buttons -->
    <div style="display:flex; gap:8px; justify-content:flex-end;">
        <a href="/system/roles"
            style="padding:9px 20px; border:0.5px solid #d1d5db; border-radius:8px; font-size:13px; color:#374151; text-decoration:none;">
            Batal
        </a>
        <?php if (!($isEdit && $role['id'] == 1)): ?>
        <button type="submit"
            style="padding:9px 20px; background:#185FA5; color:#fff; border:none; border-radius:8px; font-size:13px; font-family:'Inter',sans-serif; cursor:pointer; display:flex; align-items:center; gap:6px;">
            <i class="ti ti-device-floppy"></i>
            <?= $isEdit ? 'Simpan Perubahan' : 'Tambah Role' ?>
        </button>
        <?php endif; ?>
    </div>

</form>

<script>
function toggleAll(appid) {
    const allCheckbox = document.getElementById('all_' + appid);
    const checkboxes  = document.querySelectorAll('input[name="perm_' + appid + '[]"]');
    checkboxes.forEach(cb => cb.checked = allCheckbox.checked);
}

// Sync "Semua" checkbox kalau semua action sudah dicentang manual
document.querySelectorAll('input[type="checkbox"]:not([id^="all_"])').forEach(cb => {
    cb.addEventListener('change', function() {
        const name    = this.name.replace('[]', '').replace('perm_', '');
        const checks  = document.querySelectorAll('input[name="perm_' + name + '[]"]');
        const allCb   = document.getElementById('all_' + name);
        if (allCb) {
            allCb.checked = Array.from(checks).every(c => c.checked);
        }
    });
});
</script>

<?= $this->endSection() ?>