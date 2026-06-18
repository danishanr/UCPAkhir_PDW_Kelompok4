<?php
$pageTitle = htmlspecialchars($buku['judul']);
ob_start();
?>
<div class="mb-3">
    <a href="<?= BASE_URL ?>/katalog" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog
    </a>
</div>

<div class="row g-4">
    <div class="col-md-3">
        <div class="buku-detail-cover">
            <?php if (!empty($buku['sampul'])): ?>
                <img src="<?= UPLOAD_SAMPUL_URL . $buku['sampul'] ?>" alt="<?= htmlspecialchars($buku['judul']) ?>">
            <?php else: ?>
                <div class="d-flex align-items-center justify-content-center h-100" style="min-height:300px">
                    <i class="bi bi-book" style="font-size:5rem;color:#c7d2fe"></i>
                </div>
            <?php endif; ?>
        </div>
        <div class="mt-3 d-grid gap-2">
            <?php if ($buku['stok'] > 0): ?>
                <?php if (SessionHelper::isLoggedIn()): ?>
                    <a href="<?= BASE_URL ?>/cart/add/<?= $buku['id'] ?>" class="btn btn-primary">
                        <i class="bi bi-bag-plus me-2"></i>Tambah ke Keranjang
                    </a>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/login" class="btn btn-primary">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Login untuk Pinjam
                    </a>
                <?php endif; ?>
            <?php else: ?>
                <button class="btn btn-secondary" disabled>Stok Habis</button>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-md-9">
        <div class="checkout-card mb-4">
            <?php if (!empty($buku['kategori'])): ?>
                <span class="badge-category mb-2 d-inline-block"><?= htmlspecialchars($buku['kategori']) ?></span>
            <?php endif; ?>
            <h1 style="font-size:1.6rem;font-weight:800"><?= htmlspecialchars($buku['judul']) ?></h1>
            <p class="text-muted mb-3"><i class="bi bi-person me-1"></i><?= htmlspecialchars($buku['penulis']) ?></p>

            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="text-muted" style="font-size:.75rem;font-weight:600;text-transform:uppercase">Penerbit</div>
                    <div style="font-size:.875rem;font-weight:500"><?= htmlspecialchars($buku['penerbit'] ?? '-') ?></div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="text-muted" style="font-size:.75rem;font-weight:600;text-transform:uppercase">Tahun</div>
                    <div style="font-size:.875rem;font-weight:500"><?= htmlspecialchars($buku['tahun_terbit'] ?? '-') ?></div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="text-muted" style="font-size:.75rem;font-weight:600;text-transform:uppercase">Genre</div>
                    <div style="font-size:.875rem;font-weight:500"><?= htmlspecialchars($buku['genre'] ?? '-') ?></div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="text-muted" style="font-size:.75rem;font-weight:600;text-transform:uppercase">Stok</div>
                    <div style="font-size:.875rem;font-weight:600;color:<?= $buku['stok'] > 0 ? 'var(--success)' : 'var(--danger)' ?>">
                        <?= $buku['stok'] > 0 ? $buku['stok'] . ' tersedia' : 'Habis' ?>
                    </div>
                </div>
            </div>

            <?php if (!empty($buku['deskripsi'])): ?>
                <div>
                    <h6 class="fw-700 mb-2">Deskripsi</h6>
                    <p class="text-muted" style="line-height:1.7;font-size:.9rem"><?= nl2br(htmlspecialchars($buku['deskripsi'])) ?></p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Ulasan -->
        <div class="checkout-card">
            <h5 class="fw-bold mb-1">Ulasan Pembaca</h5>
            <?php if ($ratingRata > 0): ?>
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span style="font-size:1.5rem;font-weight:800;color:var(--warning)"><?= $ratingRata ?></span>
                    <div>
                        <?php for($i=1;$i<=5;$i++): ?>
                            <i class="bi bi-star<?= $i <= $ratingRata ? '-fill' : '' ?>" style="color:#f59e0b;font-size:.85rem"></i>
                        <?php endfor; ?>
                        <div class="text-muted" style="font-size:.75rem"><?= count($ulasan) ?> ulasan</div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (SessionHelper::isLoggedIn() && !(new UlasanModel())->sudahUlasan(SessionHelper::getUserId(), $buku['id'])): ?>
                <form action="<?= BASE_URL ?>/ulasan/store" method="POST" class="mb-4 p-3 bg-light rounded-3">
                    <h6 class="fw-bold mb-3">Tulis Ulasan</h6>
                    <input type="hidden" name="id_buku" value="<?= $buku['id'] ?>">
                    <div class="mb-3">
                        <label class="form-label">Rating</label>
                        <div class="star-rating">
                            <?php for($i=5;$i>=1;$i--): ?>
                                <input type="radio" name="rating" id="star<?= $i ?>" value="<?= $i ?>">
                                <label for="star<?= $i ?>"><i class="bi bi-star-fill"></i></label>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <div class="mb-3">
                        <textarea name="komentar" class="form-control" rows="3" placeholder="Bagikan pengalaman membacamu..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">Kirim Ulasan</button>
                </form>
            <?php endif; ?>

            <?php if (empty($ulasan)): ?>
                <div class="empty-state py-3">
                    <i class="bi bi-chat-square-text" style="font-size:2rem"></i>
                    <p class="mb-0">Belum ada ulasan untuk buku ini.</p>
                </div>
            <?php else: ?>
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($ulasan as $u): ?>
                        <div class="p-3 border rounded-3">
                            <div class="d-flex justify-content-between align-items-start mb-1">
                                <strong style="font-size:.875rem"><?= htmlspecialchars($u['nama_user']) ?></strong>
                                <div>
                                    <?php for($i=1;$i<=5;$i++): ?>
                                        <i class="bi bi-star<?= $i <= $u['rating'] ? '-fill' : '' ?>" style="color:#f59e0b;font-size:.75rem"></i>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <p style="font-size:.85rem;color:var(--text-secondary);margin:0"><?= htmlspecialchars($u['komentar']) ?></p>
                            <div class="text-muted mt-1" style="font-size:.75rem"><?= date('d M Y', strtotime($u['created_at'])) ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require BASE_PATH . '/app/views/layouts/main_layout.php';
?>
