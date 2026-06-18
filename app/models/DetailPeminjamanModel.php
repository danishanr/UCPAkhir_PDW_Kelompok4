<?php
class DetailPeminjamanModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create(int $idPeminjaman, int $idBuku): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO detail_peminjaman (id_peminjaman, id_buku) VALUES (:id_peminjaman, :id_buku)"
        );
        return $stmt->execute([':id_peminjaman' => $idPeminjaman, ':id_buku' => $idBuku]);
    }

    public function getByPeminjaman(int $idPeminjaman): array {
        $stmt = $this->db->prepare(
            "SELECT dp.*, b.judul, b.penulis, b.sampul, b.penerbit
             FROM detail_peminjaman dp
             JOIN buku b ON dp.id_buku = b.id
             WHERE dp.id_peminjaman = :id_peminjaman"
        );
        $stmt->execute([':id_peminjaman' => $idPeminjaman]);
        return $stmt->fetchAll();
    }

    public function getBukuIdsByPeminjaman(int $idPeminjaman): array {
        $stmt = $this->db->prepare(
            "SELECT id_buku FROM detail_peminjaman WHERE id_peminjaman = :id_peminjaman"
        );
        $stmt->execute([':id_peminjaman' => $idPeminjaman]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}
