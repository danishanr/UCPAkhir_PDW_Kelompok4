<?php
// Base URL - sesuaikan jika nama folder berbeda
define('BASE_URL', 'http://localhost/perpustakaan/public');
define('BASE_PATH', dirname(dirname(__DIR__)));

// Upload paths
define('UPLOAD_SAMPUL',       BASE_PATH . '/public/uploads/sampul/');
define('UPLOAD_BUKTI_DEPOSIT', BASE_PATH . '/public/uploads/bukti_deposit/');
define('UPLOAD_SAMPUL_URL',       BASE_URL . '/uploads/sampul/');
define('UPLOAD_BUKTI_URL',        BASE_URL . '/uploads/bukti_deposit/');

// Aturan peminjaman
define('MAX_BUKU_KERANJANG', 3);
define('DEPOSIT_PER_BUKU',   50000);
define('DENDA_PER_HARI',     2000);
define('DURASI_PINJAM_HARI', 7);

// Upload
define('MAX_FILE_SIZE', 2 * 1024 * 1024); // 2MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/jpg']);
define('ALLOWED_DEPOSIT_TYPES', ['image/jpeg', 'image/png', 'image/jpg', 'application/pdf']);
