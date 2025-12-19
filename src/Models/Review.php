<?php

namespace App\Models;

use PDO;

class Review {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function create(int $userId, int $propertyId, int $rating, string $reviewText = ''): bool {
        $stmt = $this->pdo->prepare("INSERT INTO reviews (user_id, property_id, rating, review_text) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE rating = VALUES(rating), review_text = VALUES(review_text)");
        return $stmt->execute([$userId, $propertyId, $rating, $reviewText]);
    }

    public function getByProperty(int $propertyId): array {
        $stmt = $this->pdo->prepare("SELECT r.*, u.username FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.property_id = ? ORDER BY r.created_at DESC");
        $stmt->execute([$propertyId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAverageRating(int $propertyId): ?float {
        $stmt = $this->pdo->prepare("SELECT AVG(rating) as avg_rating FROM reviews WHERE property_id = ?");
        $stmt->execute([$propertyId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['avg_rating'] ? (float)$result['avg_rating'] : null;
    }

    public function hasReviewed(int $userId, int $propertyId): bool {
        $stmt = $this->pdo->prepare("SELECT 1 FROM reviews WHERE user_id = ? AND property_id = ?");
        $stmt->execute([$userId, $propertyId]);
        return $stmt->fetch() !== false;
    }
}