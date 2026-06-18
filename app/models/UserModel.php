<?php
class UserModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findByEmail(string $email): ?array {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        return $stmt->fetch() ?: null;
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO users (nama, email, password, role) VALUES (:nama, :email, :password, :role)"
        );
        return $stmt->execute([
            ':nama'     => $data['nama'],
            ':email'    => $data['email'],
            ':password' => $data['password'],
            ':role'     => $data['role'] ?? 'anggota',
        ]);
    }

    public function emailExists(string $email): bool {
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);
        return $stmt->fetch() !== false;
    }

    public function updateSaldo(int $id, float $saldo): bool {
        $stmt = $this->db->prepare("UPDATE users SET deposit_saldo = :saldo WHERE id = :id");
        return $stmt->execute([':saldo' => $saldo, ':id' => $id]);
    }

    public function tambahSaldo(int $id, float $jumlah): bool {
        $stmt = $this->db->prepare("UPDATE users SET deposit_saldo = deposit_saldo + :jumlah WHERE id = :id");
        return $stmt->execute([':jumlah' => $jumlah, ':id' => $id]);
    }

    public function kurangiSaldo(int $id, float $jumlah): bool {
        $stmt = $this->db->prepare("UPDATE users SET deposit_saldo = deposit_saldo - :jumlah WHERE id = :id");
        return $stmt->execute([':jumlah' => $jumlah, ':id' => $id]);
    }

    public function getAll(): array {
        return $this->db->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
    }
}
