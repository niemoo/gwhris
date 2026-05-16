<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'HRIS' ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background: #f5f6fa;
            font-size: 14px;
            color: #111;
        }

        /* ── Sidebar ── */
        .sidebar {
            width: 220px;
            height: 100vh;
            position: fixed;
            top: 0; left: 0;
            background: #fff;
            border-right: 0.5px solid #e5e7eb;
            display: flex;
            flex-direction: column;
            z-index: 200;
            transition: transform 0.25s ease;
        }
        .sidebar-header {
            padding: 20px 16px 16px;
            border-bottom: 0.5px solid #e5e7eb;
            flex-shrink: 0;
        }
        .brand {
            font-size: 15px;
            font-weight: 500;
            color: #111;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .brand-icon {
            width: 28px; height: 28px;
            background: #185FA5;
            border-radius: 6px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .brand-icon i { color: #fff; font-size: 15px; }
        .pt-badge {
            margin-top: 8px;
            font-size: 11px;
            color: #6b7280;
            background: #f3f4f6;
            border-radius: 6px;
            padding: 3px 8px;
            display: inline-block;
            max-width: 100%;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .sidebar-nav {
            flex: 1;
            padding: 12px 8px;
            overflow-y: auto;
        }
        .nav-section {
            font-size: 10px;
            font-weight: 500;
            color: #9ca3af;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            padding: 8px 8px 4px;
        }
        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 10px;
            border-radius: 8px;
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 2px;
            text-decoration: none;
            transition: all 0.15s;
        }
        .nav-item:hover { background: #f3f4f6; color: #111; }
        .nav-item.active { background: #E6F1FB; color: #185FA5; font-weight: 500; }
        .nav-item i { font-size: 16px; width: 16px; flex-shrink: 0; }
        .sidebar-footer {
            padding: 12px 8px;
            border-top: 0.5px solid #e5e7eb;
            flex-shrink: 0;
        }
        .user-card {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 10px;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
        }
        .user-card:hover { background: #f3f4f6; }
        .avatar {
            width: 30px; height: 30px;
            border-radius: 50%;
            background: #E6F1FB;
            display: flex; align-items: center; justify-content: center;
            font-size: 11px;
            font-weight: 500;
            color: #185FA5;
            flex-shrink: 0;
        }
        .user-info { flex: 1; min-width: 0; }
        .user-name {
            font-size: 12px;
            font-weight: 500;
            color: #111;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .user-role { font-size: 11px; color: #6b7280; }

        /* ── Overlay (mobile) ── */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.4);
            z-index: 199;
        }
        .sidebar-overlay.show { display: block; }

        /* ── Main wrapper ── */
        .main-wrapper {
            margin-left: 220px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.25s ease;
        }

        /* ── Topbar ── */
        .topbar {
            background: #fff;
            border-bottom: 0.5px solid #e5e7eb;
            padding: 0 24px;
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 99;
            gap: 12px;
        }
        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }
        .btn-hamburger {
            display: none;
            background: none;
            border: none;
            cursor: pointer;
            padding: 4px;
            color: #6b7280;
            border-radius: 6px;
            flex-shrink: 0;
        }
        .btn-hamburger:hover { background: #f3f4f6; color: #111; }
        .btn-hamburger i { font-size: 20px; display: block; }
        .page-title {
            font-size: 15px;
            font-weight: 500;
            color: #111;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .topbar-right {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }
        .topbar-date {
            font-size: 12px;
            color: #6b7280;
            white-space: nowrap;
        }

        /* ── Content ── */
        .content { padding: 24px; flex: 1; }

        /* ── Cards ── */
        .card {
            background: #fff;
            border: 0.5px solid #e5e7eb;
            border-radius: 12px;
        }
        .card-header-custom {
            padding: 14px 16px;
            border-bottom: 0.5px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .card-title-custom {
            font-size: 13px;
            font-weight: 500;
            color: #111;
            margin: 0;
        }

        /* ── Welcome card ── */
        .welcome-card {
            background: #185FA5;
            border-radius: 12px;
            padding: 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        .welcome-card h2 {
            font-size: 16px;
            font-weight: 500;
            color: #fff;
            margin-bottom: 4px;
        }
        .welcome-card p { font-size: 12px; color: #B5D4F4; margin: 0; }
        .welcome-card .welcome-icon i { font-size: 40px; color: #378ADD; }

        /* ── Quick access ── */
        .quick-item {
            border: 0.5px solid #e5e7eb;
            border-radius: 8px;
            padding: 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            background: #fff;
            transition: all 0.15s;
        }
        .quick-item:hover { background: #f9fafb; border-color: #d1d5db; }
        .quick-icon {
            width: 36px; height: 36px;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .quick-item-title { font-size: 13px; font-weight: 500; color: #111; }
        .quick-item-sub { font-size: 11px; color: #6b7280; margin-top: 2px; }

        /* ── Form styles (auth) ── */
        .form-control, .form-select {
            font-family: 'Inter', sans-serif;
            font-size: 13px;
            border: 0.5px solid #d1d5db;
            border-radius: 8px;
            padding: 10px 12px;
            color: #111;
            width: 100%;
            outline: none;
            background: #fff;
        }
        .form-control:focus, .form-select:focus {
            border-color: #185FA5;
            box-shadow: 0 0 0 3px rgba(24,95,165,0.1);
        }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-wrapper { margin-left: 0; }
            .btn-hamburger { display: flex; }
            .content { padding: 16px; }
            .topbar { padding: 0 16px; }
            .topbar-date { display: none; }
            .welcome-card { padding: 16px; }
            .welcome-card .welcome-icon { display: none; }
        }

        @media (min-width: 769px) and (max-width: 1024px) {
            .sidebar { width: 200px; }
            .main-wrapper { margin-left: 200px; }
        }
    </style>
</head>
<body>

<!-- Overlay untuk mobile -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="brand">
            <div class="brand-icon"><i class="ti ti-building-factory-2"></i></div>
            HRIS
        </div>
        <div class="pt-badge" title="<?= esc(session()->get('active_pt_name') ?? '') ?>">
            <?= esc(session()->get('active_pt_name') ?? '') ?>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section">Utama</div>
        <a href="/dashboard" class="nav-item <?= (uri_string() === 'dashboard') ? 'active' : '' ?>">
            <i class="ti ti-layout-dashboard"></i>
            Dashboard
        </a>

        <?php
        $menus       = session()->get('menus') ?? [];
        $masterMenus = array_filter($menus, fn($m) => in_array($m['appid'], ['masterkaryawan', 'masterobat']));
        $systemMenus = array_filter($menus, fn($m) => in_array($m['appid'], ['sysroles']));
        ?>

        <?php if (!empty($masterMenus)): ?>
        <div class="nav-section" style="margin-top:8px;">Master Data</div>
        <?php foreach ($masterMenus as $menu): ?>
            <a href="/<?= esc($menu['link_app']) ?>" class="nav-item <?= (uri_string() === $menu['link_app']) ? 'active' : '' ?>">
                <i class="ti ti-<?= $menu['appid'] === 'masterkaryawan' ? 'users' : 'first-aid-kit' ?>"></i>
                <?= esc($menu['appname']) ?>
            </a>
        <?php endforeach; ?>
        <?php endif; ?>

        <?php if (!empty($systemMenus)): ?>
        <div class="nav-section" style="margin-top:8px;">System</div>
        <?php foreach ($systemMenus as $menu): ?>
            <a href="/<?= esc($menu['link_app']) ?>" class="nav-item <?= (uri_string() === $menu['link_app']) ? 'active' : '' ?>">
                <i class="ti ti-shield-lock"></i>
                <?= esc($menu['appname']) ?>
            </a>
        <?php endforeach; ?>
        <?php endif; ?>
    </nav>

    <div class="sidebar-footer">
        <?php
        $nama     = session()->get('user_nama') ?? '';
        $initials = strtoupper(substr($nama, 0, 2));
        ?>
        <a href="/logout" class="user-card">
            <div class="avatar"><?= $initials ?></div>
            <div class="user-info">
                <div class="user-name"><?= esc($nama) ?></div>
                <div class="user-role"><?= esc(session()->get('user_role') ?? '') ?></div>
            </div>
            <i class="ti ti-logout" style="font-size: 15px; color: #9ca3af;"></i>
        </a>
    </div>
</div>

<div class="main-wrapper">
    <div class="topbar">
        <div class="topbar-left">
            <button class="btn-hamburger" id="hamburgerBtn" onclick="toggleSidebar()" aria-label="Toggle menu">
                <i class="ti ti-menu-2"></i>
            </button>
            <span class="page-title"><?= $title ?? 'HRIS' ?></span>
        </div>
        <div class="topbar-right">
            <span class="topbar-date"><?= date('l, d F Y') ?></span>
        </div>
    </div>

    <div class="content">
        <?= $this->renderSection('content') ?>
    </div>
</div>

<script>
    function toggleSidebar() {
        const sidebar  = document.getElementById('sidebar');
        const overlay  = document.getElementById('sidebarOverlay');
        sidebar.classList.toggle('open');
        overlay.classList.toggle('show');
    }

    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('sidebarOverlay').classList.remove('show');
    }

    // Tutup sidebar otomatis kalau resize ke desktop
    window.addEventListener('resize', () => {
        if (window.innerWidth > 768) closeSidebar();
    });
</script>

</body>
</html>