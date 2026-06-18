<?php $pageTitle = 'Masuk'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Pustaka</title>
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
            <h2>Selamat datang kembali!</h2>
            <p>Temukan ribuan koleksi buku pilihan dan nikmati kemudahan peminjaman dari mana saja.</p>
            <div class="auth-features">
                <div class="auth-feature"><i class="bi bi-check-circle-fill"></i> Katalog buku lengkap</div>
                <div class="auth-feature"><i class="bi bi-check-circle-fill"></i> Peminjaman online mudah</div>
                <div class="auth-feature"><i class="bi bi-check-circle-fill"></i> Notifikasi jatuh tempo</div>
            </div>
        </div>
    </div>
    <div class="auth-right">
        <div class="auth-card">
            <div class="auth-brand-mobile d-lg-none"><i class="bi bi-book-half"></i> Pustaka</div>
            <h1 class="auth-title">Masuk</h1>
            <p class="auth-subtitle">Belum punya akun? <a href="<?= BASE_URL ?>/register">Daftar sekarang</a></p>

            <?php require BASE_PATH . '/app/views/components/alert.php'; ?>

            <form action="<?= BASE_URL ?>/login" method="POST">
                <div class="form-group mb-3">
                    <label class="form-label">Email</label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-envelope input-icon"></i>
                        <input type="email" name="email" class="form-control input-with-icon"
                               placeholder="nama@email.com" required autofocus
                               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                    </div>
                </div>
                <div class="form-group mb-4">
                    <label class="form-label">Password</label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-lock input-icon"></i>
                        <input type="password" name="password" id="passwordInput"
                               class="form-control input-with-icon" placeholder="••••••••" required>
                        <button type="button" class="password-toggle" onclick="togglePassword('passwordInput', this)">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100 btn-auth">
                    <i class="bi bi-box-arrow-in-right me-2"></i> Masuk
                </button>
            </form>

            <div class="auth-divider"><span>atau coba dengan akun demo</span></div>
            <div class="demo-accounts">
                <button class="demo-btn" onclick="fillDemo('admin@perpus.com','password123')">
                    <i class="bi bi-shield-lock"></i> Admin
                </button>
                <button class="demo-btn" onclick="fillDemo('budi@email.com','password123')">
                    <i class="bi bi-person"></i> Anggota
                </button>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/js/main.js"></script>
<script>
function fillDemo(email, pass) {
    document.querySelector('input[name="email"]').value = email;
    document.querySelector('input[name="password"]').value = pass;
}
</script>
</body>
</html>
