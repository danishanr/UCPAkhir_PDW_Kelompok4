<?php
$pageTitle = 'Kelola Buku';
ob_start();
?>
<div class="page-header">
    <div>
        <h2>Kelola Buku</h2>
        <p><?= count($buku) ?> buku dalam koleksi</p>
    </div>
    <a href="<?= BASE_URL ?>/admin/buku/create" class="btn btn-primary">
        <i class="bi bi-plus me-1"></i> Tambah Buku
    </a>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Buku</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Tahun</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($buku)): ?>
                    <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada buku.</td></tr>
                <?php else: ?>
                <?php foreach ($buku as $b): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <?php if (!empty($b['sampul'])): ?>
                                    <img src="<?= UPLOAD_SAMPUL_URL . $b['sampul'] ?>"
                                         style="width:40px;height:55px;object-fit:cover;border-radius:6px;flex-shrink:0" alt="">
                                <?php else: ?>
                                    <div style="width:40px;height:55px;background:#f1f5f9;border-radius:6px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                                        <i class="bi bi-book" style="color:#c7d2fe"></i>
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <div class="fw-bold" style="font-size:.875rem"><?= htmlspecialchars($b['judul']) ?></div>
                                    <div class="text-muted" style="font-size:.8rem"><?= htmlspecialchars($b['penulis']) ?></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <?php if ($b['kategori']): ?>
                                <span class="badge-category"><?= htmlspecialchars($b['kategori']) ?></span>
                            <?php else: ?><span class="text-muted">-</span><?php endif; ?>
                        </td>
                        <td>
                            <span class="fw-bold <?= $b['stok'] == 0 ? 'text-danger' : ($b['stok'] <= 2 ? 'text-warning' : 'text-success') ?>">
                                <?= $b['stok'] ?>
                            </span>
                        </td>
                        <td><?= htmlspecialchars($b['tahun_terbit'] ?? '-') ?></td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="<?= BASE_URL ?>/admin/buku/edit/<?= $b['id'] ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button onclick="confirmDelete('<?= BASE_URL ?>/admin/buku/delete/<?= $b['id'] ?>','<?= htmlspecialchars($b['judul']) ?>')"
                                        class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
$content = ob_get_clean();
require BASE_PATH . '/app/views/layouts/admin_layout.php';
?>
