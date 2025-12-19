<?php

namespace App\Models;

use PDO;

class Lead {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function create(int $property_id, string $name, string $email, string $phone, string $message): bool {
        $stmt = $this->pdo->prepare("INSERT INTO leads (property_id, name, email, phone, message) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$property_id, $name, $email, $phone, $message]);
    }

    public function getByPropertyOwner(int $user_id): array {
        $stmt = $this->pdo->prepare("SELECT l.*, p.title as property_title FROM leads l JOIN properties p ON l.property_id = p.id WHERE p.user_id = ? ORDER BY l.created_at DESC");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAll(): array {
        $stmt = $this->pdo->prepare("SELECT l.*, p.title as property_title, u.name as owner_name FROM leads l JOIN properties p ON l.property_id = p.id JOIN users u ON p.user_id = u.id ORDER BY l.created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}