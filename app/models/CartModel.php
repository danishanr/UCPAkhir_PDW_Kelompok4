<?php
class CartModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getByUser(int $userId): array {
        $stmt = $this->db->prepare(
            "SELECT k.*, b.judul, b.penulis, b.sampul, b.stok, b.kategori
             FROM keranjang k
             JOIN buku b ON k.id_buku = b.id
             WHERE k.id_user = :id_user
             ORDER BY k.created_at ASC"
        );
        $stmt->execute([':id_user' => $userId]);
        return $stmt->fetchAll();
    }

    public function add(int $userId, int $bukuId): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO keranjang (id_user, id_buku) VALUES (:id_user, :id_buku)"
        );
        return $stmt->execute([':id_user' => $userId, ':id_buku' => $bukuId]);
    }

    public function remove(int $id, int $userId): bool {
        $stmt = $this->db->prepare(
            "DELETE FROM keranjang WHERE id = :id AND id_user = :id_user"
        );
        return $stmt->execute([':id' => $id, ':id_user' => $userId]);
    }

    public function clearByUser(int $userId): bool {
        $stmt = $this->db->prepare("DELETE FROM keranjang WHERE id_user = :id_user");
        return $stmt->execute([':id_user' => $userId]);
    }

    public function countByUser(int $userId): int {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM keranjang WHERE id_user = :id_user");
        $stmt->execute([':id_user' => $userId]);
        return (int) $stmt->fetchColumn();
    }

    public function isInCart(int $userId, int $bukuId): bool {
        $stmt = $this->db->prepare(
            "SELECT id FROM keranjang WHERE id_user = :id_user AND id_buku = :id_buku"
        );
        $stmt->execute([':id_user' => $userId, ':id_buku' => $bukuId]);
        return $stmt->fetch() !== false;
    }
}
