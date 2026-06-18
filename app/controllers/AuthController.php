<?php
class AuthController {
    private UserModel $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }

    public function login(): void {
        if (SessionHelper::isLoggedIn()) {
            RedirectHelper::to(SessionHelper::isAdmin() ? 'admin/dashboard' : 'katalog');
        }
        require BASE_PATH . '/app/views/auth/login.php';
    }

    public function doLogin(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            RedirectHelper::to('login');
        }

        $email    = SanitizeHelper::input($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!SanitizeHelper::validateEmail($email)) {
            RedirectHelper::withError('login', 'Format email tidak valid.');
        }

        $user = $this->userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            RedirectHelper::withError('login', 'Email atau password salah.');
        }

        if (!$user['status_aktif']) {
            RedirectHelper::withError('login', 'Akun Anda telah dinonaktifkan.');
        }

        SessionHelper::set('user_id',   $user['id']);
        SessionHelper::set('role',       $user['role']);
        SessionHelper::set('user_data',  $user);

        if ($user['role'] === 'admin') {
            RedirectHelper::withSuccess('admin/dashboard', 'Selamat datang, ' . $user['nama'] . '!');
        } else {
            RedirectHelper::withSuccess('katalog', 'Selamat datang, ' . $user['nama'] . '!');
        }
    }

    public function register(): void {
        if (SessionHelper::isLoggedIn()) {
            RedirectHelper::to('katalog');
        }
        require BASE_PATH . '/app/views/auth/register.php';
    }

    public function doRegister(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            RedirectHelper::to('register');
        }

        $nama     = SanitizeHelper::input($_POST['nama'] ?? '');
        $email    = SanitizeHelper::input($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm_password'] ?? '';

        if (empty($nama) || empty($email) || empty($password)) {
            RedirectHelper::withError('register', 'Semua field wajib diisi.');
        }
        if (!SanitizeHelper::validateEmail($email)) {
            RedirectHelper::withError('register', 'Format email tidak valid.');
        }
        if (strlen($password) < 6) {
            RedirectHelper::withError('register', 'Password minimal 6 karakter.');
        }
        if ($password !== $confirm) {
            RedirectHelper::withError('register', 'Konfirmasi password tidak cocok.');
        }
        if ($this->userModel->emailExists($email)) {
            RedirectHelper::withError('register', 'Email sudah terdaftar.');
        }

        $this->userModel->create([
            'nama'     => $nama,
            'email'    => $email,
            'password' => password_hash($password, PASSWORD_BCRYPT),
            'role'     => 'anggota',
        ]);

        RedirectHelper::withSuccess('login', 'Registrasi berhasil! Silakan login.');
    }

    public function logout(): void {
        SessionHelper::destroy();
        RedirectHelper::withSuccess('login', 'Anda telah berhasil logout.');
    }
}
