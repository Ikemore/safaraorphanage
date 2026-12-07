<?php

declare(strict_types=1);

require_once __DIR__ . '/Model.php';

class Setting extends Model
{
    public static function get(string $key, string $default = ''): string
    {
        $stmt = self::db()->prepare('SELECT value FROM site_settings WHERE setting_key = :key LIMIT 1');
        $stmt->execute([':key' => $key]);
        $row = $stmt->fetch();

        return $row['value'] ?? $default;
    }
}
