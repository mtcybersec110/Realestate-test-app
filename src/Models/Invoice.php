<?php

namespace App\Models;

use PDO;

class Invoice {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function create(?int $bookingId, int $userId, float $amount, ?string $dueDate = null, ?string $notes = null): bool {
        $stmt = $this->pdo->prepare("INSERT INTO invoices (booking_id, user_id, amount, due_date, notes) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$bookingId, $userId, $amount, $dueDate, $notes]);
    }

    public function getAll(): array {
        $stmt = $this->pdo->prepare("SELECT i.*, b.property_id, p.title as property_title, u.username FROM invoices i LEFT JOIN bookings b ON i.booking_id = b.id LEFT JOIN properties p ON b.property_id = p.id LEFT JOIN users u ON i.user_id = u.id ORDER BY i.created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM invoices WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function updateStatus(int $id, string $status): bool {
        $stmt = $this->pdo->prepare("UPDATE invoices SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }

    public function existsForBooking(int $bookingId): bool {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM invoices WHERE booking_id = ?");
        $stmt->execute([$bookingId]);
        return $stmt->fetchColumn() > 0;
    }

    public function markOverdue(): void {
        $stmt = $this->pdo->prepare("UPDATE invoices SET status = 'overdue' WHERE status = 'pending' AND due_date < CURDATE()");
        $stmt->execute();
    }

    public function getByUser(int $user_id): array {
        $stmt = $this->pdo->prepare("SELECT i.*, b.property_id, p.title as property_title FROM invoices i LEFT JOIN bookings b ON i.booking_id = b.id LEFT JOIN properties p ON b.property_id = p.id WHERE i.user_id = ? ORDER BY i.created_at DESC");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createRentInvoice(int $tenant_id, float $amount, string $due_date): bool {
        $stmt = $this->pdo->prepare("INSERT INTO invoices (tenant_id, user_id, amount, due_date, notes, status) SELECT id, user_id, ?, ?, CONCAT('Rent for ', name, ' - ', MONTHNAME(?)), 'pending' FROM tenants WHERE id = ?");
        return $stmt->execute([$amount, $due_date, $due_date, $tenant_id]);
    }
}