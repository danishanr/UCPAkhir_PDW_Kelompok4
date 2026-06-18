<?php
class AdminController {
    private PeminjamanModel      $peminjamanModel;
    private BuktiDepositModel    $buktiModel;
    private DetailPeminjamanModel $detailModel;
    private BukuModel            $bukuModel;
    private UserModel            $userModel;

    public function __construct() {
        if (!SessionHelper::isAdmin()) { RedirectHelper::to('login'); }
        $this->peminjamanModel = new PeminjamanModel();
        $this->buktiModel      = new BuktiDepositModel();
        $this->detailModel     = new DetailPeminjamanModel();
        $this->bukuModel       = new BukuModel();
        $this->userModel       = new UserModel();
    }

    public function dashboard(): void {
        DendaHelper::updateStatusTerlambat();
        $stats = [
            'total_buku'          => $this->bukuModel->getTotalBuku(),
            'total_dipinjam'      => $this->peminjamanModel->countByStatus('dipinjam'),
            'total_terlambat'     => $this->peminjamanModel->countByStatus('terlambat'),
            'menunggu_verifikasi' => $this->buktiModel->countPending(),
            'menunggu_konfirmasi' => $this->peminjamanModel->countByStatus('menunggu_verifikasi'),
        ];
        $recentPeminjaman = $this->peminjamanModel->getAll();
        $recentPeminjaman = array_slice($recentPeminjaman, 0, 5);
        require BASE_PATH . '/app/views/admin/dashboard.php';
    }

    public function verifikasiDeposit(): void {
        $buktiList = $this->buktiModel->getPending();
        require BASE_PATH . '/app/views/admin/verifikasi/deposit.php';
    }

    public function prosesVerifikasi(int $idBukti, string $status): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { RedirectHelper::to('admin/verifikasi/deposit'); }

        $bukti = $this->buktiModel->findById($idBukti);
        if (!$bukti) { RedirectHelper::withError('admin/verifikasi/deposit', 'Data tidak ditemukan.'); }

        $catatan = SanitizeHelper::input($_POST['catatan'] ?? '');

        if ($status === 'verified') {
            $this->buktiModel->updateStatus($idBukti, 'verified', $catatan);
            $this->peminjamanModel->updateStatus($bukti['id_peminjaman'], 'menunggu_verifikasi');
            RedirectHelper::withSuccess('admin/verifikasi/peminjaman', 'Deposit diverifikasi. Silakan konfirmasi peminjaman.');
        } else {
            $this->buktiModel->updateStatus($idBukti, 'rejected', $catatan);
            $peminjaman = $this->peminjamanModel->findById($bukti['id_peminjaman']);
            $bukuIds    = $this->detailModel->getBukuIdsByPeminjaman($bukti['id_peminjaman']);
            foreach ($bukuIds as $bukuId) {
                $this->bukuModel->tambahStok($bukuId);
            }
            $this->peminjamanModel->updateStatus($bukti['id_peminjaman'], 'menunggu_bukti');
            RedirectHelper::withSuccess('admin/verifikasi/deposit', 'Deposit ditolak. Stok buku dikembalikan.');
        }
    }

    public function konfirmasiPeminjaman(int $idPeminjaman): void {
        $peminjaman = $this->peminjamanModel->findById($idPeminjaman);
        if (!$peminjaman) { RedirectHelper::withError('admin/verifikasi/peminjaman', 'Peminjaman tidak ditemukan.'); }

        $this->peminjamanModel->updateStatus($idPeminjaman, 'dipinjam');
        RedirectHelper::withSuccess('admin/verifikasi/peminjaman', 'Peminjaman berhasil dikonfirmasi.');
    }

    public function verifikasiPeminjaman(): void {
        $peminjaman = $this->peminjamanModel->getMenungguVerifikasi();
        require BASE_PATH . '/app/views/admin/verifikasi/peminjaman.php';
    }

    public function pengembalian(): void {
        DendaHelper::updateStatusTerlambat();
        $peminjaman = $this->peminjamanModel->getDipinjam();
        $detailModel = $this->detailModel;
        require BASE_PATH . '/app/views/admin/pengembalian.php';
    }

    public function prosesPengembalian(int $idPeminjaman): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { RedirectHelper::to('admin/pengembalian'); }

        $peminjaman = $this->peminjamanModel->findById($idPeminjaman);
        if (!$peminjaman) { RedirectHelper::withError('admin/pengembalian', 'Peminjaman tidak ditemukan.'); }

        $today = date('Y-m-d');
        $denda = DendaHelper::hitungDenda($peminjaman['tgl_jatuh_tempo'], $today);

        $this->peminjamanModel->prosesPengembalian($idPeminjaman, $denda);

        $bukuIds = $this->detailModel->getBukuIdsByPeminjaman($idPeminjaman);
        foreach ($bukuIds as $bukuId) {
            $this->bukuModel->tambahStok($bukuId);
        }

        if ($denda > 0) {
            RedirectHelper::withSuccess('admin/pengembalian', 'Pengembalian diproses. Denda: ' . DendaHelper::formatRupiah($denda));
        } else {
            RedirectHelper::withSuccess('admin/pengembalian', 'Pengembalian berhasil diproses tanpa denda.');
        }
    }
}
