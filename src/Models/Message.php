<?php

namespace App\Models;

use PDO;

class Message {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function send(int $senderId, int $receiverId, string $message): bool {
        $stmt = $this->pdo->prepare("INSERT INTO messages (sender_id, receiver_id, message_text) VALUES (?, ?, ?)");
        return $stmt->execute([$senderId, $receiverId, $message]);
    }

    public function getConversation(int $userId1, int $userId2): array {
        $stmt = $this->pdo->prepare("SELECT * FROM messages WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?) ORDER BY sent_at ASC");
        $stmt->execute([$userId1, $userId2, $userId2, $userId1]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getInbox(int $userId): array {
        $stmt = $this->pdo->prepare("SELECT m.*, u.username as sender_username FROM messages m JOIN users u ON m.sender_id = u.id WHERE m.receiver_id = ? ORDER BY m.sent_at DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function markAsRead(int $messageId, int $userId): bool {
        $stmt = $this->pdo->prepare("UPDATE messages SET is_read = 1 WHERE id = ? AND receiver_id = ?");
        return $stmt->execute([$messageId, $userId]);
    }

    public function getAll(): array {
        $stmt = $this->pdo->prepare("SELECT m.*, u.username as sender_username, r.username as receiver_username FROM messages m JOIN users u ON m.sender_id = u.id JOIN users r ON m.receiver_id = r.id ORDER BY m.sent_at DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}