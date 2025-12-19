<?php

namespace App\Models;

use PDO;

class Booking {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function create(int $user_id, int $property_id, string $booking_date, string $message = ''): int {
        $stmt = $this->pdo->prepare("INSERT INTO bookings (user_id, property_id, booking_date, message, status) VALUES (?, ?, ?, ?, 'pending')");
        $stmt->execute([$user_id, $property_id, $booking_date, $message]);
        return $this->pdo->lastInsertId();
    }

    public function getAll(): array {
        $stmt = $this->pdo->prepare("SELECT b.*, p.title as property_title, u.username FROM bookings b JOIN properties p ON b.property_id = p.id JOIN users u ON b.user_id = u.id ORDER BY b.created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateStatus(int $id, string $status): bool {
        $stmt = $this->pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }

    public function findById(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM bookings WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM bookings WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function getByUser(int $user_id): array {
        $stmt = $this->pdo->prepare("SELECT b.*, p.title as property_title FROM bookings b JOIN properties p ON b.property_id = p.id WHERE b.user_id = ? ORDER BY b.booking_date DESC");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}