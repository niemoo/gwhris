<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Perusahaan — HRIS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body { background: #f5f6fa; font-family: 'Inter', sans-serif; }
        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .auth-box { width: 100%; max-width: 380px; }
        .auth-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 24px;
        }
        .auth-logo-icon {
            width: 36px; height: 36px;
            background: #185FA5;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
        }
        .auth-logo-icon i { color: #fff; font-size: 18px; }
        .auth-logo-text { font-size: 18px; font-weight: 500; color: #111; }
        .auth-card {
            background: #fff;
            border: 0.5px solid #e5e7eb;
            border-radius: 12px;
            padding: 28px;
        }
        .auth-card h2 {
            font-size: 15px;
            font-weight: 500;
            color: #111;
            margin-bottom: 4px;
        }
        .auth-card p {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 20px;
        }
        .form-label { font-size: 12px; font-weight: 500; color: #374151; }
        .form-control, .form-select {
            font-size: 13px;
            border: 0.5px solid #d1d5db;
            border-radius: 8px;
            padding: 10px 12px;
            color: #111;
        }
        .form-control:focus, .form-select:focus {
            border-color: #185FA5;
            box-shadow: 0 0 0 3px rgba(24,95,165,0.1);
        }
        .btn-primary-custom {
            width: 100%;
            padding: 10px;
            background: #185FA5;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.15s;
        }
        .btn-primary-custom:hover { background: #0C447C; }
        .alert-error {
            background: #FCEBEB;
            border: 0.5px solid #F7C1C1;
            color: #A32D2D;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 12px;
            margin-bottom: 16px;
        }
    </style>
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-box">
        <div class="auth-logo">
            <div class="auth-logo-icon"><i class="ti ti-building-factory-2"></i></div>
            <span class="auth-logo-text">HRIS</span>
        </div>

        <div class="auth-card">
            <h2>Pilih Perusahaan</h2>
            <p>Pilih perusahaan untuk melanjutkan ke login</p>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert-error">
                    <i class="ti ti-alert-circle"></i>
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="/auth/select-pt" method="POST">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Perusahaan</label>
                    <select name="pt" class="form-select" required>
                        <option value="" disabled selected>-- Pilih Perusahaan --</option>
                        <?php foreach ($ptList as $key => $pt): ?>
                            <option value="<?= $key ?>"><?= esc($pt['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn-primary-custom mt-2">
                    Lanjutkan <i class="ti ti-arrow-right"></i>
                </button>
            </form>
        </div>
    </div>
</div>
</body>
</html>