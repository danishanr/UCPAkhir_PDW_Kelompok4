<?php
class BukuModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll(array $filters = []): array {
        $sql    = "SELECT * FROM buku WHERE 1=1";
        $params = [];

        if (!empty($filters['search'])) {
            $sql .= " AND (judul LIKE :search OR penulis LIKE :search2)";
            $params[':search']  = '%' . $filters['search'] . '%';
            $params[':search2'] = '%' . $filters['search'] . '%';
        }
        if (!empty($filters['kategori'])) {
            $sql .= " AND kategori = :kategori";
            $params[':kategori'] = $filters['kategori'];
        }
        if (!empty($filters['genre'])) {
            $sql .= " AND genre = :genre";
            $params[':genre'] = $filters['genre'];
        }

        $sql .= " ORDER BY created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM buku WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO buku (judul, penulis, penerbit, tahun_terbit, isbn, sampul, stok, kategori, genre, deskripsi)
             VALUES (:judul, :penulis, :penerbit, :tahun_terbit, :isbn, :sampul, :stok, :kategori, :genre, :deskripsi)"
        );
        return $stmt->execute([
            ':judul'        => $data['judul'],
            ':penulis'      => $data['penulis'],
            ':penerbit'     => $data['penerbit'] ?? null,
            ':tahun_terbit' => $data['tahun_terbit'] ?? null,
            ':isbn'         => $data['isbn'] ?? null,
            ':sampul'       => $data['sampul'] ?? null,
            ':stok'         => $data['stok'] ?? 0,
            ':kategori'     => $data['kategori'] ?? null,
            ':genre'        => $data['genre'] ?? null,
            ':deskripsi'    => $data['deskripsi'] ?? null,
        ]);
    }

    public function update(int $id, array $data): bool {
        $stmt = $this->db->prepare(
            "UPDATE buku SET judul=:judul, penulis=:penulis, penerbit=:penerbit,
             tahun_terbit=:tahun_terbit, isbn=:isbn, sampul=:sampul, stok=:stok,
             kategori=:kategori, genre=:genre, deskripsi=:deskripsi WHERE id=:id"
        );
        return $stmt->execute([
            ':judul'        => $data['judul'],
            ':penulis'      => $data['penulis'],
            ':penerbit'     => $data['penerbit'] ?? null,
            ':tahun_terbit' => $data['tahun_terbit'] ?? null,
            ':isbn'         => $data['isbn'] ?? null,
            ':sampul'       => $data['sampul'] ?? null,
            ':stok'         => $data['stok'] ?? 0,
            ':kategori'     => $data['kategori'] ?? null,
            ':genre'        => $data['genre'] ?? null,
            ':deskripsi'    => $data['deskripsi'] ?? null,
            ':id'           => $id,
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM buku WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function kurangiStok(int $id, int $jumlah = 1): bool {
        $stmt = $this->db->prepare("UPDATE buku SET stok = stok - :jumlah WHERE id = :id AND stok >= :jumlah2");
        return $stmt->execute([':jumlah' => $jumlah, ':id' => $id, ':jumlah2' => $jumlah]);
    }

    public function tambahStok(int $id, int $jumlah = 1): bool {
        $stmt = $this->db->prepare("UPDATE buku SET stok = stok + :jumlah WHERE id = :id");
        return $stmt->execute([':jumlah' => $jumlah, ':id' => $id]);
    }

    public function getKategori(): array {
        return $this->db->query("SELECT DISTINCT kategori FROM buku WHERE kategori IS NOT NULL ORDER BY kategori")->fetchAll(PDO::FETCH_COLUMN);
    }

    public function getGenre(): array {
        return $this->db->query("SELECT DISTINCT genre FROM buku WHERE genre IS NOT NULL ORDER BY genre")->fetchAll(PDO::FETCH_COLUMN);
    }

    public function getTotalBuku(): int {
        return (int) $this->db->query("SELECT COUNT(*) FROM buku")->fetchColumn();
    }

    public function getLastInsertId(): int {
        return (int) $this->db->lastInsertId();
    }
}
