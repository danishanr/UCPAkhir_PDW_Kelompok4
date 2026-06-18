<?php
$pageTitle = 'Pengembalian Buku';
ob_start();
$today = date('Y-m-d');
?>
<div class="page-header">
    <div>
        <h2>Pengembalian Buku</h2>
        <p>Daftar buku yang sedang dipinjam</p>
    </div>
</div>

<?php if (empty($peminjaman)): ?>
    <div class="empty-state">
        <i class="bi bi-arrow-return-left"></i>
        <h5>Tidak Ada Buku Dipinjam</h5>
        <p>Semua buku sudah dikembalikan.</p>
    </div>
<?php else: ?>
    <div class="d-flex flex-column gap-3">
        <?php foreach ($peminjaman as $p):
            $items    = $detailModel->getByPeminjaman($p['id']);
            $isLate   = $today > $p['tgl_jatuh_tempo'];
            $denda    = $isLate ? DendaHelper::hitungDenda($p['tgl_jatuh_tempo'], $today) : 0;
            $hariLate = $isLate ? (new DateTime($p['tgl_jatuh_tempo']))->diff(new DateTime($today))->days : 0;
        ?>
            <div class="checkout-card <?= $isLate ? 'border-danger' : '' ?>" style="<?= $isLate ? 'border-color:var(--danger)!important' : '' ?>">
                <?php if ($isLate): ?>
                    <div class="alert alert-danger py-2 mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <span>Terlambat <strong><?= $hariLate ?> hari</strong> — Denda: <strong>Rp <?= number_format($denda,0,',','.') ?></strong></span>
                    </div>
                <?php endif; ?>

                <div class="row align-items-center g-3">
                    <div class="col-md-7">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <div class="fw-bold"><?= htmlspecialchars($p['nama_user']) ?></div>
                                <div class="text-muted small">Peminjaman #<?= $p['id'] ?></div>
                            </div>
                            <span class="status-badge <?= $isLate ? 'status-terlambat' : 'status-dipinjam' ?>">
                                <?= $isLate ? 'Terlambat' : 'Dipinjam' ?>
                            </span>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <div class="text-muted" style="font-size:.75rem;font-weight:600;text-transform:uppercase">Tgl Pinjam</div>
                                <div style="font-size:.875rem"><?= $p['tgl_pinjam'] ? date('d M Y', strtotime($p['tgl_pinjam'])) : '-' ?></div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted" style="font-size:.75rem;font-weight:600;text-transform:uppercase">Jatuh Tempo</div>
                                <div style="font-size:.875rem;color:<?= $isLate ? 'var(--danger)' : 'inherit' ?>;font-weight:<?= $isLate ? '700' : '400' ?>">
                                    <?= date('d M Y', strtotime($p['tgl_jatuh_tempo'])) ?>
                                </div>
                            </div>
                        </div>
                        <div class="mb-2 text-muted" style="font-size:.8rem;font-weight:600">BUKU:</div>
                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach ($items as $item): ?>
                                <span class="badge bg-light text-dark border" style="font-size:.8rem">
                                    <i class="bi bi-book me-1 text-primary"></i><?= htmlspecialchars($item['judul']) ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <?php if ($denda > 0): ?>
                            <div class="p-3 bg-danger bg-opacity-10 rounded-3 mb-3 text-center">
                                <div class="text-muted small">Total Denda</div>
                                <div class="fw-bold text-danger" style="font-size:1.3rem">
                                    Rp <?= number_format($denda,0,',','.') ?>
                                </div>
                                <div class="text-muted" style="font-size:.75rem">
                                    <?= $hariLate ?> hari × Rp <?= number_format(DENDA_PER_HARI,0,',','.') ?>
                                </div>
                            </div>
                        <?php endif; ?>
                        <form action="<?= BASE_URL ?>/admin/pengembalian/<?= $p['id'] ?>" method="POST">
                            <button type="submit" class="btn btn-primary w-100"
                                    onclick="return confirm('Proses pengembalian buku ini?<?= $denda > 0 ? ' Denda: Rp ' . number_format($denda,0,',','.') : '' ?>')">
                                <i class="bi bi-arrow-return-left me-1"></i>
                                Proses Pengembalian<?= $denda > 0 ? ' + Denda' : '' ?>
                            </button>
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
