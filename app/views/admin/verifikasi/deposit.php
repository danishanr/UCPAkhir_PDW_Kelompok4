<?php
$pageTitle = 'Verifikasi Deposit';
ob_start();
?>
<div class="page-header">
    <div>
        <h2>Verifikasi Deposit</h2>
        <p><?= count($buktiList) ?> bukti menunggu verifikasi</p>
    </div>
</div>

<?php if (empty($buktiList)): ?>
    <div class="empty-state">
        <i class="bi bi-shield-check"></i>
        <h5>Semua Beres!</h5>
        <p>Tidak ada bukti deposit yang perlu diverifikasi.</p>
    </div>
<?php else: ?>
    <div class="d-flex flex-column gap-3">
        <?php foreach ($buktiList as $b): ?>
            <div class="checkout-card">
                <div class="row align-items-center g-3">
                    <div class="col-md-3">
                        <?php
                        $ext = pathinfo($b['file_path'], PATHINFO_EXTENSION);
                        if (in_array(strtolower($ext), ['jpg','jpeg','png'])):
                        ?>
                            <img src="<?= UPLOAD_BUKTI_URL . $b['file_path'] ?>"
                                 class="img-fluid rounded" style="max-height:180px;width:100%;object-fit:cover" alt="Bukti">
                        <?php else: ?>
                            <div class="d-flex align-items-center justify-content-center bg-light rounded" style="height:120px">
                                <div class="text-center">
                                    <i class="bi bi-file-pdf" style="font-size:2.5rem;color:#ef4444"></i>
                                    <div class="small text-muted mt-1">PDF Document</div>
                                    <a href="<?= UPLOAD_BUKTI_URL . $b['file_path'] ?>" target="_blank" class="btn btn-sm btn-outline-danger mt-1">Buka PDF</a>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-5">
                        <div class="fw-bold mb-1"><?= htmlspecialchars($b['nama_user']) ?></div>
                        <div class="text-muted small mb-2">Peminjaman #<?= $b['id_peminjaman'] ?></div>
                        <div class="summary-row">
                            <span class="text-muted">Total Deposit</span>
                            <span class="fw-bold text-primary">Rp <?= number_format($b['total_deposit'],0,',','.') ?></span>
                        </div>
                        <div class="summary-row">
                            <span class="text-muted">Diupload</span>
                            <span><?= date('d M Y H:i', strtotime($b['created_at'])) ?></span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <form action="<?= BASE_URL ?>/admin/verifikasi/deposit/<?= $b['id'] ?>" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Catatan (opsional)</label>
                                <textarea name="catatan" class="form-control" rows="2" placeholder="Catatan untuk anggota..."></textarea>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" name="status" value="verified" class="btn btn-success">
                                    <i class="bi bi-check-circle me-1"></i> Verifikasi
                                </button>
                                <button type="submit" name="status" value="rejected" class="btn btn-outline-danger"
                                        onclick="return confirm('Yakin ingin menolak bukti deposit ini?')">
                                    <i class="bi bi-x-circle me-1"></i> Tolak
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php
$content = ob_get_clean();
require BASE_PATH . '/app/views/layouts/admin_layout.php';
?>
