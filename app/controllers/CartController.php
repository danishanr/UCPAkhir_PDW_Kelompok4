<?php
class CartController {
    private CartModel $cartModel;
    private BukuModel $bukuModel;

    public function __construct() {
        $this->cartModel = new CartModel();
        $this->bukuModel = new BukuModel();
    }

    public function index(): void {
        if (!SessionHelper::isLoggedIn()) { RedirectHelper::to('login'); }
        $userId = SessionHelper::getUserId();
        $items  = $this->cartModel->getByUser($userId);
        $total  = $this->getTotalDeposit($userId);
        require BASE_PATH . '/app/views/cart/index.php';
    }

    public function add(int $idBuku): void {
        if (!SessionHelper::isLoggedIn()) { RedirectHelper::to('login'); }
        $userId = SessionHelper::getUserId();

        $buku = $this->bukuModel->findById($idBuku);
        if (!$buku) { RedirectHelper::withError('katalog', 'Buku tidak ditemukan.'); }
        if ($buku['stok'] < 1) { RedirectHelper::withError('katalog', 'Stok buku habis.'); }

        if ($this->cartModel->countByUser($userId) >= MAX_BUKU_KERANJANG) {
            RedirectHelper::withError('katalog', 'Keranjang sudah penuh. Maksimal ' . MAX_BUKU_KERANJANG . ' buku.');
        }

        if ($this->cartModel->isInCart($userId, $idBuku)) {
            RedirectHelper::withError('katalog', 'Buku sudah ada di keranjang.');
        }

        $this->cartModel->add($userId, $idBuku);
        RedirectHelper::withSuccess('cart', 'Buku berhasil ditambahkan ke keranjang.');
    }

    public function remove(int $idKeranjang): void {
        if (!SessionHelper::isLoggedIn()) { RedirectHelper::to('login'); }
        $this->cartModel->remove($idKeranjang, SessionHelper::getUserId());
        RedirectHelper::withSuccess('cart', 'Buku berhasil dihapus dari keranjang.');
    }

    public function getCount(): int {
        if (!SessionHelper::isLoggedIn()) return 0;
        return $this->cartModel->countByUser(SessionHelper::getUserId());
    }

    public function getTotalDeposit(int $userId): int {
        $count = $this->cartModel->countByUser($userId);
        return $count * DEPOSIT_PER_BUKU;
    }
}
