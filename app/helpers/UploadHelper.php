<?php
class UploadHelper {
    public static function uploadFile(array $file, string $targetDir, array $allowedTypes = ['jpg','jpeg','png','pdf']): array {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'message' => 'Upload gagal. Kode error: ' . $file['error']];
        }

        if ($file['size'] > MAX_FILE_SIZE) {
            return ['success' => false, 'message' => 'Ukuran file melebihi batas 2MB.'];
        }

        $finfo    = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        $mimeToExt = [
            'image/jpeg'      => 'jpg',
            'image/jpg'       => 'jpg',
            'image/png'       => 'png',
            'application/pdf' => 'pdf',
        ];

        if (!isset($mimeToExt[$mimeType])) {
            return ['success' => false, 'message' => 'Tipe file tidak diizinkan.'];
        }

        $ext = $mimeToExt[$mimeType];
        if (!in_array($ext, $allowedTypes)) {
            return ['success' => false, 'message' => 'Ekstensi file tidak diizinkan.'];
        }

        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $filename = uniqid('file_', true) . '.' . $ext;
        $targetPath = rtrim($targetDir, '/') . '/' . $filename;

        if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
            return ['success' => false, 'message' => 'Gagal memindahkan file.'];
        }

        return ['success' => true, 'filename' => $filename];
    }

    public static function deleteFile(string $filePath): bool {
        if (file_exists($filePath)) {
            return unlink($filePath);
        }
        return false;
    }
}
