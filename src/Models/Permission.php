<?php

namespace App\Models;

use PDO;

class Permission {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function create(string $name, string $description = ''): bool {
        $stmt = $this->pdo->prepare("INSERT INTO permissions (name, description) VALUES (?, ?)");
        return $stmt->execute([$name, $description]);
    }

    public function getAll(): array {
        $stmt = $this->pdo->prepare("SELECT * FROM permissions");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM permissions WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function update(int $id, array $data): bool {
        $fields = [];
        $params = [];
        foreach ($data as $key => $value) {
            $fields[] = "$key = ?";
            $params[] = $value;
        }
        $params[] = $id;
        $sql = "UPDATE permissions SET " . implode(', ', $fields) . " WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM permissions WHERE id = ?");
        return $stmt->execute([$id]);
    }
}