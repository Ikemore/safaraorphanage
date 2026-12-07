<?php

declare(strict_types=1);

class RoleMiddleware
{
    public static function requireRole(array $roles): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $current = $_SESSION['admin_role'] ?? '';
        if (!in_array($current, $roles, true)) {
            http_response_code(403);
            die('Access denied.');
        }
    }
}
