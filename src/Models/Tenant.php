<?php

namespace App\Models;

use PDO;

class Tenant {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function create(int $property_id, string $name, string $email, string $phone, string $lease_start, string $lease_end, float $rent_amount, int $user_id): bool {
        $stmt = $this->pdo->prepare("INSERT INTO tenants (property_id, name, email, phone, lease_start, lease_end, rent_amount, user_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$property_id, $name, $email, $phone, $lease_start, $lease_end, $rent_amount, $user_id]);
    }

    public function getAllByUser(int $user_id): array {
        $stmt = $this->pdo->prepare("SELECT t.*, p.title as property_title FROM tenants t JOIN properties p ON t.property_id = p.id WHERE t.user_id = ? ORDER BY t.lease_start DESC");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM tenants WHERE id = ?");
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
        $stmt = $this->pdo->prepare("UPDATE tenants SET " . implode(', ', $fields) . " WHERE id = ?");
        return $stmt->execute($params);
    }

    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM tenants WHERE id = ?");
        return $stmt->execute([$id]);
    }
}