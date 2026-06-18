<?php
$pageTitle = 'Upload Bukti Deposit';
ob_start();
?>
<div class="page-header">
    <div>
        <h2><i class="bi bi-upload me-2"></i>Upload Bukti Deposit</h2>
        <p>Peminjaman #<?= $peminjaman['id'] ?></p>
    </div>
</div>

<div class="row g-4 justify-content-center">
    <div class="col-lg-7">
        <div class="checkout-card">
            <div class="deposit-info mb-4">
                <i class="bi bi-bank"></i>
                <div>
                    <div class="fw-bold mb-1">Informasi Pembayaran Deposit</div>
                    <div style="font-size:.85rem">
                        Total: <strong>Rp <?= number_format($peminjaman['total_deposit'], 0, ',', '.') ?></strong><br>
                        Transfer ke: <strong>BCA 1234567890 a/n Perpustakaan Digital</strong>
                    </div>
                </div>
            </div>

            <h6 class="fw-bold mb-3">Buku yang Dipinjam</h6>
            <div class="mb-4">
                <?php foreach ($items as $item): ?>
                    <div class="d-flex align-items-center gap-3 p-2 border-bottom">
                        <i class="bi bi-book text-primary"></i>
                        <div>
                            <div style="font-size:.875rem;font-weight:600"><?= htmlspecialchars($item['judul']) ?></div>
                            <div class="text-muted" style="font-size:.8rem"><?= htmlspecialchars($item['penulis']) ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <form action="<?= BASE_URL ?>/checkout/upload/<?= $peminjaman['id'] ?>" method="POST" enctype="multipart/form-data">
                <div class="mb-4">
                    <label class="form-label fw-bold">Bukti Transfer</label>
                    <div class="upload-zone" id="uploadZone">
                        <i class="bi bi-cloud-upload"></i>
                        <p><strong>Klik atau drag file ke sini</strong><br>
                        JPG, PNG, atau PDF — Maks. 2MB</p>
                    </div>
                    <input type="file" id="buktiFile" name="bukti_deposit"
                           accept=".jpg,.jpeg,.png,.pdf" class="d-none" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 btn-auth">
                    <i class="bi bi-upload me-2"></i>Upload Bukti Deposit
                </button>
            </form>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="cart-summary">
            <h5>Info Peminjaman</h5>
            <div class="summary-row">
                <span class="text-muted">Tgl Pengambilan</span>
                <span><?= date('d M Y', strtotime($peminjaman['tgl_pengambilan'])) ?></span>
            </div>
            <div class="summary-row">
                <span class="text-muted">Jatuh Tempo</span>
                <span><?= date('d M Y', strtotime($peminjaman['tgl_jatuh_tempo'])) ?></span>
            </div>
            <div class="summary-row total">
                <span>Total Deposit</span>
                <span class="text-primary">Rp <?= number_format($peminjaman['total_deposit'], 0, ',', '.') ?></span>
            </div>
            <div class="mt-3 p-3 bg-light rounded-3" style="font-size:.8rem">
                <i class="bi bi-info-circle text-primary me-1"></i>
                Setelah upload, admin akan memverifikasi bukti deposit kamu dalam 1x24 jam.
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require BASE_PATH . '/app/views/layouts/main_layout.php';
?>
