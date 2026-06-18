<?php
class PeminjamanController {
    private PeminjamanModel      $peminjamanModel;
    private DetailPeminjamanModel $detailModel;
    private CartModel            $cartModel;
    private BukuModel            $bukuModel;
    private BuktiDepositModel    $buktiModel;

    public function __construct() {
        $this->peminjamanModel = new PeminjamanModel();
        $this->detailModel     = new DetailPeminjamanModel();
        $this->cartModel       = new CartModel();
        $this->bukuModel       = new BukuModel();
        $this->buktiModel      = new BuktiDepositModel();
    }

    public function checkout(): void {
        if (!SessionHelper::isLoggedIn()) { RedirectHelper::to('login'); }
        $userId = SessionHelper::getUserId();
        $items  = $this->cartModel->getByUser($userId);
        if (empty($items))  { RedirectHelper::withError('cart', 'Keranjang masih kosong.'); }
        $total  = count($items) * DEPOSIT_PER_BUKU;
        require BASE_PATH . '/app/views/checkout/index.php';
    }

    public function processCheckout(): void {
        if (!SessionHelper::isLoggedIn()) { RedirectHelper::to('login'); }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { RedirectHelper::to('checkout'); }

        $userId          = SessionHelper::getUserId();
        $tglPengambilan  = SanitizeHelper::input($_POST['tgl_pengambilan'] ?? '');

        if (!SanitizeHelper::validateDate($tglPengambilan)) {
            RedirectHelper::withError('checkout', 'Tanggal pengambilan tidak valid.');
        }
        if ($tglPengambilan < date('Y-m-d')) {
            RedirectHelper::withError('checkout', 'Tanggal pengambilan tidak boleh di masa lalu.');
        }

        $items = $this->cartModel->getByUser($userId);
        if (empty($items)) { RedirectHelper::withError('cart', 'Keranjang kosong.'); }

        foreach ($items as $item) {
            if ($item['stok'] < 1) {
                RedirectHelper::withError('checkout', 'Stok buku "' . $item['judul'] . '" habis.');
            }
        }

        $tglJatuhTempo = date('Y-m-d', strtotime($tglPengambilan . ' +' . DURASI_PINJAM_HARI . ' days'));
        $totalDeposit  = count($items) * DEPOSIT_PER_BUKU;

        $idPeminjaman = $this->peminjamanModel->create([
            'id_user'         => $userId,
            'tgl_pengambilan' => $tglPengambilan,
            'tgl_jatuh_tempo' => $tglJatuhTempo,
            'total_deposit'   => $totalDeposit,
        ]);

        foreach ($items as $item) {
            $this->detailModel->create($idPeminjaman, $item['id_buku']);
            $this->bukuModel->kurangiStok($item['id_buku']);
        }

        $this->cartModel->clearByUser($userId);
        RedirectHelper::withSuccess('checkout/upload/' . $idPeminjaman, 'Peminjaman dibuat! Silakan upload bukti deposit.');
    }

    public function uploadBukti(int $idPeminjaman): void {
        if (!SessionHelper::isLoggedIn()) { RedirectHelper::to('login'); }
        $peminjaman = $this->peminjamanModel->findById($idPeminjaman);
        if (!$peminjaman || $peminjaman['id_user'] != SessionHelper::getUserId()) {
            RedirectHelper::withError('peminjaman/riwayat', 'Peminjaman tidak ditemukan.');
        }
        $items = $this->detailModel->getByPeminjaman($idPeminjaman);
        require BASE_PATH . '/app/views/checkout/upload.php';
    }

    public function processUploadBukti(int $idPeminjaman): void {
        if (!SessionHelper::isLoggedIn()) { RedirectHelper::to('login'); }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { RedirectHelper::to('checkout/upload/' . $idPeminjaman); }

        $userId     = SessionHelper::getUserId();
        $peminjaman = $this->peminjamanModel->findById($idPeminjaman);
        if (!$peminjaman || $peminjaman['id_user'] != $userId) {
            RedirectHelper::withError('peminjaman/riwayat', 'Peminjaman tidak ditemukan.');
        }

        if (empty($_FILES['bukti_deposit']['name'])) {
            RedirectHelper::withError('checkout/upload/' . $idPeminjaman, 'File bukti deposit wajib diupload.');
        }

        $upload = UploadHelper::uploadFile($_FILES['bukti_deposit'], UPLOAD_BUKTI_DEPOSIT, ['jpg','jpeg','png','pdf']);
        if (!$upload['success']) {
            RedirectHelper::withError('checkout/upload/' . $idPeminjaman, $upload['message']);
        }

        $this->buktiModel->create([
            'id_user'       => $userId,
            'id_peminjaman' => $idPeminjaman,
            'file_path'     => $upload['filename'],
        ]);

        $this->peminjamanModel->updateStatus($idPeminjaman, 'menunggu_verifikasi');
        RedirectHelper::withSuccess('peminjaman/riwayat', 'Bukti deposit berhasil diupload. Menunggu verifikasi admin.');
    }

    public function riwayat(): void {
        if (!SessionHelper::isLoggedIn()) { RedirectHelper::to('login'); }
        DendaHelper::updateStatusTerlambat();
        $userId      = SessionHelper::getUserId();
        $peminjaman  = $this->peminjamanModel->getByUser($userId);
        $detailModel = $this->detailModel;
        $cartCount   = $this->cartModel->countByUser($userId);
        require BASE_PATH . '/app/views/peminjaman/riwayat.php';
    }

    public function detail(int $id): void {
        if (!SessionHelper::isLoggedIn()) { RedirectHelper::to('login'); }
        $peminjaman = $this->peminjamanModel->findById($id);
        if (!$peminjaman || $peminjaman['id_user'] != SessionHelper::getUserId()) {
            RedirectHelper::withError('peminjaman/riwayat', 'Peminjaman tidak ditemukan.');
        }
        $items     = $this->detailModel->getByPeminjaman($id);
        $bukti     = $this->buktiModel->getByPeminjaman($id);
        $cartCount = $this->cartModel->countByUser(SessionHelper::getUserId());
        require BASE_PATH . '/app/views/peminjaman/detail.php';
    }
}
