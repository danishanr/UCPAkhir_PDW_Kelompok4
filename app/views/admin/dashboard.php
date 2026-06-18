<?php
$pageTitle = 'Dashboard';
ob_start();
?>
<div class="page-header">
    <div>
        <h2>Dashboard</h2>
        <p>Selamat datang kembali, <?= htmlspecialchars(SessionHelper::getUserData()['nama']) ?>!</p>
    </div>
    <span class="text-muted small"><?= date('l, d F Y') ?></span>
</div>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-lg">
        <div class="stat-card">
            <div class="stat-icon purple"><i class="bi bi-book"></i></div>
            <div>
                <div class="stat-value"><?= $stats['total_buku'] ?></div>
                <div class="stat-label">Total Buku</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="bi bi-book-half"></i></div>
            <div>
                <div class="stat-value"><?= $stats['total_dipinjam'] ?></div>
                <div class="stat-label">Sedang Dipinjam</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg">
        <div class="stat-card">
            <div class="stat-icon red"><i class="bi bi-exclamation-circle"></i></div>
            <div>
                <div class="stat-value"><?= $stats['total_terlambat'] ?></div>
                <div class="stat-label">Terlambat</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg">
        <div class="stat-card">
            <div class="stat-icon yellow"><i class="bi bi-clock"></i></div>
            <div>
                <div class="stat-value"><?= $stats['menunggu_verifikasi'] ?></div>
                <div class="stat-label">Bukti Pending</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg">
        <div class="stat-card">
            <div class="stat-icon green"><i class="bi bi-check2-circle"></i></div>
            <div>
                <div class="stat-value"><?= $stats['menunggu_konfirmasi'] ?></div>
                <div class="stat-label">Perlu Konfirmasi</div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row g-3 mb-4">
    <div class="col-12 mb-1">
        <h6 class="fw-700 text-muted" style="font-size:.8rem;text-transform:uppercase;letter-spacing:.5px">Aksi Cepat</h6>
    </div>
    <div class="col-md-3 col-6">
        <a href="<?= BASE_URL ?>/admin/verifikasi/deposit" class="text-decoration-none">
            <div class="quick-action-card">
                <div class="qa-icon yellow"><i class="bi bi-shield-check"></i></div>
                <div class="qa-label">Verifikasi Deposit</div>
                <?php if ($stats['menunggu_verifikasi'] > 0): ?>
                    <span class="qa-badge"><?= $stats['menunggu_verifikasi'] ?></span>
                <?php endif; ?>
            </div>
        </a>
    </div>
    <div class="col-md-3 col-6">
        <a href="<?= BASE_URL ?>/admin/verifikasi/peminjaman" class="text-decoration-none">
            <div class="quick-action-card">
                <div class="qa-icon purple"><i class="bi bi-check2-circle"></i></div>
                <div class="qa-label">Konfirmasi & Pengembalian</div>
                <?php if ($stats['total_dipinjam'] > 0): ?>
                    <span class="qa-badge bg-primary"><?= $stats['total_dipinjam'] ?></span>
                <?php endif; ?>
            </div>
        </a>
    </div>
    <div class="col-md-3 col-6">
        <a href="<?= BASE_URL ?>/admin/buku/create" class="text-decoration-none">
            <div class="quick-action-card">
                <div class="qa-icon green"><i class="bi bi-plus-circle"></i></div>
                <div class="qa-label">Tambah Buku</div>
            </div>
        </a>
    </div>
    <div class="col-md-3 col-6">
        <a href="<?= BASE_URL ?>/admin/buku" class="text-decoration-none">
            <div class="quick-action-card">
                <div class="qa-icon blue"><i class="bi bi-book"></i></div>
                <div class="qa-label">Kelola Buku</div>
            </div>
        </a>
    </div>
</div>

<!-- Status Overview — bukan tabel transaksi -->
<div class="row g-3">
    <div class="col-md-6">
        <div class="table-card h-100">
            <div class="table-card-header">
                <h5><i class="bi bi-bar-chart me-2"></i>Ringkasan Status</h5>
            </div>
            <div class="p-3">
                <?php
                $statusList = [
                    ['label' => 'Menunggu Bukti Deposit', 'value' => (new PeminjamanModel())->countByStatus('menunggu_bukti'),      'color' => '#64748b', 'bg' => '#f1f5f9'],
                    ['label' => 'Menunggu Verifikasi',    'value' => (new PeminjamanModel())->countByStatus('menunggu_verifikasi'), 'color' => '#92400e', 'bg' => '#fef3c7'],
                    ['label' => 'Sedang Dipinjam',        'value' => $stats['total_dipinjam'],                                      'color' => '#1d4ed8', 'bg' => '#dbeafe'],
                    ['label' => 'Terlambat',              'value' => $stats['total_terlambat'],                                     'color' => '#991b1b', 'bg' => '#fee2e2'],
                    ['label' => 'Dikembalikan',           'value' => (new PeminjamanModel())->countByStatus('dikembalikan'),        'color' => '#065f46', 'bg' => '#d1fae5'],
                ];
                $total = array_sum(array_column($statusList, 'value')) ?: 1;
                foreach ($statusList as $s):
                    $pct = round(($s['value'] / $total) * 100);
                ?>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span style="font-size:.825rem;font-weight:500"><?= $s['label'] ?></span>
                        <span style="font-size:.825rem;font-weight:700;color:<?= $s['color'] ?>"><?= $s['value'] ?></span>
                    </div>
                    <div style="height:6px;background:#f1f5f9;border-radius:99px;overflow:hidden">
                        <div style="height:100%;width:<?= $pct ?>%;background:<?= $s['color'] ?>;border-radius:99px;transition:width .5s"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="table-card h-100">
            <div class="table-card-header">
                <h5><i class="bi bi-bell me-2"></i>Perlu Perhatian</h5>
            </div>
            <div class="p-3 d-flex flex-column gap-2">
                <?php if ($stats['menunggu_verifikasi'] > 0): ?>
                    <a href="<?= BASE_URL ?>/admin/verifikasi/deposit" class="attention-item">
                        <div class="attention-icon yellow"><i class="bi bi-shield-exclamation"></i></div>
                        <div class="flex-1">
                            <div class="fw-600" style="font-size:.875rem"><?= $stats['menunggu_verifikasi'] ?> bukti deposit menunggu verifikasi</div>
                            <div class="text-muted" style="font-size:.775rem">Klik untuk verifikasi sekarang</div>
                        </div>
                        <i class="bi bi-chevron-right text-muted"></i>
                    </a>
                <?php endif; ?>
                <?php if ($stats['menunggu_konfirmasi'] > 0): ?>
                    <a href="<?= BASE_URL ?>/admin/verifikasi/peminjaman" class="attention-item">
                        <div class="attention-icon purple"><i class="bi bi-check2-square"></i></div>
                        <div class="flex-1">
                            <div class="fw-600" style="font-size:.875rem"><?= $stats['menunggu_konfirmasi'] ?> peminjaman perlu dikonfirmasi</div>
                            <div class="text-muted" style="font-size:.775rem">Deposit sudah terverifikasi</div>
                        </div>
                        <i class="bi bi-chevron-right text-muted"></i>
                    </a>
                <?php endif; ?>
                <?php if ($stats['total_terlambat'] > 0): ?>
                    <a href="<?= BASE_URL ?>/admin/verifikasi/peminjaman" class="attention-item">
                        <div class="attention-icon red"><i class="bi bi-exclamation-triangle"></i></div>
                        <div class="flex-1">
                            <div class="fw-600" style="font-size:.875rem"><?= $stats['total_terlambat'] ?> peminjaman terlambat dikembalikan</div>
                            <div class="text-muted" style="font-size:.775rem">Denda sedang berjalan</div>
                        </div>
                        <i class="bi bi-chevron-right text-muted"></i>
                    </a>
                <?php endif; ?>
                <?php if ($stats['menunggu_verifikasi'] == 0 && $stats['menunggu_konfirmasi'] == 0 && $stats['total_terlambat'] == 0): ?>
                    <div class="text-center py-4">
                        <i class="bi bi-check-circle-fill" style="font-size:2rem;color:var(--success)"></i>
                        <div class="fw-bold mt-2">Semua beres!</div>
                        <div class="text-muted" style="font-size:.825rem">Tidak ada yang perlu diperhatikan.</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
.quick-action-card {
    background:#fff; border:1px solid var(--border); border-radius:var(--radius);
    padding:1.1rem; text-align:center; transition:var(--transition); position:relative;
    box-shadow:var(--card-shadow);
}
.quick-action-card:hover { transform:translateY(-3px); box-shadow:var(--card-shadow-hover); border-color:#c7d2fe; }
.qa-icon {
    width:44px; height:44px; border-radius:var(--radius-sm);
    display:flex; align-items:center; justify-content:center;
    font-size:1.2rem; margin:0 auto .75rem;
}
.qa-icon.yellow { background:#fffbeb; color:var(--warning); }
.qa-icon.purple { background:var(--primary-light); color:var(--primary); }
.qa-icon.green  { background:#f0fdf4; color:var(--success); }
.qa-icon.blue   { background:#eff6ff; color:#2563eb; }
.qa-label { font-size:.8rem; font-weight:600; color:var(--text-primary); }
.qa-badge {
    position:absolute; top:8px; right:8px;
    background:var(--warning); color:#fff;
    font-size:.65rem; font-weight:700; min-width:18px; height:18px;
    border-radius:99px; display:flex; align-items:center; justify-content:center; padding:0 5px;
}
.qa-badge.bg-primary { background:var(--primary) !important; }
.attention-item {
    display:flex; align-items:center; gap:.75rem;
    padding:.75rem; border-radius:var(--radius-sm); border:1px solid var(--border);
    text-decoration:none; color:inherit; transition:var(--transition);
}
.attention-item:hover { background:var(--primary-light); border-color:#c7d2fe; }
.attention-icon {
    width:36px; height:36px; border-radius:var(--radius-sm); flex-shrink:0;
    display:flex; align-items:center; justify-content:center; font-size:.95rem;
}
.attention-icon.yellow { background:#fffbeb; color:var(--warning); }
.attention-icon.purple { background:var(--primary-light); color:var(--primary); }
.attention-icon.red    { background:#fef2f2; color:var(--danger); }
.flex-1 { flex:1; }
.fw-600 { font-weight:600; }
.fw-700 { font-weight:700; }
</style>

<?php
$content = ob_get_clean();
require BASE_PATH . '/app/views/layouts/admin_layout.php';
?>
