<?php
class UlasanController {
    private UlasanModel $ulasanModel;
    private PeminjamanModel $peminjamanModel;

    public function __construct() {
        $this->ulasanModel     = new UlasanModel();
        $this->peminjamanModel = new PeminjamanModel();
    }

    public function store(): void {
        if (!SessionHelper::isLoggedIn()) { RedirectHelper::to('login'); }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { RedirectHelper::back(); }

        $userId  = SessionHelper::getUserId();
        $idBuku  = SanitizeHelper::int($_POST['id_buku'] ?? 0);
        $rating  = SanitizeHelper::int($_POST['rating'] ?? 0);
        $komentar = SanitizeHelper::input($_POST['komentar'] ?? '');

        if ($rating < 1 || $rating > 5) {
            RedirectHelper::withError('katalog/detail/' . $idBuku, 'Rating harus antara 1-5.');
        }

        if ($this->ulasanModel->sudahUlasan($userId, $idBuku)) {
            RedirectHelper::withError('katalog/detail/' . $idBuku, 'Anda sudah memberikan ulasan untuk buku ini.');
        }

        $this->ulasanModel->create([
            'id_user'  => $userId,
            'id_buku'  => $idBuku,
            'rating'   => $rating,
            'komentar' => $komentar,
        ]);

        RedirectHelper::withSuccess('katalog/detail/' . $idBuku, 'Ulasan berhasil ditambahkan!');
    }
}
