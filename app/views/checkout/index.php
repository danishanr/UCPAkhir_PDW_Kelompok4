<?php
$pageTitle = 'Checkout';
ob_start();
$minDate = date('Y-m-d');
$maxDate = date('Y-m-d', strtotime('+30 days'));
?>
<div class="page-header">
    <div>
        <h2><i class="bi bi-bag-check me-2"></i>Checkout Peminjaman</h2>
        <p>Lengkapi informasi peminjaman kamu</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="checkout-card">
            <h5 class="fw-bold mb-4">Detail Peminjaman</h5>
            <form action="<?= BASE_URL ?>/checkout" method="POST">
                <div class="mb-4">
                    <label class="form-label">Tanggal Pengambilan Buku</label>
                    <input type="date" name="tgl_pengambilan" class="form-control"
                           min="<?= $minDate ?>" max="<?= $maxDate ?>"
                           value="<?= $minDate ?>" required id="tglAmbil">
                    <div class="form-text">Pilih tanggal kamu akan mengambil buku di perpustakaan.</div>
                </div>
                <div class="mb-4">
                    <label class="form-label">Estimasi Jatuh Tempo</label>
                    <input type="text" class="form-control bg-light" id="tglJatuhTempo" readonly>
                    <div class="form-text">Otomatis dihitung <?= DURASI_PINJAM_HARI ?> hari setelah tanggal pengambilan.</div>
                </div>

                <div class="mb-4">
                    <h6 class="fw-bold mb-3">Buku yang Dipinjam</h6>
                    <?php foreach ($items as $item): ?>
                        <div class="d-flex align-items-center gap-3 p-3 border rounded-3 mb-2">
                            <?php if (!empty($item['sampul'])): ?>
                                <img src="<?= UPLOAD_SAMPUL_URL . $item['sampul'] ?>" style="width:45px;height:60px;object-fit:cover;border-radius:6px" alt="">
                            <?php else: ?>
                                <div style="width:45px;height:60px" class="d-flex align-items-center justify-content-center bg-light rounded">
                                    <i class="bi bi-book" style="color:#c7d2fe"></i>
                                </div>
                            <?php endif; ?>
                            <div>
                                <div class="fw-600" style="font-size:.9rem"><?= htmlspecialchars($item['judul']) ?></div>
                                <div class="text-muted" style="font-size:.8rem"><?= htmlspecialchars($item['penulis']) ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <button type="submit" class="btn btn-primary btn-auth w-100">
                    <i class="bi bi-bag-check me-2"></i>Buat Peminjaman
                </button>
            </form>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="cart-summary">
            <h5>Ringkasan Biaya</h5>
            <div class="summary-row">
                <span class="text-muted">Jumlah Buku</span>
                <span><?= count($items) ?> buku</span>
            </div>
            <div class="summary-row">
                <span class="text-muted">Deposit/buku</span>
                <span>Rp <?= number_format(DEPOSIT_PER_BUKU, 0, ',', '.') ?></span>
            </div>
            <div class="summary-row total">
                <span>Total Deposit</span>
                <span class="text-primary fw-bold">Rp <?= number_format($total, 0, ',', '.') ?></span>
            </div>
            <div class="deposit-info mt-3">
                <i class="bi bi-shield-check"></i>
                <div style="font-size:.8rem">
                    <strong>Langkah selanjutnya:</strong> Upload bukti transfer deposit ke rekening perpustakaan.
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const tglAmbil     = document.getElementById('tglAmbil');
const tglJatuhTempo = document.getElementById('tglJatuhTempo');
function updateJatuhTempo() {
    if (!tglAmbil.value) return;
    const d = new Date(tglAmbil.value);
    d.setDate(d.getDate() + <?= DURASI_PINJAM_HARI ?>);
    tglJatuhTempo.value = d.toLocaleDateString('id-ID', {day:'2-digit', month:'long', year:'numeric'});
}
tglAmbil.addEventListener('change', updateJatuhTempo);
updateJatuhTempo();
</script>

<?php
$content = ob_get_clean();
require BASE_PATH . '/app/views/layouts/main_layout.php';
?>
