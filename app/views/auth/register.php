<?php $pageTitle = 'Daftar'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — Pustaka</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="<?= BASE_URL ?>/css/style.css" rel="stylesheet">
</head>
<body class="auth-body">
<div class="auth-wrapper">
    <div class="auth-left d-none d-lg-flex">
        <div class="auth-left-content">
            <div class="auth-brand"><i class="bi bi-book-half"></i> Pustaka</div>
            <h2>Bergabung dengan Pustaka!</h2>
            <p>Daftarkan diri dan dapatkan akses ke ribuan koleksi buku pilihan perpustakaan kami.</p>
            <div class="auth-features">
                <div class="auth-feature"><i class="bi bi-check-circle-fill"></i> Gratis selamanya</div>
                <div class="auth-feature"><i class="bi bi-check-circle-fill"></i> Pinjam hingga 3 buku sekaligus</div>
                <div class="auth-feature"><i class="bi bi-check-circle-fill"></i> Riwayat peminjaman lengkap</div>
            </div>
        </div>
    </div>
    <div class="auth-right">
        <div class="auth-card">
            <div class="auth-brand-mobile d-lg-none"><i class="bi bi-book-half"></i> Pustaka</div>
            <h1 class="auth-title">Buat Akun</h1>
            <p class="auth-subtitle">Sudah punya akun? <a href="<?= BASE_URL ?>/login">Masuk di sini</a></p>

            <?php require BASE_PATH . '/app/views/components/alert.php'; ?>

            <form action="<?= BASE_URL ?>/register" method="POST">
                <div class="form-group mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-person input-icon"></i>
                        <input type="text" name="nama" class="form-control input-with-icon"
                               placeholder="Nama lengkap kamu" required autofocus
                               value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>">
                    </div>
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">Email</label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-envelope input-icon"></i>
                        <input type="email" name="email" class="form-control input-with-icon"
                               placeholder="nama@email.com" required
                               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                    </div>
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-lock input-icon"></i>
                        <input type="password" name="password" id="passInput"
                               class="form-control input-with-icon" placeholder="Min. 6 karakter" required>
                        <button type="button" class="password-toggle" onclick="togglePassword('passInput', this)">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>
                <div class="form-group mb-4">
                    <label class="form-label">Konfirmasi Password</label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-lock-fill input-icon"></i>
                        <input type="password" name="confirm_password" id="confirmInput"
                               class="form-control input-with-icon" placeholder="Ulangi password" required>
                        <button type="button" class="password-toggle" onclick="togglePassword('confirmInput', this)">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100 btn-auth">
                    <i class="bi bi-person-plus me-2"></i> Buat Akun
                </button>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/js/main.js"></script>
</body>
</html>
