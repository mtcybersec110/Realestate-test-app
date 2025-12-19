<?php

namespace App\Models;

use PDO;

class Maintenance {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function create(int $property_id, int $user_id, string $description, string $priority = 'medium'): bool {
        $stmt = $this->pdo->prepare("INSERT INTO maintenance_requests (property_id, user_id, description, priority, status) VALUES (?, ?, ?, ?, 'pending')");
        return $stmt->execute([$property_id, $user_id, $description, $priority]);
    }

    public function getAll(): array {
        $stmt = $this->pdo->prepare("SELECT mr.*, p.title as property_title, u.name as requester_name, v.name as vendor_name FROM maintenance_requests mr JOIN properties p ON mr.property_id = p.id JOIN users u ON mr.user_id = u.id LEFT JOIN vendors v ON mr.assigned_vendor = v.id ORDER BY mr.created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByUser(int $user_id): array {
        $stmt = $this->pdo->prepare("SELECT mr.*, p.title as property_title, v.name as vendor_name FROM maintenance_requests mr JOIN properties p ON mr.property_id = p.id LEFT JOIN vendors v ON mr.assigned_vendor = v.id WHERE mr.user_id = ? ORDER BY mr.created_at DESC");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateStatus(int $id, string $status): bool {
        $stmt = $this->pdo->prepare("UPDATE maintenance_requests SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }

    public function assignVendor(int $id, ?int $vendor_id): bool {
        $stmt = $this->pdo->prepare("UPDATE maintenance_requests SET assigned_vendor = ? WHERE id = ?");
        return $stmt->execute([$vendor_id, $id]);
    }

    public function findById(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM maintenance_requests WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }
}