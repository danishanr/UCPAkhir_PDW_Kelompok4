<?php
define('BASE_PATH', dirname(__DIR__));

require_once BASE_PATH . '/app/config/Database.php';
require_once BASE_PATH . '/app/config/Constants.php';
require_once BASE_PATH . '/app/helpers/SessionHelper.php';
require_once BASE_PATH . '/app/helpers/RedirectHelper.php';
require_once BASE_PATH . '/app/helpers/SanitizeHelper.php';
require_once BASE_PATH . '/app/helpers/UploadHelper.php';
require_once BASE_PATH . '/app/helpers/DendaHelper.php';
require_once BASE_PATH . '/app/models/UserModel.php';
require_once BASE_PATH . '/app/models/BukuModel.php';
require_once BASE_PATH . '/app/models/CartModel.php';
require_once BASE_PATH . '/app/models/PeminjamanModel.php';
require_once BASE_PATH . '/app/models/DetailPeminjamanModel.php';
require_once BASE_PATH . '/app/models/BuktiDepositModel.php';
require_once BASE_PATH . '/app/models/UlasanModel.php';
require_once BASE_PATH . '/app/controllers/AuthController.php';
require_once BASE_PATH . '/app/controllers/BukuController.php';
require_once BASE_PATH . '/app/controllers/CartController.php';
require_once BASE_PATH . '/app/controllers/PeminjamanController.php';
require_once BASE_PATH . '/app/controllers/AdminController.php';
require_once BASE_PATH . '/app/controllers/UlasanController.php';

SessionHelper::start();

$url    = trim($_GET['url'] ?? '', '/');
$url    = filter_var($url, FILTER_SANITIZE_URL);
$parts  = explode('/', $url);
$route  = $parts[0] ?? '';
$action = $parts[1] ?? '';
$param  = $parts[2] ?? null;
$param2 = $parts[3] ?? null;

// Default route
if (empty($route)) {
    $controller = new BukuController();
    $controller->index();
    exit;
}

switch ($route) {

    // AUTH
    case 'login':
        $c = new AuthController();
        $_SERVER['REQUEST_METHOD'] === 'POST' ? $c->doLogin() : $c->login();
        break;

    case 'register':
        $c = new AuthController();
        $_SERVER['REQUEST_METHOD'] === 'POST' ? $c->doRegister() : $c->register();
        break;

    case 'logout':
        (new AuthController())->logout();
        break;

    // KATALOG
    case 'katalog':
        $c = new BukuController();
        if ($action === 'detail' && $param) {
            $c->detail((int)$param);
        } else {
            $c->index();
        }
        break;

    case 'detail':
        (new BukuController())->detail((int)$action);
        break;

    // CART
    case 'cart':
        $c = new CartController();
        if ($action === 'add' && $param) {
            $c->add((int)$param);
        } elseif ($action === 'remove' && $param) {
            $c->remove((int)$param);
        } else {
            $c->index();
        }
        break;

    // CHECKOUT
    case 'checkout':
        $c = new PeminjamanController();
        if ($action === 'upload' && $param) {
            $_SERVER['REQUEST_METHOD'] === 'POST'
                ? $c->processUploadBukti((int)$param)
                : $c->uploadBukti((int)$param);
        } else {
            $_SERVER['REQUEST_METHOD'] === 'POST'
                ? $c->processCheckout()
                : $c->checkout();
        }
        break;

    // PEMINJAMAN
    case 'peminjaman':
        $c = new PeminjamanController();
        if ($action === 'riwayat') {
            $c->riwayat();
        } elseif ($action === 'detail' && $param) {
            $c->detail((int)$param);
        } else {
            $c->riwayat();
        }
        break;

    // ULASAN
    case 'ulasan':
        if ($action === 'store') {
            (new UlasanController())->store();
        }
        break;

    // ADMIN
    case 'admin':
        switch ($action) {
            case 'dashboard':
            case '':
                (new AdminController())->dashboard();
                break;

            case 'buku':
                $c = new BukuController();
                if ($param === 'create') {
                    $_SERVER['REQUEST_METHOD'] === 'POST' ? $c->store() : $c->create();
                } elseif ($param === 'edit' && $param2) {
                    $_SERVER['REQUEST_METHOD'] === 'POST' ? $c->update((int)$param2) : $c->edit((int)$param2);
                } elseif ($param === 'delete' && $param2) {
                    $c->delete((int)$param2);
                } else {
                    $c->adminIndex();
                }
                break;

            case 'verifikasi':
                $c = new AdminController();
                if ($param === 'deposit') {
                    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $param2) {
                        $status = SanitizeHelper::input($_POST['status'] ?? 'rejected');
                        $c->prosesVerifikasi((int)$param2, $status);
                    } else {
                        $c->verifikasiDeposit();
                    }
                } elseif ($param === 'peminjaman') {
                    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $param2) {
                        $c->konfirmasiPeminjaman((int)$param2);
                    } else {
                        $c->verifikasiPeminjaman();
                    }
                }
                break;

            case 'pengembalian':
                $c = new AdminController();
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && $param) {
                    $c->prosesPengembalian((int)$param);
                } else {
                    $c->pengembalian();
                }
                break;

            default:
                (new AdminController())->dashboard();
        }
        break;

    default:
        http_response_code(404);
        echo '<div style="font-family:sans-serif;text-align:center;padding:80px">
                <h1>404</h1><p>Halaman tidak ditemukan.</p>
                <a href="' . BASE_URL . '">Kembali ke Beranda</a>
              </div>';
}
