<?php
class UlasanModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getByBuku(int $idBuku): array {
        $stmt = $this->db->prepare(
            "SELECT ul.*, u.nama as nama_user
             FROM ulasan ul
             JOIN users u ON ul.id_user = u.id
             WHERE ul.id_buku = :id_buku
             ORDER BY ul.created_at DESC"
        );
        $stmt->execute([':id_buku' => $idBuku]);
        return $stmt->fetchAll();
    }

    public function create(array $data): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO ulasan (id_user, id_buku, rating, komentar)
             VALUES (:id_user, :id_buku, :rating, :komentar)"
        );
        return $stmt->execute([
            ':id_user'  => $data['id_user'],
            ':id_buku'  => $data['id_buku'],
            ':rating'   => $data['rating'],
            ':komentar' => $data['komentar'],
        ]);
    }

    public function sudahUlasan(int $userId, int $bukuId): bool {
        $stmt = $this->db->prepare(
            "SELECT id FROM ulasan WHERE id_user = :id_user AND id_buku = :id_buku"
        );
        $stmt->execute([':id_user' => $userId, ':id_buku' => $bukuId]);
        return $stmt->fetch() !== false;
    }

    public function getRatingRata(int $idBuku): float {
        $stmt = $this->db->prepare("SELECT AVG(rating) FROM ulasan WHERE id_buku = :id_buku");
        $stmt->execute([':id_buku' => $idBuku]);
        return round((float) $stmt->fetchColumn(), 1);
    }
}
