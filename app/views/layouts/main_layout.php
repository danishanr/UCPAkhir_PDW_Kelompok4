<?php
$cartCount = 0;
if (SessionHelper::isLoggedIn()) {
    $cartModel = new CartModel();
    $cartCount = $cartModel->countByUser(SessionHelper::getUserId());
}
$user = SessionHelper::getUserData();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Perpustakaan Digital' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="<?= BASE_URL ?>/css/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-main sticky-top">
    <div class="container">
        <a class="navbar-brand" href="<?= BASE_URL ?>">
            <i class="bi bi-book-half"></i> Pustaka
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?= (strpos($_GET['url'] ?? '', 'katalog') !== false || empty($_GET['url'])) ? 'active' : '' ?>" href="<?= BASE_URL ?>/katalog">
                        <i class="bi bi-grid"></i> Katalog
                    </a>
                </li>
                <?php if (SessionHelper::isLoggedIn()): ?>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($_GET['url'] ?? '', 'peminjaman') !== false ? 'active' : '' ?>" href="<?= BASE_URL ?>/peminjaman/riwayat">
                        <i class="bi bi-clock-history"></i> Riwayat
                    </a>
                </li>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav ms-auto align-items-center gap-2">
                <?php if (SessionHelper::isLoggedIn()): ?>
                    <?php if (SessionHelper::isAdmin()): ?>
                    <li class="nav-item">
                        <a class="btn btn-sm btn-outline-primary" href="<?= BASE_URL ?>/admin/dashboard">
                            <i class="bi bi-speedometer2 me-1"></i> Admin Panel
                        </a>
                    </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link cart-btn" href="<?= BASE_URL ?>/cart">
                            <i class="bi bi-bag"></i>
                            <?php if ($cartCount > 0): ?>
                                <span class="cart-badge"><?= $cartCount ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle user-menu" href="#" data-bs-toggle="dropdown">
                            <span class="user-avatar"><?= strtoupper(substr($user['nama'], 0, 1)) ?></span>
                            <?= htmlspecialchars($user['nama']) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><span class="dropdown-item-text text-muted small"><?= htmlspecialchars($user['email']) ?></span></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>/logout"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="btn btn-outline-primary btn-sm" href="<?= BASE_URL ?>/login">Masuk</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary btn-sm" href="<?= BASE_URL ?>/register">Daftar</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main class="main-content">
    <div class="container py-4">
        <?php require BASE_PATH . '/app/views/components/alert.php'; ?>
        <?= $content ?? '' ?>
    </div>
</main>

<footer class="site-footer">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <span class="footer-brand"><i class="bi bi-book-half"></i> Pustaka</span>
                <span class="text-muted ms-2 small">Sistem Informasi Perpustakaan Digital</span>
            </div>
            <div class="col-md-6 text-md-end">
                <span class="text-muted small">&copy; <?= date('Y') ?> Pustaka. All rights reserved.</span>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/js/main.js"></script>
</body>
</html>
