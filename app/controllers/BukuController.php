<?php
class BukuController {
    private BukuModel $bukuModel;

    public function __construct() {
        $this->bukuModel = new BukuModel();
    }

    public function index(): void {
        $filters = [
            'search'   => SanitizeHelper::input($_GET['search'] ?? ''),
            'kategori' => SanitizeHelper::input($_GET['kategori'] ?? ''),
            'genre'    => SanitizeHelper::input($_GET['genre'] ?? ''),
        ];
        $buku      = $this->bukuModel->getAll($filters);
        $kategoris = $this->bukuModel->getKategori();
        $genres    = $this->bukuModel->getGenre();
        $cartCount = 0;
        if (SessionHelper::isLoggedIn()) {
            $cartModel = new CartModel();
            $cartCount = $cartModel->countByUser(SessionHelper::getUserId());
        }
        require BASE_PATH . '/app/views/katalog/index.php';
    }

    public function detail(int $id): void {
        $buku = $this->bukuModel->findById($id);
        if (!$buku) { RedirectHelper::withError('katalog', 'Buku tidak ditemukan.'); }
        $ulasanModel = new UlasanModel();
        $ulasan      = $ulasanModel->getByBuku($id);
        $ratingRata  = $ulasanModel->getRatingRata($id);
        $cartCount   = 0;
        if (SessionHelper::isLoggedIn()) {
            $cartModel = new CartModel();
            $cartCount = $cartModel->countByUser(SessionHelper::getUserId());
        }
        require BASE_PATH . '/app/views/katalog/detail.php';
    }

    public function adminIndex(): void {
        if (!SessionHelper::isAdmin()) { RedirectHelper::to('login'); }
        $buku = $this->bukuModel->getAll();
        require BASE_PATH . '/app/views/admin/buku/index.php';
    }

    public function create(): void {
        if (!SessionHelper::isAdmin()) { RedirectHelper::to('login'); }
        require BASE_PATH . '/app/views/admin/buku/create.php';
    }

    public function store(): void {
        if (!SessionHelper::isAdmin()) { RedirectHelper::to('login'); }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { RedirectHelper::to('admin/buku'); }

        $data = [
            'judul'        => SanitizeHelper::input($_POST['judul'] ?? ''),
            'penulis'      => SanitizeHelper::input($_POST['penulis'] ?? ''),
            'penerbit'     => SanitizeHelper::input($_POST['penerbit'] ?? ''),
            'tahun_terbit' => SanitizeHelper::input($_POST['tahun_terbit'] ?? ''),
            'isbn'         => SanitizeHelper::input($_POST['isbn'] ?? ''),
            'stok'         => SanitizeHelper::int($_POST['stok'] ?? 0),
            'kategori'     => SanitizeHelper::input($_POST['kategori'] ?? ''),
            'genre'        => SanitizeHelper::input($_POST['genre'] ?? ''),
            'deskripsi'    => SanitizeHelper::input($_POST['deskripsi'] ?? ''),
            'sampul'       => null,
        ];

        if (!empty($_FILES['sampul']['name'])) {
            $upload = UploadHelper::uploadFile($_FILES['sampul'], UPLOAD_SAMPUL, ['jpg','jpeg','png']);
            if (!$upload['success']) {
                RedirectHelper::withError('admin/buku/create', $upload['message']);
            }
            $data['sampul'] = $upload['filename'];
        }

        if (empty($data['judul']) || empty($data['penulis'])) {
            RedirectHelper::withError('admin/buku/create', 'Judul dan penulis wajib diisi.');
        }

        $this->bukuModel->create($data);
        RedirectHelper::withSuccess('admin/buku', 'Buku berhasil ditambahkan.');
    }

    public function edit(int $id): void {
        if (!SessionHelper::isAdmin()) { RedirectHelper::to('login'); }
        $buku = $this->bukuModel->findById($id);
        if (!$buku) { RedirectHelper::withError('admin/buku', 'Buku tidak ditemukan.'); }
        require BASE_PATH . '/app/views/admin/buku/edit.php';
    }

    public function update(int $id): void {
        if (!SessionHelper::isAdmin()) { RedirectHelper::to('login'); }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { RedirectHelper::to('admin/buku'); }

        $buku = $this->bukuModel->findById($id);
        if (!$buku) { RedirectHelper::withError('admin/buku', 'Buku tidak ditemukan.'); }

        $data = [
            'judul'        => SanitizeHelper::input($_POST['judul'] ?? ''),
            'penulis'      => SanitizeHelper::input($_POST['penulis'] ?? ''),
            'penerbit'     => SanitizeHelper::input($_POST['penerbit'] ?? ''),
            'tahun_terbit' => SanitizeHelper::input($_POST['tahun_terbit'] ?? ''),
            'isbn'         => SanitizeHelper::input($_POST['isbn'] ?? ''),
            'stok'         => SanitizeHelper::int($_POST['stok'] ?? 0),
            'kategori'     => SanitizeHelper::input($_POST['kategori'] ?? ''),
            'genre'        => SanitizeHelper::input($_POST['genre'] ?? ''),
            'deskripsi'    => SanitizeHelper::input($_POST['deskripsi'] ?? ''),
            'sampul'       => $buku['sampul'],
        ];

        if (!empty($_FILES['sampul']['name'])) {
            $upload = UploadHelper::uploadFile($_FILES['sampul'], UPLOAD_SAMPUL, ['jpg','jpeg','png']);
            if (!$upload['success']) {
                RedirectHelper::withError('admin/buku/edit/' . $id, $upload['message']);
            }
            if ($buku['sampul']) {
                UploadHelper::deleteFile(UPLOAD_SAMPUL . $buku['sampul']);
            }
            $data['sampul'] = $upload['filename'];
        }

        $this->bukuModel->update($id, $data);
        RedirectHelper::withSuccess('admin/buku', 'Buku berhasil diperbarui.');
    }

    public function delete(int $id): void {
        if (!SessionHelper::isAdmin()) { RedirectHelper::to('login'); }
        $buku = $this->bukuModel->findById($id);
        if (!$buku) { RedirectHelper::withError('admin/buku', 'Buku tidak ditemukan.'); }
        if ($buku['sampul']) {
            UploadHelper::deleteFile(UPLOAD_SAMPUL . $buku['sampul']);
        }
        $this->bukuModel->delete($id);
        RedirectHelper::withSuccess('admin/buku', 'Buku berhasil dihapus.');
    }
}
