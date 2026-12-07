<?php

declare(strict_types=1);

$root = dirname(__DIR__);
require $root . '/app/helpers/functions.php';
require $root . '/app/config/app.php';

$checks = [
    ['PHP version', version_compare(PHP_VERSION, '8.2.0', '>=') ? 'ready' : 'PHP 8.2 or newer is required'],
    ['Environment file', is_file($root . '/.env') ? 'present' : 'missing'],
    ['PDO', extension_loaded('pdo') ? 'ready' : 'missing'],
];

$driver = (string) config('db.driver', 'mysql');
$pdoExtension = match ($driver) {
    'mysql' => 'pdo_mysql',
    'sqlite' => 'pdo_sqlite',
    default => null,
};
$checks[] = ['Database driver', $driver];
$checks[] = ['Database extension', $pdoExtension !== null && extension_loaded($pdoExtension) ? 'ready' : 'missing or unsupported'];
$checks[] = ['OpenSSL', extension_loaded('openssl') ? 'ready' : 'missing'];
$checks[] = ['cURL', function_exists('curl_init') ? 'ready' : 'missing'];

$exitCode = 0;
try {
    $pdo = db();
    $tables = $driver === 'sqlite'
        ? $pdo->query("SELECT name FROM sqlite_master WHERE type = 'table'")->fetchAll(PDO::FETCH_COLUMN)
        : $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    $requiredTables = ['admins', 'roles', 'campaigns', 'donations', 'transactions'];
    $missingTables = array_values(array_diff($requiredTables, $tables));

    $checks[] = ['Database connection', 'ready'];
    $checks[] = ['Required schema', $missingTables === [] ? 'ready' : 'missing tables: ' . implode(', ', $missingTables)];
    if ($missingTables !== []) {
        $exitCode = 1;
    }
} catch (Throwable $e) {
    $checks[] = ['Database connection', 'failed: ' . $e->getMessage()];
    $checks[] = ['Required schema', 'not checked'];
    $exitCode = 1;
}

foreach ($checks as [$label, $value]) {
    echo $label . ': ' . $value . PHP_EOL;
    if (in_array($value, ['missing', 'missing or unsupported'], true) || str_starts_with($value, 'PHP 8.2')) {
        $exitCode = 1;
    }
}

exit($exitCode);
