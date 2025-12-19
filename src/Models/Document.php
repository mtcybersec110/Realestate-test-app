<?php

namespace App\Models;

use PDO;

class Document {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function create(int $user_id, string $title, string $file_path, string $type, ?int $tenant_id = null, ?int $property_id = null): bool {
        $stmt = $this->pdo->prepare("INSERT INTO documents (user_id, title, file_path, type, tenant_id, property_id) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$user_id, $title, $file_path, $type, $tenant_id, $property_id]);
    }

    public function getByUser(int $user_id): array {
        $stmt = $this->pdo->prepare("SELECT * FROM documents WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare("SELECT file_path FROM documents WHERE id = ?");
        $stmt->execute([$id]);
        $doc = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($doc && file_exists(__DIR__ . '/../../public/' . $doc['file_path'])) {
            unlink(__DIR__ . '/../../public/' . $doc['file_path']);
        }
        $stmt = $this->pdo->prepare("DELETE FROM documents WHERE id = ?");
        return $stmt->execute([$id]);
    }
}