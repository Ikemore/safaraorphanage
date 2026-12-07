<?php

declare(strict_types=1);

require_once __DIR__ . '/Model.php';

class Admin extends Model
{
    public static function findByEmail(string $email): ?array
    {
        $stmt = self::db()->prepare('SELECT * FROM admins WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => strtolower(trim($email))]);
        $admin = $stmt->fetch();

        return $admin ?: null;
    }

    public static function findById(int $id): ?array
    {
        $stmt = self::db()->prepare('SELECT * FROM admins WHERE admin_id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public static function create(array $data): int
    {
        $stmt = self::db()->prepare(
            'INSERT INTO admins (first_name, last_name, email, password_hash, role_id, status, created_at, updated_at) VALUES (:first_name, :last_name, :email, :password_hash, :role_id, :status, NOW(), NOW())'
        );
        $stmt->execute([
            ':first_name' => trim($data['first_name'] ?? ''),
            ':last_name' => trim($data['last_name'] ?? ''),
            ':email' => strtolower(trim($data['email'] ?? '')),
            ':password_hash' => $data['password_hash'] ?? '',
            ':role_id' => (int) ($data['role_id'] ?? 1),
            ':status' => $data['status'] ?? 'active',
        ]);

        return (int) self::db()->lastInsertId();
    }
}
