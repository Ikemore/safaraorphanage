<?php

declare(strict_types=1);

$root = dirname(__DIR__);
require $root . '/app/helpers/functions.php';
require $root . '/app/config/app.php';

$dbConfig = config('db');
$required = ['host', 'port', 'name', 'username'];
foreach ($required as $key) {
    if (!is_array($dbConfig) || !isset($dbConfig[$key]) || $dbConfig[$key] === '') {
        echo "Missing database setting: {$key}.\n";
        exit(1);
    }
}

if ($argc < 3) {
    echo "Usage: php create_admin.php <email> <password> [first_name] [last_name]\n";
    exit(1);
}

$email = strtolower(trim($argv[1]));
$password = (string) $argv[2];
$firstName = $argv[3] ?? 'System';
$lastName = $argv[4] ?? 'Administrator';

$dsn = sprintf(
    'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
    $dbConfig['host'],
    $dbConfig['port'],
    $dbConfig['name']
);
$pdo = new PDO($dsn, (string) $dbConfig['username'], (string) $dbConfig['password'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

$roleStmt = $pdo->query('SELECT role_id FROM roles WHERE role_name = "Super Administrator" LIMIT 1');
$role = $roleStmt->fetch();
if (!$role) {
    echo "Role not found. Import the database schema first.\n";
    exit(1);
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare('INSERT INTO admins (role_id, first_name, last_name, email, password_hash, status, created_at, updated_at) VALUES (:role_id, :first_name, :last_name, :email, :password_hash, "active", NOW(), NOW())');
$stmt->execute([
    ':role_id' => (int) $role['role_id'],
    ':first_name' => $firstName,
    ':last_name' => $lastName,
    ':email' => $email,
    ':password_hash' => $hash,
]);

echo "Administrator created with email {$email}.\n";
