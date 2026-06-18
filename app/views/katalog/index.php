<?php
$pageTitle = 'Katalog Buku';
ob_start();
?>
<div class="katalog-header">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h1><i class="bi bi-grid me-2"></i>Katalog Buku</h1>
            <p>Temukan koleksi buku pilihan perpustakaan kami</p>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <span class="badge bg-white text-primary fw-bold fs-6"><?= count($buku) ?> Buku</span>
        </div>
    </div>
</div>

<div class="filter-bar">
    <form method="GET" action="<?= BASE_URL ?>/katalog" class="row g-2 align-items-center">
        <div class="col-md-5">
            <div class="input-icon-wrap">
                <i class="bi bi-search input-icon"></i>
                <input type="text" name="search" class="form-control input-with-icon"
                       placeholder="Cari judul atau penulis..." value="<?= htmlspecialchars($filters['search']) ?>">
            </div>
        </div>
        <div class="col-md-3">
            <select name="kategori" class="form-select">
                <option value="">Semua Kategori</option>
                <?php foreach ($kategoris as $k): ?>
                    <option value="<?= $k ?>" <?= $filters['kategori'] === $k ? 'selected' : '' ?>><?= $k ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <select name="genre" class="form-select">
                <option value="">Semua Genre</option>
                <?php foreach ($genres as $g): ?>
                    <option value="<?= $g ?>" <?= $filters['genre'] === $g ? 'selected' : '' ?>><?= $g ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-fill"><i class="bi bi-search"></i></button>
            <a href="<?= BASE_URL ?>/katalog" class="btn btn-outline-secondary"><i class="bi bi-x"></i></a>
        </div>
    </form>
</div>

<?php if (empty($buku)): ?>
    <div class="empty-state">
        <i class="bi bi-search"></i>
        <h5>Tidak ada buku ditemukan</h5>
        <p>Coba ubah kata kunci atau filter pencarian kamu.</p>
        <a href="<?= BASE_URL ?>/katalog" class="btn btn-primary mt-2">Reset Filter</a>
    </div>
<?php else: ?>
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
        <?php foreach ($buku as $b): ?>
            <div class="col">
                <?php $buku_item = $b; ?>
                <div class="book-card h-100">
                    <div class="book-cover">
                        <?php if (!empty($b['sampul'])): ?>
                            <img src="<?= UPLOAD_SAMPUL_URL . $b['sampul'] ?>" alt="<?= htmlspecialchars($b['judul']) ?>" loading="lazy">
                        <?php else: ?>
                            <div class="d-flex align-items-center justify-content-center h-100">
                                <i class="bi bi-book" style="font-size:3rem;color:#c7d2fe"></i>
                            </div>
                        <?php endif; ?>
                        <?php if ($b['stok'] == 0): ?>
                            <span class="stock-badge out">Habis</span>
                        <?php elseif ($b['stok'] <= 2): ?>
                            <span class="stock-badge low">Sisa <?= $b['stok'] ?></span>
                        <?php else: ?>
                            <span class="stock-badge available">Tersedia</span>
                        <?php endif; ?>
                    </div>
                    <div class="book-info">
                        <div class="book-genre"><?= htmlspecialchars($b['genre'] ?? $b['kategori'] ?? '-') ?></div>
                        <h3 class="book-title"><?= htmlspecialchars($b['judul']) ?></h3>
                        <p class="book-author"><i class="bi bi-person"></i> <?= htmlspecialchars($b['penulis']) ?></p>
                        <div class="book-actions">
                            <a href="<?= BASE_URL ?>/katalog/detail/<?= $b['id'] ?>" class="btn btn-sm btn-outline-primary">Detail</a>
                            <?php if (SessionHelper::isLoggedIn() && $b['stok'] > 0): ?>
                                <a href="<?= BASE_URL ?>/cart/add/<?= $b['id'] ?>" class="btn btn-sm btn-primary">
                                    <i class="bi bi-bag-plus"></i>
                                </a>
                            <?php elseif (!SessionHelper::isLoggedIn()): ?>
                                <a href="<?= BASE_URL ?>/login" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-lock"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php
$content = ob_get_clean();
require BASE_PATH . '/app/views/layouts/main_layout.php';
?>
