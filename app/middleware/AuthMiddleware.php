<?php

declare(strict_types=1);

class AuthMiddleware
{
    public static function requireLogin(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (empty($_SESSION['admin_id'])) {
            redirect('/admin/login.php');
        }
    }
}
