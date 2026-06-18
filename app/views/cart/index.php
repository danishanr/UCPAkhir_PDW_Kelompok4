<?php
$pageTitle = 'Keranjang Pinjam';
ob_start();
?>
<div class="page-header">
    <div>
        <h2><i class="bi bi-bag me-2"></i>Keranjang Pinjam</h2>
        <p>Maksimal <?= MAX_BUKU_KERANJANG ?> buku per peminjaman</p>
    </div>
    <a href="<?= BASE_URL ?>/katalog" class="btn btn-outline-primary btn-sm">
        <i class="bi bi-plus me-1"></i> Tambah Buku
    </a>
</div>

<?php if (empty($items)): ?>
    <div class="empty-state">
        <i class="bi bi-bag"></i>
        <h5>Keranjang Kosong</h5>
        <p>Belum ada buku di keranjangmu. Yuk jelajahi katalog!</p>
        <a href="<?= BASE_URL ?>/katalog" class="btn btn-primary mt-2">Jelajahi Katalog</a>
    </div>
<?php else: ?>
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="d-flex flex-column gap-3">
                <?php foreach ($items as $item): ?>
                    <div class="cart-item">
                        <?php if (!empty($item['sampul'])): ?>
                            <img src="<?= UPLOAD_SAMPUL_URL . $item['sampul'] ?>" class="cart-item-img" alt="">
                        <?php else: ?>
                            <div class="cart-item-img d-flex align-items-center justify-content-center bg-light rounded">
                                <i class="bi bi-book" style="font-size:1.5rem;color:#c7d2fe"></i>
                            </div>
                        <?php endif; ?>
                        <div class="cart-item-info">
                            <div class="cart-item-title"><?= htmlspecialchars($item['judul']) ?></div>
                            <div class="cart-item-author"><?= htmlspecialchars($item['penulis']) ?></div>
                            <span class="badge-category mt-1 d-inline-block"><?= htmlspecialchars($item['kategori'] ?? '-') ?></span>
                        </div>
                        <div class="ms-auto text-end">
                            <div class="text-primary fw-bold mb-2">Rp <?= number_format(DEPOSIT_PER_BUKU, 0, ',', '.') ?></div>
                            <a href="<?= BASE_URL ?>/cart/remove/<?= $item['id'] ?>"
                               class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Hapus buku ini dari keranjang?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="cart-summary">
                <h5>Ringkasan</h5>
                <div class="summary-row">
                    <span class="text-muted">Jumlah Buku</span>
                    <span><?= count($items) ?> buku</span>
                </div>
                <div class="summary-row">
                    <span class="text-muted">Deposit/buku</span>
                    <span>Rp <?= number_format(DEPOSIT_PER_BUKU, 0, ',', '.') ?></span>
                </div>
                <div class="summary-row">
                    <span class="text-muted">Durasi pinjam</span>
                    <span><?= DURASI_PINJAM_HARI ?> hari</span>
                </div>
                <div class="summary-row total">
                    <span>Total Deposit</span>
                    <span class="text-primary">Rp <?= number_format($total, 0, ',', '.') ?></span>
                </div>

                <div class="deposit-info mt-3">
                    <i class="bi bi-info-circle"></i>
                    <div style="font-size:.8rem">
                        Deposit dikembalikan setelah buku dikembalikan tepat waktu.
                    </div>
                </div>

                <a href="<?= BASE_URL ?>/checkout" class="btn btn-primary w-100 mt-3">
                    <i class="bi bi-arrow-right me-2"></i>Lanjut Checkout
                </a>
                <a href="<?= BASE_URL ?>/katalog" class="btn btn-outline-secondary w-100 mt-2">
                    Tambah Buku Lagi
                </a>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php
$content = ob_get_clean();
require BASE_PATH . '/app/views/layouts/main_layout.php';
?>
