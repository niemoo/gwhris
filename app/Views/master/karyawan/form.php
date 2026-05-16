<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$isEdit     = !is_null($karyawan);
$inputStyle = "width:100%; padding:9px 12px; font-size:13px; border:0.5px solid #d1d5db; border-radius:8px; font-family:'Inter',sans-serif; color:#111; outline:none; background:#fff;";
$labelStyle = "display:block; font-size:12px; font-weight:500; color:#374151; margin-bottom:6px;";
$disabledStyle = "width:100%; padding:9px 12px; font-size:13px; border:0.5px solid #e5e7eb; border-radius:8px; font-family:'Inter',sans-serif; color:#6b7280; background:#f9fafb;";
?>

<div style="margin-bottom:16px;">
    <a href="/master/karyawan" style="font-size:12px; color:#6b7280; text-decoration:none; display:inline-flex; align-items:center; gap:4px;">
        <i class="ti ti-arrow-left" style="font-size:14px;"></i> Kembali ke daftar karyawan
    </a>
</div>

<?php if (isset($validation)): ?>
<div style="background:#FCEBEB; border:0.5px solid #F7C1C1; color:#A32D2D; border-radius:8px; padding:10px 14px; font-size:12px; margin-bottom:16px;">
    <div style="font-weight:500; margin-bottom:4px;"><i class="ti ti-alert-circle"></i> Terdapat kesalahan:</div>
    <?= $validation->listErrors() ?>
</div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
<div style="background:#FCEBEB; border:0.5px solid #F7C1C1; color:#A32D2D; border-radius:8px; padding:10px 14px; font-size:12px; margin-bottom:16px;">
    <i class="ti ti-alert-circle"></i> <?= session()->getFlashdata('error') ?>
</div>
<?php endif; ?>

<form action="<?= $isEdit ? '/master/karyawan/update/' . esc($karyawan['nik']) : '/master/karyawan/store' ?>" method="POST">
    <?= csrf_field() ?>

    <!-- Data Pribadi -->
    <div class="card" style="margin-bottom:16px;">
        <div class="card-header-custom">
            <span class="card-title-custom">
                <i class="ti ti-user" style="font-size:14px; margin-right:4px;"></i>
                Data Pribadi
            </span>
        </div>
        <div style="padding:24px;">
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">

                <div>
                    <label style="<?= $labelStyle ?>">NIK <span style="color:#A32D2D;">*</span></label>
                    <?php if ($isEdit): ?>
                        <input type="text" value="<?= esc($karyawan['nik']) ?>" style="<?= $disabledStyle ?>" disabled>
                    <?php else: ?>
                        <input type="text" name="nik" value="<?= old('nik') ?>"
                            placeholder="Contoh: 00001"
                            style="<?= $inputStyle ?>" required maxlength="20">
                    <?php endif; ?>
                </div>

                <div>
                    <label style="<?= $labelStyle ?>">ID Unique <span style="color:#A32D2D;">*</span></label>
                    <?php if ($isEdit): ?>
                        <input type="text" value="<?= esc($karyawan['idunique']) ?>" style="<?= $disabledStyle ?>" disabled>
                    <?php else: ?>
                        <?php
                        $uuid = sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
                            mt_rand(0, 0xffff), mt_rand(0, 0xffff),
                            mt_rand(0, 0xffff),
                            mt_rand(0, 0x0fff) | 0x4000,
                            mt_rand(0, 0x3fff) | 0x8000,
                            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
                        );
                        ?>
                        <input type="text" name="idunique" value="<?= old('idunique', $uuid) ?>"
                            style="<?= $inputStyle ?>" required maxlength="36">
                    <?php endif; ?>
                </div>

                <div style="grid-column:1/-1;">
                    <label style="<?= $labelStyle ?>">Nama Lengkap <span style="color:#A32D2D;">*</span></label>
                    <input type="text" name="nama_lengkap"
                        value="<?= esc(old('nama_lengkap', $karyawan['nama_lengkap'] ?? '')) ?>"
                        placeholder="Nama lengkap karyawan"
                        style="<?= $inputStyle ?>" required maxlength="50">
                </div>

                <div>
                    <label style="<?= $labelStyle ?>">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir"
                        value="<?= esc(old('tempat_lahir', $karyawan['tempat_lahir'] ?? '')) ?>"
                        placeholder="Kota kelahiran"
                        style="<?= $inputStyle ?>" maxlength="30">
                </div>

                <div>
                    <label style="<?= $labelStyle ?>">Tanggal Lahir</label>
                    <input type="date" name="tgl_lahir"
                        value="<?= esc(old('tgl_lahir', $karyawan['tgl_lahir'] ?? '')) ?>"
                        style="<?= $inputStyle ?>">
                </div>

                <div>
                    <label style="<?= $labelStyle ?>">Jenis Kelamin</label>
                    <select name="jkel" style="<?= $inputStyle ?>">
                        <option value="">-- Pilih --</option>
                        <option value="L" <?= old('jkel', $karyawan['jkel'] ?? '') === 'L' ? 'selected' : '' ?>>Laki-laki</option>
                        <option value="P" <?= old('jkel', $karyawan['jkel'] ?? '') === 'P' ? 'selected' : '' ?>>Perempuan</option>
                    </select>
                </div>

                <div>
                    <label style="<?= $labelStyle ?>">Agama</label>
                    <select name="agama" style="<?= $inputStyle ?>">
                        <option value="">-- Pilih --</option>
                        <?php foreach (['Islam','Kristen','Katolik','Hindu','Buddha','Konghucu'] as $ag): ?>
                        <option value="<?= $ag ?>" <?= old('agama', $karyawan['agama'] ?? '') === $ag ? 'selected' : '' ?>>
                            <?= $ag ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

            </div>
        </div>
    </div>

    <!-- Akun Login -->
    <div class="card" style="margin-bottom:16px;">
        <div class="card-header-custom">
            <span class="card-title-custom">
                <i class="ti ti-lock" style="font-size:14px; margin-right:4px;"></i>
                Akun Login
            </span>
            <?php if ($isEdit && $akun): ?>
            <span style="background:#EAF3DE; color:#3B6D11; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:500; display:inline-flex; align-items:center; gap:4px;">
                <i class="ti ti-circle-check" style="font-size:11px;"></i> Sudah punya akun
            </span>
            <?php elseif ($isEdit): ?>
            <span style="background:#FAEEDA; color:#854F0B; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:500;">
                Belum punya akun
            </span>
            <?php endif; ?>
        </div>
        <div style="padding:24px;">

            <?php if ($isEdit && !$akun): ?>
            <div style="background:#E6F1FB; border-radius:8px; padding:12px 14px; font-size:12px; color:#185FA5; margin-bottom:16px; display:flex; align-items:center; gap:8px;">
                <i class="ti ti-info-circle"></i>
                Karyawan ini belum memiliki akun. Isi username, password, dan role untuk membuat akun baru.
            </div>
            <?php endif; ?>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">

                <div>
                    <label style="<?= $labelStyle ?>">
                        Username <?= !$isEdit || !$akun ? '' : '' ?>
                    </label>
                    <input type="text" name="username"
                        value="<?= esc(old('username', $akun['username'] ?? '')) ?>"
                        placeholder="Username untuk login"
                        style="<?= $inputStyle ?>" maxlength="50"
                        autocomplete="off">
                </div>

                <div>
                    <label style="<?= $labelStyle ?>">Role</label>
                    <select name="role_id" style="<?= $inputStyle ?>">
                        <option value="">-- Pilih Role --</option>
                        <?php foreach ($roles as $role): ?>
                        <option value="<?= $role['id'] ?>"
                            <?= old('role_id', $akun['role_id'] ?? '') == $role['id'] ? 'selected' : '' ?>>
                            <?= esc($role['role_name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label style="<?= $labelStyle ?>">
                        Password
                        <?php if ($isEdit && $akun): ?>
                        <span style="font-weight:400; color:#9ca3af;">(kosongkan jika tidak ingin mengubah)</span>
                        <?php endif; ?>
                    </label>
                    <div style="position:relative;">
                        <input type="password" name="password" id="password"
                            placeholder="<?= $isEdit && $akun ? 'Isi untuk ganti password' : 'Minimal 6 karakter' ?>"
                            style="<?= $inputStyle ?> padding-right:40px;"
                            autocomplete="new-password">
                        <button type="button" onclick="togglePassword()"
                            style="position:absolute; right:10px; top:50%; transform:translateY(-50%); background:none; border:none; cursor:pointer; color:#9ca3af; padding:0;">
                            <i class="ti ti-eye" id="eyeIcon" style="font-size:16px;"></i>
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Tombol aksi -->
    <div style="display:flex; gap:8px; justify-content:flex-end;">
        <a href="/master/karyawan"
            style="padding:9px 20px; border:0.5px solid #d1d5db; border-radius:8px; font-size:13px; color:#374151; text-decoration:none;">
            Batal
        </a>
        <button type="submit"
            style="padding:9px 20px; background:#185FA5; color:#fff; border:none; border-radius:8px; font-size:13px; font-family:'Inter',sans-serif; cursor:pointer; display:flex; align-items:center; gap:6px;">
            <i class="ti ti-device-floppy"></i>
            <?= $isEdit ? 'Simpan Perubahan' : 'Tambah Karyawan' ?>
        </button>
    </div>

</form>

<script>
function togglePassword() {
    const input = document.getElementById('password');
    const icon  = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'ti ti-eye-off';
    } else {
        input.type = 'password';
        icon.className = 'ti ti-eye';
    }
}
</script>

<?= $this->endSection() ?>