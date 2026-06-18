<?php
$pageTitle = 'Konfirmasi Pinjam & Pengembalian';
ob_start();

// Ambil semua data yang relevan
$peminjamanModel2 = new PeminjamanModel();
$detailModel      = new DetailPeminjamanModel();
$today            = date('Y-m-d');

// Data menunggu konfirmasi (deposit verified, belum dipinjam)
$menungguKonfirmasi = $peminjamanModel2->getMenungguVerifikasi();

// Data sedang dipinjam + terlambat
$sedangDipinjam = $peminjamanModel2->getDipinjam();

$statusLabel = [
    'menunggu_verifikasi' => ['label' => 'Siap Dikonfirmasi', 'class' => 'status-menunggu_verifikasi'],
    'dipinjam'            => ['label' => 'Dipinjam',          'class' => 'status-dipinjam'],
    'terlambat'           => ['label' => 'Terlambat',         'class' => 'status-terlambat'],
    'dikembalikan'        => ['label' => 'Dikembalikan',      'class' => 'status-dikembalikan'],
];
?>

<!-- Tab Navigation -->
<div class="page-header">
    <div>
        <h2>Konfirmasi Pinjam & Pengembalian</h2>
        <p>Kelola konfirmasi peminjaman dan proses pengembalian buku</p>
    </div>
</div>

<!-- Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card" style="border-left:4px solid var(--warning)">
            <div class="stat-icon yellow"><i class="bi bi-hourglass-split"></i></div>
            <div>
                <div class="stat-value"><?= count($menungguKonfirmasi) ?></div>
                <div class="stat-label">Menunggu Konfirmasi</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card" style="border-left:4px solid var(--primary)">
            <div class="stat-icon blue"><i class="bi bi-book-half"></i></div>
            <div>
                <div class="stat-value"><?= count($sedangDipinjam) ?></div>
                <div class="stat-label">Sedang Dipinjam</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card" style="border-left:4px solid var(--danger)">
            <div class="stat-icon red"><i class="bi bi-exclamation-circle"></i></div>
            <div>
                <div class="stat-value"><?= count(array_filter($sedangDipinjam, fn($p) => $today > $p['tgl_jatuh_tempo'])) ?></div>
                <div class="stat-label">Terlambat</div>
            </div>
        </div>
    </div>
</div>

<!-- Section A: Menunggu Konfirmasi -->
<div class="table-card mb-4">
    <div class="table-card-header">
        <h5><i class="bi bi-check2-circle me-2 text-warning"></i>Menunggu Konfirmasi Peminjaman</h5>
        <span class="badge bg-warning text-dark"><?= count($menungguKonfirmasi) ?></span>
    </div>
    <?php if (empty($menungguKonfirmasi)): ?>
        <div class="empty-state py-4">
            <i class="bi bi-check-circle" style="color:var(--success)"></i>
            <p class="mb-0">Tidak ada peminjaman yang menunggu konfirmasi.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Peminjam</th>
                        <th>Buku</th>
                        <th>Tgl Pengambilan</th>
                        <th>Jatuh Tempo</th>
                        <th>Deposit</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($menungguKonfirmasi as $p):
                        $items = $detailModel->getByPeminjaman($p['id']);
                    ?>
                    <tr>
                        <td><span class="text-muted">#</span><?= $p['id'] ?></td>
                        <td>
                            <div class="fw-bold" style="font-size:.875rem"><?= htmlspecialchars($p['nama_user']) ?></div>
                        </td>
                        <td>
                            <?php foreach ($items as $item): ?>
                                <div style="font-size:.8rem"><i class="bi bi-book me-1 text-primary"></i><?= htmlspecialchars($item['judul']) ?></div>
                            <?php endforeach; ?>
                        </td>
                        <td><?= $p['tgl_pengambilan'] ? date('d M Y', strtotime($p['tgl_pengambilan'])) : '-' ?></td>
                        <td><?= $p['tgl_jatuh_tempo'] ? date('d M Y', strtotime($p['tgl_jatuh_tempo'])) : '-' ?></td>
                        <td><span class="text-primary fw-bold">Rp <?= number_format($p['total_deposit'],0,',','.') ?></span></td>
                        <td><span class="status-badge status-menunggu_verifikasi">Siap Dikonfirmasi</span></td>
                        <td>
                            <form action="<?= BASE_URL ?>/admin/verifikasi/peminjaman/<?= $p['id'] ?>" method="POST">
                                <button type="submit" class="btn btn-sm btn-primary"
                                        onclick="return confirm('Konfirmasi peminjaman ini?')">
                                    <i class="bi bi-check2 me-1"></i>Konfirmasi
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<!-- Section B: Daftar Peminjaman Aktif + Pengembalian -->
<div class="table-card">
    <div class="table-card-header">
        <h5><i class="bi bi-arrow-return-left me-2 text-primary"></i>Peminjaman Aktif & Pengembalian</h5>
        <span class="badge bg-primary"><?= count($sedangDipinjam) ?></span>
    </div>
    <?php if (empty($sedangDipinjam)): ?>
        <div class="empty-state py-4">
            <i class="bi bi-inbox"></i>
            <p class="mb-0">Tidak ada buku yang sedang dipinjam.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Peminjam</th>
                        <th>Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Tgl Kembali</th>
                        <th>Status</th>
                        <th>Denda (Rp)</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sedangDipinjam as $p):
                        $items     = $detailModel->getByPeminjaman($p['id']);
                        $isLate    = $today > $p['tgl_jatuh_tempo'];
                        $denda     = $isLate ? DendaHelper::hitungDenda($p['tgl_jatuh_tempo'], $today) : 0;
                        $hariLate  = $isLate ? (new DateTime($p['tgl_jatuh_tempo']))->diff(new DateTime($today))->days : 0;
                        $st        = $statusLabel[$p['status']] ?? ['label' => $p['status'], 'class' => ''];
                    ?>
                    <tr class="<?= $isLate ? 'table-danger' : '' ?>">
                        <td><span class="text-muted">#</span><?= $p['id'] ?></td>
                        <td>
                            <div class="fw-bold" style="font-size:.875rem"><?= htmlspecialchars($p['nama_user']) ?></div>
                        </td>
                        <td>
                            <?php foreach ($items as $item): ?>
                                <div style="font-size:.8rem"><i class="bi bi-book me-1 text-primary"></i><?= htmlspecialchars($item['judul']) ?></div>
                            <?php endforeach; ?>
                        </td>
                        <td><?= $p['tgl_pinjam'] ? date('d M Y', strtotime($p['tgl_pinjam'])) : '-' ?></td>
                        <td>
                            <span style="color:<?= $isLate ? 'var(--danger)' : 'inherit' ?>;font-weight:<?= $isLate ? '700' : '400' ?>">
                                <?= date('d M Y', strtotime($p['tgl_jatuh_tempo'])) ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($p['tgl_kembali']): ?>
                                <span class="text-success"><?= date('d M Y', strtotime($p['tgl_kembali'])) ?></span>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td><span class="status-badge <?= $st['class'] ?>"><?= $st['label'] ?></span></td>
                        <td>
                            <?php if ($denda > 0): ?>
                                <span class="fw-bold text-danger">
                                    Rp <?= number_format($denda,0,',','.') ?>
                                    <div class="text-muted" style="font-size:.7rem;font-weight:400"><?= $hariLate ?> hari</div>
                                </span>
                            <?php elseif ($isLate): ?>
                                <span class="text-danger fw-bold">Menghitung...</span>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <form action="<?= BASE_URL ?>/admin/pengembalian/<?= $p['id'] ?>" method="POST">
                                <button type="submit" class="btn btn-sm <?= $isLate ? 'btn-danger' : 'btn-primary' ?>"
                                        onclick="return confirm('Proses pengembalian buku ini?<?= $denda > 0 ? ' Denda: Rp '.number_format($denda,0,',','.') : '' ?>')">
                                    <i class="bi bi-arrow-return-left me-1"></i>
                                    Kembalikan<?= $denda > 0 ? ' + Denda' : '' ?>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
require BASE_PATH . '/app/views/layouts/admin_layout.php';
?>
