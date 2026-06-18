<?php
$pageTitle = 'Edit Buku';
ob_start();
?>
<div class="page-header">
    <div>
        <h2>Edit Buku</h2>
        <p><?= htmlspecialchars($buku['judul']) ?></p>
    </div>
    <a href="<?= BASE_URL ?>/admin/buku" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="checkout-card">
            <form action="<?= BASE_URL ?>/admin/buku/edit/<?= $buku['id'] ?>" method="POST" enctype="multipart/form-data">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Judul Buku <span class="text-danger">*</span></label>
                        <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($buku['judul']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Penulis <span class="text-danger">*</span></label>
                        <input type="text" name="penulis" class="form-control" value="<?= htmlspecialchars($buku['penulis']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Penerbit</label>
                        <input type="text" name="penerbit" class="form-control" value="<?= htmlspecialchars($buku['penerbit'] ?? '') ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tahun Terbit</label>
                        <input type="number" name="tahun_terbit" class="form-control"
                               value="<?= htmlspecialchars($buku['tahun_terbit'] ?? '') ?>" min="1900" max="<?= date('Y') ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">ISBN</label>
                        <input type="text" name="isbn" class="form-control" value="<?= htmlspecialchars($buku['isbn'] ?? '') ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stok" class="form-control" value="<?= $buku['stok'] ?>" min="0" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kategori</label>
                        <input type="text" name="kategori" class="form-control" value="<?= htmlspecialchars($buku['kategori'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Genre</label>
                        <input type="text" name="genre" class="form-control" value="<?= htmlspecialchars($buku['genre'] ?? '') ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="4"><?= htmlspecialchars($buku['deskripsi'] ?? '') ?></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Sampul Buku</label>
                        <?php if (!empty($buku['sampul'])): ?>
                            <div class="mb-2 d-flex align-items-center gap-3">
                                <img src="<?= UPLOAD_SAMPUL_URL . $buku['sampul'] ?>"
                                     style="width:60px;height:80px;object-fit:cover;border-radius:8px" alt="Sampul">
                                <span class="text-muted small">Sampul saat ini</span>
                            </div>
                        <?php endif; ?>
                        <input type="file" name="sampul" class="form-control" accept=".jpg,.jpeg,.png">
                        <div class="form-text">Kosongkan jika tidak ingin mengubah sampul. Maks. 2MB.</div>
                    </div>
                    <div class="col-12 d-flex gap-2 pt-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check me-1"></i> Simpan Perubahan
                        </button>
                        <a href="<?= BASE_URL ?>/admin/buku" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require BASE_PATH . '/app/views/layouts/admin_layout.php';
?>
