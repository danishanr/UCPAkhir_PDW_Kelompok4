<?php
$pageTitle = 'Tambah Buku';
ob_start();
?>
<div class="page-header">
    <div>
        <h2>Tambah Buku</h2>
        <p>Tambah koleksi buku baru</p>
    </div>
    <a href="<?= BASE_URL ?>/admin/buku" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="checkout-card">
            <form action="<?= BASE_URL ?>/admin/buku/create" method="POST" enctype="multipart/form-data">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Judul Buku <span class="text-danger">*</span></label>
                        <input type="text" name="judul" class="form-control" placeholder="Judul buku" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Penulis <span class="text-danger">*</span></label>
                        <input type="text" name="penulis" class="form-control" placeholder="Nama penulis" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Penerbit</label>
                        <input type="text" name="penerbit" class="form-control" placeholder="Nama penerbit">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tahun Terbit</label>
                        <input type="number" name="tahun_terbit" class="form-control"
                               placeholder="2024" min="1900" max="<?= date('Y') ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">ISBN</label>
                        <input type="text" name="isbn" class="form-control" placeholder="978-xxx-xxx">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Stok <span class="text-danger">*</span></label>
                        <input type="number" name="stok" class="form-control" placeholder="0" min="0" value="1" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kategori</label>
                        <input type="text" name="kategori" class="form-control" placeholder="Teknologi, Humaniora...">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Genre</label>
                        <input type="text" name="genre" class="form-control" placeholder="Programming, Fiksi...">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="4" placeholder="Deskripsi singkat buku..."></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Sampul Buku</label>
                        <input type="file" name="sampul" class="form-control" accept=".jpg,.jpeg,.png">
                        <div class="form-text">Format JPG/PNG, maksimal 2MB</div>
                    </div>
                    <div class="col-12 d-flex gap-2 pt-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-plus me-1"></i> Tambah Buku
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
