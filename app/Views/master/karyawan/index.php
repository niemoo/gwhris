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
        <span class="card-title-custom">Daftar Karyawan</span>
        <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
            <form method="GET" action="/master/karyawan" style="display:flex; gap:6px;">
                <div style="position:relative;">
                    <i class="ti ti-search" style="position:absolute; left:10px; top:50%; transform:translateY(-50%); font-size:14px; color:#9ca3af;"></i>
                    <input type="text" name="search" value="<?= esc($search) ?>"
                        placeholder="Cari NIK / Nama..."
                        style="padding:7px 12px 7px 32px; font-size:12px; border:0.5px solid #d1d5db; border-radius:8px; font-family:'Inter',sans-serif; width:200px; outline:none; color:#111; background:#fff;">
                </div>
                <button type="submit" style="padding:7px 14px; background:#185FA5; color:#fff; border:none; border-radius:8px; font-size:12px; font-family:'Inter',sans-serif; cursor:pointer;">
                    Cari
                </button>
                <?php if ($search): ?>
                <a href="/master/karyawan" style="padding:7px 12px; border:0.5px solid #d1d5db; border-radius:8px; font-size:12px; color:#6b7280; text-decoration:none; display:flex; align-items:center; gap:4px;">
                    <i class="ti ti-x" style="font-size:13px;"></i> Reset
                </a>
                <?php endif; ?>
            </form>
            <?php if ($canWrite): ?>
            <a href="/master/karyawan/create"
                style="padding:7px 14px; background:#185FA5; color:#fff; border-radius:8px; font-size:12px; text-decoration:none; display:flex; align-items:center; gap:6px;">
                <i class="ti ti-plus"></i> Tambah
            </a>
            <?php endif; ?>
        </div>
    </div>

    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; font-size:13px;">
            <thead>
                <tr style="background:#f9fafb; border-bottom:0.5px solid #e5e7eb;">
                    <th style="padding:10px 16px; text-align:left; font-weight:500; color:#6b7280; white-space:nowrap;">NIK</th>
                    <th style="padding:10px 16px; text-align:left; font-weight:500; color:#6b7280;">Nama Lengkap</th>
                    <th style="padding:10px 16px; text-align:left; font-weight:500; color:#6b7280; white-space:nowrap;">Jenis Kelamin</th>
                    <th style="padding:10px 16px; text-align:left; font-weight:500; color:#6b7280;">Agama</th>
                    <th style="padding:10px 16px; text-align:left; font-weight:500; color:#6b7280; white-space:nowrap;">Tgl Lahir</th>
                    <th style="padding:10px 16px; text-align:left; font-weight:500; color:#6b7280;">Tipe</th>
                    <th style="padding:10px 16px; text-align:left; font-weight:500; color:#6b7280;">Username</th>
                    <th style="padding:10px 16px; text-align:left; font-weight:500; color:#6b7280; white-space:nowrap;">Status Akun</th>
                    <?php if ($canWrite || $canDelete): ?>
                    <th style="padding:10px 16px; text-align:center; font-weight:500; color:#6b7280;">Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($karyawan)): ?>
                <tr>
                    <td colspan="9" style="padding:40px; text-align:center; color:#9ca3af;">
                        <i class="ti ti-users-off" style="font-size:32px; display:block; margin-bottom:8px;"></i>
                        <?= $search ? 'Tidak ada karyawan yang cocok.' : 'Belum ada data karyawan.' ?>
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($karyawan as $k): ?>
                <tr style="border-bottom:0.5px solid #f3f4f6;" onmouseover="this.style.background='#f9fafb'" onmouseout="this.style.background='#fff'">
                    <td style="padding:12px 16px; font-weight:500; color:#185FA5; white-space:nowrap;"><?= esc($k['nik']) ?></td>
                    <td style="padding:12px 16px; color:#111;"><?= esc($k['nama_lengkap']) ?></td>
                    <td style="padding:12px 16px; color:#6b7280;">
                        <?= $k['jkel'] === 'L' ? 'Laki-laki' : ($k['jkel'] === 'P' ? 'Perempuan' : '-') ?>
                    </td>
                    <td style="padding:12px 16px; color:#6b7280;"><?= esc($k['agama'] ?? '-') ?></td>
                    <td style="padding:12px 16px; color:#6b7280; white-space:nowrap;">
                        <?= $k['tgl_lahir'] ? date('d M Y', strtotime($k['tgl_lahir'])) : '-' ?>
                    </td>
                    <td style="padding:12px 16px;">
                        <?php
                        $tipe      = $k['tipekaryawan'] ?? '-';
                        $tipeBg    = $tipe === 'TETAP' ? '#EAF3DE' : '#FAEEDA';
                        $tipeColor = $tipe === 'TETAP' ? '#3B6D11' : '#854F0B';
                        ?>
                        <span style="background:<?= $tipeBg ?>; color:<?= $tipeColor ?>; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:500;">
                            <?= esc($tipe) ?>
                        </span>
                    </td>
                    <td style="padding:12px 16px; color:#6b7280; font-size:12px;">
                        <?= $k['username'] ? esc($k['username']) : '<span style="color:#d1d5db;">—</span>' ?>
                    </td>
                    <td style="padding:12px 16px;">
                        <?php if ($k['username']): ?>
                            <?php if ($k['akun_aktif']): ?>
                            <span style="background:#EAF3DE; color:#3B6D11; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:500; display:inline-flex; align-items:center; gap:4px;">
                                <i class="ti ti-lock" style="font-size:11px;"></i> Aktif
                            </span>
                            <?php else: ?>
                            <span style="background:#f3f4f6; color:#6b7280; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:500;">
                                Nonaktif
                            </span>
                            <?php endif; ?>
                        <?php else: ?>
                            <span style="background:#FAEEDA; color:#854F0B; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:500; display:inline-flex; align-items:center; gap:4px;">
                                <i class="ti ti-user-off" style="font-size:11px;"></i> Belum punya akun
                            </span>
                        <?php endif; ?>
                    </td>
                    <?php if ($canWrite || $canDelete): ?>
                    <td style="padding:12px 16px; text-align:center; white-space:nowrap;">
                        <?php if ($canWrite): ?>
                        <a href="/master/karyawan/edit/<?= esc($k['nik']) ?>"
                            style="display:inline-flex; align-items:center; gap:4px; padding:5px 10px; border:0.5px solid #d1d5db; border-radius:6px; font-size:12px; color:#374151; text-decoration:none; margin-right:4px;">
                            <i class="ti ti-edit" style="font-size:13px;"></i> Edit
                        </a>
                        <?php endif; ?>
                        <?php if ($canDelete): ?>
                        <button onclick="confirmDelete('<?= esc($k['nik']) ?>', '<?= esc($k['nama_lengkap']) ?>')"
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

    <!-- Pagination manual -->
    <?php if ($totalPage > 1): ?>
    <div style="padding:14px 16px; border-top:0.5px solid #e5e7eb; display:flex; align-items:center; justify-content:space-between;">
        <span style="font-size:12px; color:#6b7280;">
            Menampilkan <?= count($karyawan) ?> dari <?= $total ?> data
        </span>
        <nav style="display:flex; gap:4px; align-items:center;">
            <?php if ($page > 1): ?>
            <a href="?page=<?= $page - 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?>"
                style="padding:5px 10px; border:0.5px solid #d1d5db; border-radius:6px; font-size:12px; color:#374151; text-decoration:none; display:flex; align-items:center;">
                <i class="ti ti-chevron-left" style="font-size:13px;"></i>
            </a>
            <?php endif; ?>
            <?php for ($i = max(1, $page - 2); $i <= min($totalPage, $page + 2); $i++): ?>
            <a href="?page=<?= $i ?><?= $search ? '&search=' . urlencode($search) : '' ?>"
                style="padding:5px 10px; border:0.5px solid <?= $i === $page ? '#185FA5' : '#d1d5db' ?>; border-radius:6px; font-size:12px; color:<?= $i === $page ? '#fff' : '#374151' ?>; background:<?= $i === $page ? '#185FA5' : '#fff' ?>; text-decoration:none;">
                <?= $i ?>
            </a>
            <?php endfor; ?>
            <?php if ($page < $totalPage): ?>
            <a href="?page=<?= $page + 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?>"
                style="padding:5px 10px; border:0.5px solid #d1d5db; border-radius:6px; font-size:12px; color:#374151; text-decoration:none; display:flex; align-items:center;">
                <i class="ti ti-chevron-right" style="font-size:13px;"></i>
            </a>
            <?php endif; ?>
        </nav>
    </div>
    <?php endif; ?>
</div>

<!-- Modal konfirmasi hapus -->
<div id="deleteModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.4); z-index:999; align-items:center; justify-content:center;">
    <div style="background:#fff; border-radius:12px; padding:24px; width:100%; max-width:380px; margin:0 16px;">
        <div style="display:flex; align-items:center; gap:12px; margin-bottom:12px;">
            <div style="width:40px; height:40px; background:#FCEBEB; border-radius:50%; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                <i class="ti ti-trash" style="color:#A32D2D; font-size:18px;"></i>
            </div>
            <div>
                <div style="font-size:14px; font-weight:500; color:#111;">Hapus Karyawan</div>
                <div style="font-size:12px; color:#6b7280;" id="deleteModalName"></div>
            </div>
        </div>
        <p style="font-size:13px; color:#6b7280; margin-bottom:20px;">
            Data karyawan dan akun login akan ikut terhapus. Apakah Anda yakin?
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
function confirmDelete(nik, nama) {
    document.getElementById('deleteModalName').textContent = nama;
    document.getElementById('deleteForm').action = '/master/karyawan/delete/' + nik;
    document.getElementById('deleteModal').style.display = 'flex';
}
function closeDeleteModal() {
    document.getElementById('deleteModal').style.display = 'none';
}
</script>

<?= $this->endSection() ?>