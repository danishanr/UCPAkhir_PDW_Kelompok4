<?php
class BuktiDepositModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create(array $data): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO bukti_deposit (id_user, id_peminjaman, file_path)
             VALUES (:id_user, :id_peminjaman, :file_path)"
        );
        return $stmt->execute([
            ':id_user'       => $data['id_user'],
            ':id_peminjaman' => $data['id_peminjaman'],
            ':file_path'     => $data['file_path'],
        ]);
    }

    public function getByPeminjaman(int $idPeminjaman): ?array {
        $stmt = $this->db->prepare(
            "SELECT * FROM bukti_deposit WHERE id_peminjaman = :id_peminjaman ORDER BY created_at DESC LIMIT 1"
        );
        $stmt->execute([':id_peminjaman' => $idPeminjaman]);
        return $stmt->fetch() ?: null;
    }

    public function getPending(): array {
        $stmt = $this->db->query(
            "SELECT bd.*, u.nama as nama_user, p.total_deposit
             FROM bukti_deposit bd
             JOIN users u ON bd.id_user = u.id
             JOIN peminjaman p ON bd.id_peminjaman = p.id
             WHERE bd.status_verifikasi = 'pending'
             ORDER BY bd.created_at ASC"
        );
        return $stmt->fetchAll();
    }

    public function updateStatus(int $id, string $status, string $catatan = ''): bool {
        $stmt = $this->db->prepare(
            "UPDATE bukti_deposit SET status_verifikasi = :status, catatan = :catatan WHERE id = :id"
        );
        return $stmt->execute([':status' => $status, ':catatan' => $catatan, ':id' => $id]);
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM bukti_deposit WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function countPending(): int {
        return (int) $this->db->query("SELECT COUNT(*) FROM bukti_deposit WHERE status_verifikasi = 'pending'")->fetchColumn();
    }
}
