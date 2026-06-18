<?php
if (!SessionHelper::isAdmin()) { RedirectHelper::to('login'); }
$user  = SessionHelper::getUserData();
$route = explode('/', $_GET['url'] ?? '')[1] ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Admin' ?> — Pustaka Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="<?= BASE_URL ?>/css/style.css" rel="stylesheet">
</head>
<body class="admin-body">

<div class="admin-wrapper">
    <!-- Sidebar -->
    <aside class="admin-sidebar">
        <div class="sidebar-brand">
            <i class="bi bi-book-half"></i>
            <span>Pustaka</span>
        </div>
        <div class="sidebar-user">
            <div class="sidebar-avatar"><?= strtoupper(substr($user['nama'], 0, 1)) ?></div>
            <div>
                <div class="sidebar-username"><?= htmlspecialchars($user['nama']) ?></div>
                <div class="sidebar-role">Administrator</div>
            </div>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-label">Menu Utama</div>
            <a href="<?= BASE_URL ?>/admin/dashboard" class="sidebar-link <?= $route === 'dashboard' ? 'active' : '' ?>">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="<?= BASE_URL ?>/admin/buku" class="sidebar-link <?= $route === 'buku' ? 'active' : '' ?>">
                <i class="bi bi-book"></i> Kelola Buku
            </a>
            <div class="nav-label mt-3">Transaksi</div>
            <?php
                $url        = $_GET['url'] ?? '';
                $isDeposit  = $route === 'verifikasi' && strpos($url, 'deposit') !== false;
                $isKonfirm  = ($route === 'verifikasi' && strpos($url, 'peminjaman') !== false) || $route === 'pengembalian';
            ?>
            <a href="<?= BASE_URL ?>/admin/verifikasi/deposit" class="sidebar-link <?= $isDeposit ? 'active' : '' ?>">
                <i class="bi bi-shield-check"></i> Verifikasi Deposit
            </a>
            <a href="<?= BASE_URL ?>/admin/verifikasi/peminjaman" class="sidebar-link <?= $isKonfirm ? 'active' : '' ?>">
                <i class="bi bi-check2-circle"></i> Konfirmasi & Pengembalian
            </a>
            <div class="nav-label mt-3">Akun</div>
            <a href="<?= BASE_URL ?>/logout" class="sidebar-link text-danger">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </nav>
    </aside>

    <!-- Main -->
    <div class="admin-main">
        <header class="admin-topbar">
            <button class="sidebar-toggle d-lg-none" onclick="toggleSidebar()">
                <i class="bi bi-list"></i>
            </button>
            <h1 class="admin-page-title"><?= $pageTitle ?? 'Dashboard' ?></h1>
            <div class="ms-auto d-flex align-items-center gap-3">
                <span class="text-muted small d-none d-md-block"><?= date('d M Y') ?></span>
            </div>
        </header>
        <div class="admin-content">
            <?php require BASE_PATH . '/app/views/components/alert.php'; ?>
            <?= $content ?? '' ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/js/main.js"></script>
<script>
function toggleSidebar() {
    document.querySelector('.admin-sidebar').classList.toggle('show');
}
</script>
</body>
</html>
