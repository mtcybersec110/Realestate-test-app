<?php

namespace App\Models;

use PDO;

class Vendor {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function create(string $name, string $email, string $phone, string $specialty): bool {
        $stmt = $this->pdo->prepare("INSERT INTO vendors (name, email, phone, specialty) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$name, $email, $phone, $specialty]);
    }

    public function getAll(): array {
        $stmt = $this->pdo->prepare("SELECT * FROM vendors ORDER BY name");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM vendors WHERE id = ?");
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
        $stmt = $this->pdo->prepare("UPDATE vendors SET " . implode(', ', $fields) . " WHERE id = ?");
        return $stmt->execute($params);
    }

    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM vendors WHERE id = ?");
        return $stmt->execute([$id]);
    }
}