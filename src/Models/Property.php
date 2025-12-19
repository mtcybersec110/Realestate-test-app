<?php

namespace App\Models;

use PDO;

class Property {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function create(string $title, string $description, float $price, string $location, ?int $bedrooms, ?int $bathrooms, ?string $image_path, int $user_id, ?string $property_type = null, ?array $image_paths = null, ?float $latitude = null, ?float $longitude = null): bool {
        $image_hashes = null;
        if ($image_paths) {
            $hashes = [];
            foreach ($image_paths as $path) {
                $full_path = __DIR__ . '/../../public/' . $path;
                if (file_exists($full_path)) {
                    $hashes[] = hash_file('sha256', $full_path);
                } else {
                    $hashes[] = null;
                }
            }
            $image_hashes = json_encode($hashes);
        }
        $stmt = $this->pdo->prepare("INSERT INTO properties (title, description, price, location, bedrooms, bathrooms, image_path, user_id, property_type, image_paths, image_hashes, latitude, longitude) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$title, $description, $price, $location, $bedrooms, $bathrooms, $image_path, $user_id, $property_type, $image_paths ? json_encode($image_paths) : null, $image_hashes, $latitude, $longitude]);
    }

    public function getAll(int $limit = 10, int $offset = 0): array {
        $limit = (int)$limit;
        $offset = (int)$offset;
        $sql = "SELECT * FROM properties ORDER BY created_at DESC LIMIT $limit OFFSET $offset";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function search(?string $query, ?float $min_price, ?float $max_price, ?string $location, ?int $bedrooms, ?int $bathrooms, ?string $property_type, string $order_by = 'created_at DESC'): array {
        $sql = "SELECT * FROM properties WHERE 1=1";
        $params = [];
        if ($query) {
            $sql .= " AND (title LIKE ? OR description LIKE ?)";
            $params[] = "%$query%";
            $params[] = "%$query%";
        }
        if ($min_price !== null) {
            $sql .= " AND price >= ?";
            $params[] = $min_price;
        }
        if ($max_price !== null) {
            $sql .= " AND price <= ?";
            $params[] = $max_price;
        }
        if ($location) {
            $sql .= " AND location LIKE ?";
            $params[] = "%$location%";
        }
        if ($bedrooms !== null) {
            $sql .= " AND bedrooms >= ?";
            $params[] = $bedrooms;
        }
        if ($bathrooms !== null) {
            $sql .= " AND bathrooms >= ?";
            $params[] = $bathrooms;
        }
        if ($property_type) {
            $sql .= " AND property_type = ?";
            $params[] = $property_type;
        }
        $sql .= " ORDER BY $order_by";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM properties WHERE id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    public function update(int $id, array $data): bool {
        if (isset($data['image_paths']) && is_array($data['image_paths'])) {
            $hashes = [];
            foreach ($data['image_paths'] as $path) {
                $full_path = __DIR__ . '/../../public/' . $path;
                if (file_exists($full_path)) {
                    $hashes[] = hash_file('sha256', $full_path);
                } else {
                    $hashes[] = null;
                }
            }
            $data['image_hashes'] = json_encode($hashes);
        }
        $fields = [];
        $params = [];
        foreach ($data as $key => $value) {
            $fields[] = "$key = ?";
            $params[] = $value;
        }
        $params[] = $id;
        $sql = "UPDATE properties SET " . implode(', ', $fields) . " WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    public function getTotal(): int {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) as total FROM properties");
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)$result['total'];
    }

    public function checkFileIntegrity(int $id): array {
        $property = $this->findById($id);
        if (!$property) return ['valid' => false, 'message' => 'Property not found'];
        
        $image_paths = json_decode($property['image_paths'] ?? '[]', true) ?: [];
        $stored_hashes = json_decode($property['image_hashes'] ?? '[]', true) ?: [];
        
        $issues = [];
        foreach ($image_paths as $index => $path) {
            $full_path = __DIR__ . '/../../public/' . $path;
            if (!file_exists($full_path)) {
                $issues[] = "File missing: $path";
                continue;
            }
            $current_hash = hash_file('sha256', $full_path);
            $stored_hash = $stored_hashes[$index] ?? null;
            if ($stored_hash && $current_hash !== $stored_hash) {
                $issues[] = "Hash mismatch for: $path";
            }
        }
        
        return [
            'valid' => empty($issues),
            'issues' => $issues
        ];
    }

    public function geocodeAddress(string $address): ?array {
        $url = "https://nominatim.openstreetmap.org/search?format=json&q=" . urlencode($address);
        $context = stream_context_create([
            'http' => [
                'header' => 'User-Agent: RealEstatePlatform/1.0'
            ]
        ]);
        $response = file_get_contents($url, false, $context);
        if ($response) {
            $data = json_decode($response, true);
            if (!empty($data)) {
                return [
                    'latitude' => (float)$data[0]['lat'],
                    'longitude' => (float)$data[0]['lon']
                ];
            }
        }
        return null;
    }

    public function getAllByUser(int $user_id): array {
        $stmt = $this->pdo->prepare("SELECT * FROM properties WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}