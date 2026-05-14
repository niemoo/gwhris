<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand fw-bold">HRIS</span>
        <div class="ms-auto d-flex align-items-center gap-3">
            <span class="text-white small">
                <?= esc($pt_name) ?> &nbsp;|&nbsp; <?= esc($user_nama) ?>
            </span>
            <a href="/logout" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="card p-4">
        <h5 class="fw-bold">Selamat datang, <?= esc($user_nama) ?>! 👋</h5>
        <p class="text-muted">Anda login sebagai karyawan di <strong><?= esc($pt_name) ?></strong></p>
    </div>
</div>

<?= $this->endSection() ?>