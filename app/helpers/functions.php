<?php

declare(strict_types=1);

function app_root(): string
{
    return dirname(__DIR__, 2);
}

function start_app_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    if (headers_sent($file, $line)) {
        throw new RuntimeException(sprintf('Cannot start the application session after output at %s:%d.', $file, $line));
    }

    $https = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => (int) (getenv('SESSION_LIFETIME') ?: 3600),
        'path' => '/',
        'secure' => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    if (!session_start()) {
        throw new RuntimeException('Unable to start the application session.');
    }
}

function config(string $key, mixed $default = null): mixed
{
    static $config = null;

    if ($config === null) {
        $config = (static function (): array {
            $loadedConfig = require dirname(__DIR__) . '/config/app.php';
            if (!is_array($loadedConfig)) {
                throw new RuntimeException('The application configuration must return an array.');
            }

            return $loadedConfig;
        })();
    }

    $segments = explode('.', $key);
    $value = $config;
    foreach ($segments as $segment) {
        if (!is_array($value) || !array_key_exists($segment, $value)) {
            return $default;
        }
        $value = $value[$segment];
    }

    return $value ?? $default;
}

function env(string $key, mixed $default = null): mixed
{
    $value = getenv($key);
    if ($value === false || $value === '') {
        return $default;
    }

    return $value;
}

function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $driver = (string) config('db.driver', 'mysql');
    $host = (string) config('db.host', '127.0.0.1');
    $port = (string) config('db.port', '3306');
    $name = (string) config('db.name', 'orphanage_management');
    $username = (string) config('db.username', 'root');
    $password = (string) config('db.password', '');

    if ($driver === 'sqlite') {
        $dsn = 'sqlite:' . app_root() . '/database/orphanage_management.sqlite';
    } else {
        $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $host, $port, $name);
    }

    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    return $pdo;
}

function e(string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function whatsapp_url(string $message = 'Hello SafaraOrphanage, I would like to learn more about supporting your work.'): string
{
    $number = preg_replace('/\D+/', '', (string) config('contact.whatsapp', ''));
    if ($number === null || strlen($number) < 8 || strlen($number) > 15) {
        throw new RuntimeException('CONTACT_WHATSAPP must be a valid international phone number.');
    }

    return 'https://wa.me/' . $number . '?text=' . rawurlencode($message);
}

function redirect(string $path): void
{
    $base = rtrim((string) config('app_url', 'http://localhost'), '/');
    $target = $base . '/' . ltrim($path, '/');
    header('Location: ' . $target, true, 302);
    exit;
}

function public_url(string $path = ''): string
{
    $host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
    $isLocal = str_starts_with($host, 'localhost') || str_starts_with($host, '127.0.0.1');

    if ($isLocal) {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $base = $scheme . '://' . $host;
        return rtrim($base, '/') . '/' . ltrim($path, '/');
    }

    $base = rtrim((string) config('app_url', 'http://localhost'), '/');
    $publicPath = trim((string) config('public_path', '/public'), '/');
    $prefix = $publicPath === '' ? '' : '/' . $publicPath;
    return $base . $prefix . '/' . ltrim($path, '/');
}

function admin_url(string $path = ''): string
{
    $base = rtrim((string) config('app_url', 'http://localhost'), '/');
    return $base . '/admin/' . ltrim($path, '/');
}

function csrf_token(): string
{
    start_app_session();

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function flash(string $key, mixed $value = null): mixed
{
    start_app_session();

    if ($value === null) {
        $result = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return $result;
    }

    $_SESSION['flash'][$key] = $value;
    return $value;
}

function generate_reference(string $prefix = 'DON'): string
{
    return strtoupper($prefix) . '-' . date('YmdHis') . '-' . strtoupper(bin2hex(random_bytes(4)));
}
