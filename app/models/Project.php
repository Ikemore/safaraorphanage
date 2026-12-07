<?php

declare(strict_types=1);

require_once __DIR__ . '/Model.php';

class Project extends Model
{
    public static function findAll(): array
    {
        $stmt = self::db()->query('SELECT * FROM projects WHERE status = "published" ORDER BY created_at DESC LIMIT 6');
        return $stmt->fetchAll();
    }
}
