<?php
$pageTitle = 'Riwayat Peminjaman';
ob_start();
$statusLabel = [
    'menunggu_bukti'      => ['label' => 'Menunggu Bukti',      'class' => 'status-menunggu_bukti'],
    'menunggu_verifikasi' => ['label' => 'Menunggu Verifikasi', 'class' => 'status-menunggu_verifikasi'],
    'dipinjam'            => ['label' => 'Dipinjam',            'class' => 'status-dipinjam'],
    'dikembalikan'        => ['label' => 'Dikembalikan',        'class' => 'status-dikembalikan'],
    'terlambat'           => ['label' => 'Terlambat',           'class' => 'status-terlambat'],
];
?>
<div class="page-header">
    <div>
        <h2><i class="bi bi-clock-history me-2"></i>Riwayat Peminjaman</h2>
        <p>Semua transaksi peminjaman kamu</p>
    </div>
    <a href="<?= BASE_URL ?>/katalog" class="btn btn-primary btn-sm">
        <i class="bi bi-plus me-1"></i> Pinjam Buku
    </a>
</div>

<?php if (empty($peminjaman)): ?>
    <div class="empty-state">
        <i class="bi bi-clock-history"></i>
        <h5>Belum Ada Riwayat</h5>
        <p>Kamu belum pernah meminjam buku. Yuk mulai sekarang!</p>
        <a href="<?= BASE_URL ?>/katalog" class="btn btn-primary mt-2">Jelajahi Katalog</a>
    </div>
<?php else: ?>
    <div class="d-flex flex-column gap-3">
        <?php foreach ($peminjaman as $p):
            $buku_list = $detailModel->getByPeminjaman($p['id']);
            $st = $statusLabel[$p['status']] ?? ['label' => $p['status'], 'class' => ''];
        ?>
            <div class="riwayat-card">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                    <div>
                        <div class="fw-bold">Peminjaman #<?= $p['id'] ?></div>
                        <div class="text-muted" style="font-size:.8rem"><?= date('d M Y H:i', strtotime($p['created_at'])) ?></div>
                    </div>
                    <span class="status-badge <?= $st['class'] ?>"><?= $st['label'] ?></span>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-sm-6 col-md-3">
                        <div class="text-muted" style="font-size:.75rem;font-weight:600;text-transform:uppercase">Tgl Pengambilan</div>
                        <div style="font-size:.875rem"><?= $p['tgl_pengambilan'] ? date('d M Y', strtotime($p['tgl_pengambilan'])) : '-' ?></div>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <div class="text-muted" style="font-size:.75rem;font-weight:600;text-transform:uppercase">Jatuh Tempo</div>
                        <div style="font-size:.875rem"><?= $p['tgl_jatuh_tempo'] ? date('d M Y', strtotime($p['tgl_jatuh_tempo'])) : '-' ?></div>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <div class="text-muted" style="font-size:.75rem;font-weight:600;text-transform:uppercase">Total Deposit</div>
                        <div style="font-size:.875rem;font-weight:600;color:var(--primary)">Rp <?= number_format($p['total_deposit'], 0, ',', '.') ?></div>
                    </div>
                    <?php if ($p['total_denda'] > 0): ?>
                    <div class="col-sm-6 col-md-3">
                        <div class="text-muted" style="font-size:.75rem;font-weight:600;text-transform:uppercase">Denda</div>
                        <div style="font-size:.875rem;font-weight:600;color:var(--danger)">Rp <?= number_format($p['total_denda'], 0, ',', '.') ?></div>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <div class="text-muted mb-2" style="font-size:.8rem;font-weight:600">BUKU DIPINJAM</div>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($buku_list as $b): ?>
                            <span class="badge bg-light text-dark border" style="font-weight:500;font-size:.8rem">
                                <i class="bi bi-book me-1 text-primary"></i><?= htmlspecialchars($b['judul']) ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                </div>

                <?php if ($p['status'] === 'menunggu_bukti'): ?>
                    <a href="<?= BASE_URL ?>/checkout/upload/<?= $p['id'] ?>" class="btn btn-warning btn-sm">
                        <i class="bi bi-upload me-1"></i>Upload Bukti Deposit
                    </a>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php
$content = ob_get_clean();
require BASE_PATH . '/app/views/layouts/main_layout.php';
?>
