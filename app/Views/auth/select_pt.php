<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="min-vh-100 d-flex align-items-center justify-content-center">
    <div class="col-md-5 col-lg-4">
        <div class="text-center mb-4">
            <h3 class="fw-bold">HRIS</h3>
            <p class="text-muted">Pilih perusahaan untuk melanjutkan</p>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <div class="card p-4">
            <form action="/auth/select-pt" method="POST">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Pilih PT</label>
                    <select name="pt" class="form-select form-select-lg" required>
                        <option value="" disabled selected>-- Pilih Perusahaan --</option>
                        <?php foreach ($ptList as $key => $pt): ?>
                            <option value="<?= $key ?>">
                                <?= esc($pt['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-primary btn-lg">
                        Lanjutkan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>