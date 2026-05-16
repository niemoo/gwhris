<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php if (session()->getFlashdata('success')): ?>
<div style="background:#EAF3DE; border:0.5px solid #C0DD97; color:#3B6D11; border-radius:8px; padding:10px 14px; font-size:12px; margin-bottom:16px; display:flex; align-items:center; gap:8px;">
    <i class="ti ti-circle-check"></i> <?= session()->getFlashdata('success') ?>
</div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
<div style="background:#FCEBEB; border:0.5px solid #F7C1C1; color:#A32D2D; border-radius:8px; padding:10px 14px; font-size:12px; margin-bottom:16px; display:flex; align-items:center; gap:8px;">
    <i class="ti ti-alert-circle"></i> <?= session()->getFlashdata('error') ?>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header-custom">
        <span class="card-title-custom">Daftar Role</span>
        <?php if ($canWrite): ?>
        <a href="/system/roles/create"
            style="padding:7px 14px; background:#185FA5; color:#fff; border-radius:8px; font-size:12px; text-decoration:none; display:flex; align-items:center; gap:6px;">
            <i class="ti ti-plus"></i> Tambah Role
        </a>
        <?php endif; ?>
    </div>

    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; font-size:13px;">
            <thead>
                <tr style="background:#f9fafb; border-bottom:0.5px solid #e5e7eb;">
                    <th style="padding:10px 16px; text-align:left; font-weight:500; color:#6b7280; width:40px;">#</th>
                    <th style="padding:10px 16px; text-align:left; font-weight:500; color:#6b7280;">Nama Role</th>
                    <th style="padding:10px 16px; text-align:left; font-weight:500; color:#6b7280;">Deskripsi</th>
                    <th style="padding:10px 16px; text-align:left; font-weight:500; color:#6b7280;">Permissions</th>
                    <th style="padding:10px 16px; text-align:left; font-weight:500; color:#6b7280;">Status</th>
                    <?php if ($canWrite || $canDelete): ?>
                    <th style="padding:10px 16px; text-align:center; font-weight:500; color:#6b7280;">Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($roles)): ?>
                <tr>
                    <td colspan="6" style="padding:40px; text-align:center; color:#9ca3af;">
                        <i class="ti ti-shield-off" style="font-size:32px; display:block; margin-bottom:8px;"></i>
                        Belum ada role.
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($roles as $i => $role): ?>
                <?php $perms = json_decode($role['permissions'], true) ?? []; ?>
                <tr style="border-bottom:0.5px solid #f3f4f6;" onmouseover="this.style.background='#f9fafb'" onmouseout="this.style.background='#fff'">
                    <td style="padding:12px 16px; color:#9ca3af;"><?= $i + 1 ?></td>
                    <td style="padding:12px 16px;">
                        <div style="font-weight:500; color:#111;"><?= esc($role['role_name']) ?></div>
                    </td>
                    <td style="padding:12px 16px; color:#6b7280; font-size:12px;">
                        <?= esc($role['role_description'] ?? '-') ?>
                    </td>
                    <td style="padding:12px 16px;">
                        <?php if (isset($perms['all']) && $perms['all']): ?>
                            <span style="background:#E6F1FB; color:#185FA5; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:500;">
                                Full Access
                            </span>
                        <?php else: ?>
                            <div style="display:flex; flex-wrap:wrap; gap:4px;">
                                <?php foreach (array_keys($perms) as $appid): ?>
                                <span style="background:#f3f4f6; color:#374151; padding:3px 8px; border-radius:6px; font-size:11px;">
                                    <?= esc($appid) ?>
                                </span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </td>
                    <td style="padding:12px 16px;">
                        <?php if ($role['is_active']): ?>
                        <span style="background:#EAF3DE; color:#3B6D11; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:500;">Aktif</span>
                        <?php else: ?>
                        <span style="background:#f3f4f6; color:#6b7280; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:500;">Nonaktif</span>
                        <?php endif; ?>
                    </td>
                    <?php if ($canWrite || $canDelete): ?>
                    <td style="padding:12px 16px; text-align:center; white-space:nowrap;">
                        <?php if ($canWrite): ?>
                        <a href="/system/roles/edit/<?= $role['id'] ?>"
                            style="display:inline-flex; align-items:center; gap:4px; padding:5px 10px; border:0.5px solid #d1d5db; border-radius:6px; font-size:12px; color:#374151; text-decoration:none; margin-right:4px;">
                            <i class="ti ti-edit" style="font-size:13px;"></i> Edit
                        </a>
                        <?php endif; ?>
                        <?php if ($canDelete && $role['id'] !== 1): ?>
                        <button onclick="confirmDelete(<?= $role['id'] ?>, '<?= esc($role['role_name']) ?>')"
                            style="display:inline-flex; align-items:center; gap:4px; padding:5px 10px; border:0.5px solid #F7C1C1; border-radius:6px; font-size:12px; color:#A32D2D; background:#fff; cursor:pointer;">
                            <i class="ti ti-trash" style="font-size:13px;"></i> Hapus
                        </button>
                        <?php endif; ?>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal hapus -->
<div id="deleteModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.4); z-index:999; align-items:center; justify-content:center;">
    <div style="background:#fff; border-radius:12px; padding:24px; width:100%; max-width:380px; margin:0 16px;">
        <div style="display:flex; align-items:center; gap:12px; margin-bottom:12px;">
            <div style="width:40px; height:40px; background:#FCEBEB; border-radius:50%; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                <i class="ti ti-trash" style="color:#A32D2D; font-size:18px;"></i>
            </div>
            <div>
                <div style="font-size:14px; font-weight:500; color:#111;">Hapus Role</div>
                <div style="font-size:12px; color:#6b7280;" id="deleteModalName"></div>
            </div>
        </div>
        <p style="font-size:13px; color:#6b7280; margin-bottom:20px;">
            Role yang dihapus tidak dapat dikembalikan. Apakah Anda yakin?
        </p>
        <div style="display:flex; gap:8px; justify-content:flex-end;">
            <button onclick="closeDeleteModal()"
                style="padding:8px 16px; border:0.5px solid #d1d5db; border-radius:8px; font-size:13px; background:#fff; cursor:pointer; font-family:'Inter',sans-serif;">
                Batal
            </button>
            <form id="deleteForm" method="POST">
                <?= csrf_field() ?>
                <button type="submit"
                    style="padding:8px 16px; background:#A32D2D; color:#fff; border:none; border-radius:8px; font-size:13px; cursor:pointer; font-family:'Inter',sans-serif;">
                    Ya, Hapus
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function confirmDelete(id, nama) {
    document.getElementById('deleteModalName').textContent = nama;
    document.getElementById('deleteForm').action = '/system/roles/delete/' + id;
    document.getElementById('deleteModal').style.display = 'flex';
}
function closeDeleteModal() {
    document.getElementById('deleteModal').style.display = 'none';
}
</script>

<?= $this->endSection() ?>