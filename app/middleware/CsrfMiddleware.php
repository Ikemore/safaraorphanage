<?php

declare(strict_types=1);

class CsrfMiddleware
{
    public static function validate(): bool
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $token = $_POST['csrf_token'] ?? '';
        return is_valid_csrf((string) $token);
    }
}
