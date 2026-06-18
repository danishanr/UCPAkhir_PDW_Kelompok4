<?php
// $buku array required
$sampulUrl = !empty($buku['sampul'])
    ? UPLOAD_SAMPUL_URL . $buku['sampul']
    : BASE_URL . '/img/no-cover.png';
?>
<div class="book-card h-100">
    <div class="book-cover">
        <img src="<?= $sampulUrl ?>" alt="<?= htmlspecialchars($buku['judul']) ?>" loading="lazy">
        <?php if ($buku['stok'] == 0): ?>
            <span class="stock-badge out">Habis</span>
        <?php elseif ($buku['stok'] <= 2): ?>
            <span class="stock-badge low">Sisa <?= $buku['stok'] ?></span>
        <?php else: ?>
            <span class="stock-badge available">Tersedia</span>
        <?php endif; ?>
    </div>
    <div class="book-info">
        <div class="book-genre"><?= htmlspecialchars($buku['genre'] ?? $buku['kategori'] ?? '-') ?></div>
        <h3 class="book-title"><?= htmlspecialchars($buku['judul']) ?></h3>
        <p class="book-author"><i class="bi bi-person"></i> <?= htmlspecialchars($buku['penulis']) ?></p>
        <div class="book-actions">
            <a href="<?= BASE_URL ?>/katalog/detail/<?= $buku['id'] ?>" class="btn btn-sm btn-outline-primary">Detail</a>
            <?php if (SessionHelper::isLoggedIn() && $buku['stok'] > 0): ?>
                <a href="<?= BASE_URL ?>/cart/add/<?= $buku['id'] ?>" class="btn btn-sm btn-primary">
                    <i class="bi bi-bag-plus"></i>
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>
