<?php

class User {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function findByEmail(string $email): array|false {
        $stmt = $this->pdo->prepare("
            SELECT * FROM user WHERE email = ? AND isActive = 1
        ");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function getAll(): array {
        $stmt = $this->pdo->query("
            SELECT idUser, nom, prenom, email, role, dateInscription, isActive
            FROM user
            ORDER BY dateInscription DESC
        ");
        return $stmt->fetchAll();
    }

    public function getById(int $id): array|false {
        $stmt = $this->pdo->prepare("
            SELECT idUser, nom, prenom, email, role, isActive
            FROM user WHERE idUser = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create(array $data): bool {
        $stmt = $this->pdo->prepare("
            INSERT INTO user (nom, prenom, email, password, role)
            VALUES (?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['nom'],
            $data['prenom'],
            $data['email'],
            password_hash($data['password'], PASSWORD_BCRYPT),
            $data['role'],
        ]);
    }

    public function update(int $id, array $data): bool {
        $stmt = $this->pdo->prepare("
            UPDATE user SET nom=?, prenom=?, email=?, role=?, isActive=?
            WHERE idUser=?
        ");
        return $stmt->execute([
            $data['nom'],
            $data['prenom'],
            $data['email'],
            $data['role'],
            $data['isActive'] ?? 1,
            $id,
        ]);
    }

    public function updatePassword(int $id, string $newPassword): bool {
        $stmt = $this->pdo->prepare("
            UPDATE user SET password = ? WHERE idUser = ?
        ");
        return $stmt->execute([password_hash($newPassword, PASSWORD_BCRYPT), $id]);
    }

    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM user WHERE idUser = ?");
        return $stmt->execute([$id]);
    }

    public function emailExiste(string $email, ?int $excludeId = null): bool {
        if ($excludeId) {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM user WHERE email = ? AND idUser != ?");
            $stmt->execute([$email, $excludeId]);
        } else {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM user WHERE email = ?");
            $stmt->execute([$email]);
        }
        return (int)$stmt->fetchColumn() > 0;
    }
}