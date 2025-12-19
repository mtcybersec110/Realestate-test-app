<?php

namespace App\Models;

use PDO;
use ZxcvbnPhp\Zxcvbn;

class User {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function create(string $username, string $email, string $password, int $roleId = null): bool {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare("INSERT INTO users (username, email, password, role_id) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$username, $email, $hashed, $roleId]);
    }

    public function findByEmail(string $email): ?array {
        $stmt = $this->pdo->prepare("SELECT u.*, r.name as role_name FROM users u LEFT JOIN roles r ON u.role_id = r.id WHERE u.email = ?");
        $stmt->execute([$email]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    public function findById(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT u.*, r.name as role_name FROM users u LEFT JOIN roles r ON u.role_id = r.id WHERE u.id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    public function verifyPassword(string $password, string $hash): bool {
        return password_verify($password, $hash);
    }

    public function checkPasswordStrength(string $password): array {
        $zxcvbn = new Zxcvbn();
        $strength = $zxcvbn->passwordStrength($password);
        return [
            'score' => $strength['score'], // 0-4, 3+ is good
            'feedback' => $strength['feedback']['suggestions'] ?? []
        ];
    }

    public function getAll(): array {
        $stmt = $this->pdo->prepare("SELECT u.id, u.username, u.email, u.role_id, r.name as role, u.created_at FROM users u LEFT JOIN roles r ON u.role_id = r.id ORDER BY u.created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM users WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function updateRole(int $id, int $roleId): bool {
        $stmt = $this->pdo->prepare("UPDATE users SET role_id = ? WHERE id = ?");
        return $stmt->execute([$roleId, $id]);
    }

    public function updateProfile(int $id, array $data): bool {
        $fields = [];
        $params = [];
        if (isset($data['username'])) {
            $fields[] = "username = ?";
            $params[] = $data['username'];
        }
        if (isset($data['email'])) {
            $fields[] = "email = ?";
            $params[] = $data['email'];
        }
        if (isset($data['password'])) {
            $fields[] = "password = ?";
            $params[] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        if (isset($data['avatar_path'])) {
            $fields[] = "avatar_path = ?";
            $params[] = $data['avatar_path'];
        }
        if (empty($fields)) return false;
        $params[] = $id;
        $sql = "UPDATE users SET " . implode(', ', $fields) . " WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    public function addFavorite(int $userId, int $propertyId): bool {
        $stmt = $this->pdo->prepare("INSERT IGNORE INTO user_favorites (user_id, property_id) VALUES (?, ?)");
        return $stmt->execute([$userId, $propertyId]);
    }

    public function removeFavorite(int $userId, int $propertyId): bool {
        $stmt = $this->pdo->prepare("DELETE FROM user_favorites WHERE user_id = ? AND property_id = ?");
        return $stmt->execute([$userId, $propertyId]);
    }

    public function isFavorite(int $userId, int $propertyId): bool {
        $stmt = $this->pdo->prepare("SELECT 1 FROM user_favorites WHERE user_id = ? AND property_id = ?");
        $stmt->execute([$userId, $propertyId]);
        return $stmt->fetch() !== false;
    }

    public function getFavorites(int $userId): array {
        $stmt = $this->pdo->prepare("SELECT p.* FROM properties p JOIN user_favorites f ON p.id = f.property_id WHERE f.user_id = ? ORDER BY f.created_at DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function hasPermission(int $userId, string $permission): bool {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM users u JOIN role_permissions rp ON u.role_id = rp.role_id JOIN permissions p ON rp.permission_id = p.id WHERE u.id = ? AND p.name = ?");
        $stmt->execute([$userId, $permission]);
        return $stmt->fetchColumn() > 0;
    }

    public function getPermissions(int $userId): array {
        $stmt = $this->pdo->prepare("SELECT p.name FROM permissions p JOIN role_permissions rp ON p.id = rp.permission_id JOIN users u ON rp.role_id = u.role_id WHERE u.id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function incrementFailedAttempts(int $userId): bool {
        $stmt = $this->pdo->prepare("UPDATE users SET failed_attempts = failed_attempts + 1 WHERE id = ?");
        return $stmt->execute([$userId]);
    }

    public function resetFailedAttempts(int $userId): bool {
        $stmt = $this->pdo->prepare("UPDATE users SET failed_attempts = 0, locked_until = NULL WHERE id = ?");
        return $stmt->execute([$userId]);
    }

    public function lockAccount(int $userId, int $minutes = 15): bool {
        $lockedUntil = date('Y-m-d H:i:s', time() + $minutes * 60);
        $stmt = $this->pdo->prepare("UPDATE users SET locked_until = ? WHERE id = ?");
        return $stmt->execute([$lockedUntil, $userId]);
    }
}