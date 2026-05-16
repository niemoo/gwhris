<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$nama  = session()->get('user_nama') ?? '';
$menus = session()->get('menus') ?? [];

$menuIcons = [
    'masterkaryawan' => ['icon' => 'users',         'bg' => '#E6F1FB', 'color' => '#185FA5', 'sub' => 'Kelola data karyawan'],
    'masterobat'     => ['icon' => 'first-aid-kit',  'bg' => '#EAF3DE', 'color' => '#3B6D11', 'sub' => 'Kelola golongan obat'],
];
?>

<div class="welcome-card">
    <div>
        <h2>Selamat datang, <?= esc($nama) ?>!</h2>
        <p><?= esc(session()->get('active_pt_name')) ?> &nbsp;·&nbsp; <?= esc(session()->get('user_role')) ?></p>
    </div>
    <i class="ti ti-building-community"></i>
</div>

<?php if (!empty($menus)): ?>
<div class="card">
    <div class="card-header-custom">
        <span class="card-title-custom">Akses Cepat</span>
    </div>
    <div style="padding: 16px;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 10px;">
            <?php foreach ($menus as $menu):
                $cfg = $menuIcons[$menu['appid']] ?? ['icon' => 'apps', 'bg' => '#f3f4f6', 'color' => '#6b7280', 'sub' => ''];
            ?>
            <a href="/<?= esc($menu['link_app']) ?>" class="quick-item">
                <div class="quick-icon" style="background:<?= $cfg['bg'] ?>;">
                    <i class="ti ti-<?= $cfg['icon'] ?>" style="color:<?= $cfg['color'] ?>; font-size:18px;"></i>
                </div>
                <div>
                    <div class="quick-item-title"><?= esc($menu['appname']) ?></div>
                    <div class="quick-item-sub"><?= $cfg['sub'] ?></div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<?= $this->endSection() ?>