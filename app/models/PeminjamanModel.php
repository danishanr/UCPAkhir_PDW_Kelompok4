<?php
class PeminjamanModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create(array $data): int {
        $stmt = $this->db->prepare(
            "INSERT INTO peminjaman (id_user, tgl_pengambilan, tgl_jatuh_tempo, status, total_deposit)
             VALUES (:id_user, :tgl_pengambilan, :tgl_jatuh_tempo, 'menunggu_bukti', :total_deposit)"
        );
        $stmt->execute([
            ':id_user'         => $data['id_user'],
            ':tgl_pengambilan' => $data['tgl_pengambilan'],
            ':tgl_jatuh_tempo' => $data['tgl_jatuh_tempo'],
            ':total_deposit'   => $data['total_deposit'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare(
            "SELECT p.*, u.nama as nama_user, u.email
             FROM peminjaman p
             JOIN users u ON p.id_user = u.id
             WHERE p.id = :id LIMIT 1"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function getByUser(int $userId): array {
        $stmt = $this->db->prepare(
            "SELECT * FROM peminjaman WHERE id_user = :id_user ORDER BY created_at DESC"
        );
        $stmt->execute([':id_user' => $userId]);
        return $stmt->fetchAll();
    }

    public function getAll(): array {
        $stmt = $this->db->query(
            "SELECT p.*, u.nama as nama_user FROM peminjaman p
             JOIN users u ON p.id_user = u.id
             ORDER BY p.created_at DESC"
        );
        return $stmt->fetchAll();
    }

    public function updateStatus(int $id, string $status): bool {
        $stmt = $this->db->prepare("UPDATE peminjaman SET status = :status WHERE id = :id");
        return $stmt->execute([':status' => $status, ':id' => $id]);
    }

    public function konfirmasi(int $id): bool {
        $tglPinjam     = date('Y-m-d');
        $tglJatuhTempo = date('Y-m-d', strtotime('+' . DURASI_PINJAM_HARI . ' days'));
        $stmt = $this->db->prepare(
            "UPDATE peminjaman SET status='dipinjam', tgl_pinjam=:tgl_pinjam, tgl_jatuh_tempo=:tgl_jatuh_tempo WHERE id=:id"
        );
        return $stmt->execute([':tgl_pinjam' => $tglPinjam, ':tgl_jatuh_tempo' => $tglJatuhTempo, ':id' => $id]);
    }

    public function prosesPengembalian(int $id, float $denda): bool {
        $tglKembali = date('Y-m-d');
        $stmt = $this->db->prepare(
            "UPDATE peminjaman SET status='dikembalikan', tgl_kembali=:tgl_kembali, total_denda=:denda WHERE id=:id"
        );
        return $stmt->execute([':tgl_kembali' => $tglKembali, ':denda' => $denda, ':id' => $id]);
    }

    public function getDipinjam(): array {
        $stmt = $this->db->query(
            "SELECT p.*, u.nama as nama_user FROM peminjaman p
             JOIN users u ON p.id_user = u.id
             WHERE p.status IN ('dipinjam','terlambat')
             ORDER BY p.tgl_jatuh_tempo ASC"
        );
        return $stmt->fetchAll();
    }

    public function getMenungguVerifikasi(): array {
        $stmt = $this->db->query(
            "SELECT p.*, u.nama as nama_user FROM peminjaman p
             JOIN users u ON p.id_user = u.id
             WHERE p.status = 'menunggu_verifikasi'
             ORDER BY p.created_at ASC"
        );
        return $stmt->fetchAll();
    }

    public function countByStatus(string $status): int {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM peminjaman WHERE status = :status");
        $stmt->execute([':status' => $status]);
        return (int) $stmt->fetchColumn();
    }
}
