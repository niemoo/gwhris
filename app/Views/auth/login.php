<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="min-vh-100 d-flex align-items-center justify-content-center">
    <div class="col-md-5 col-lg-4">
        <div class="text-center mb-4">
            <h3 class="fw-bold">HRIS</h3>
            <p class="text-muted">
                Login ke <strong><?= esc(session()->get('selected_pt_name')) ?></strong>
            </p>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <div class="card p-4">
            <form action="/auth/login" method="POST">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="Masukkan email"
                        value="<?= old('email') ?>"
                        required
                        autofocus
                    >
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        required
                    >
                </div>
                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-primary btn-lg">
                        Login
                    </button>
                </div>
            </form>
        </div>

        <div class="text-center mt-3">
            <a href="/" class="text-muted small">← Ganti Perusahaan</a>
        </div>
    </div>
</div>

<?= $this->endSection() ?>