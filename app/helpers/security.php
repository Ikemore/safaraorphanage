<?php

declare(strict_types=1);

function hash_password(string $password): string
{
    return password_hash($password, PASSWORD_DEFAULT);
}

function verify_password(string $password, string $hash): bool
{
    return password_verify($password, $hash);
}

function is_valid_csrf(string $token): bool
{
    start_app_session();

    return isset($_SESSION['csrf_token']) && hash_equals((string) $_SESSION['csrf_token'], (string) $token);
}

function protect_admin_route(): void
{
    start_app_session();

    if (empty($_SESSION['admin_id'])) {
        $_SESSION['flash']['error'] = 'You must be logged in to access this area.';
        redirect('/admin/login.php');
    }
}

function rate_limit(string $key, int $limit = 10, int $windowSeconds = 300): bool
{
    start_app_session();

    $bucketKey = 'rate_limit:' . $key;
    $now = time();
    $bucket = $_SESSION[$bucketKey] ?? ['count' => 0, 'time' => $now];

    if ($now - (int) $bucket['time'] > $windowSeconds) {
        $bucket = ['count' => 0, 'time' => $now];
    }

    if ((int) $bucket['count'] >= $limit) {
        return false;
    }

    $bucket['count']++;
    $_SESSION[$bucketKey] = $bucket;
    return true;
}

function safe_upload_path(string $name): string
{
    $safeBase = preg_replace('/[^a-zA-Z0-9._-]+/', '-', $name);
    return $safeBase ?: 'upload';
}
