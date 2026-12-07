<?php

declare(strict_types=1);

$root = dirname(__DIR__, 2);
$envFile = $root . '/.env';

if (file_exists($envFile)) {
    $env = parse_ini_file($envFile, true, INI_SCANNER_TYPED);
    if (is_array($env)) {
        foreach ($env as $key => $value) {
            if (is_array($value)) {
                continue;
            }
            $_ENV[$key] = $value;
            putenv(sprintf('%s=%s', $key, (string)$value));
        }
    }
}

return [
    'app_name' => getenv('APP_NAME') ?: 'SafaraOrphanage',
    'app_env' => getenv('APP_ENV') ?: 'development',
    'app_url' => getenv('APP_URL') ?: 'https://safaraorphanage.com',
    'public_path' => getenv('PUBLIC_PATH') !== false ? (string) getenv('PUBLIC_PATH') : '',
    'contact' => [
        'email' => getenv('CONTACT_EMAIL') ?: 'apponly79@gmail.com',
        'whatsapp' => getenv('CONTACT_WHATSAPP') ?: '233533316304',
    ],
    'db' => [
        'driver' => getenv('DB_DRIVER') ?: 'mysql',
        'host' => getenv('DB_HOST') ?: '127.0.0.1',
        'port' => getenv('DB_PORT') ?: '3306',
        'name' => getenv('DB_NAME') ?: 'orphanage_management',
        'username' => getenv('DB_USERNAME') ?: 'orphanage',
        'password' => getenv('DB_PASSWORD') ?: '',
    ],
    'paystack' => [
        'public_key' => getenv('PAYSTACK_PUBLIC_KEY') ?: '',
        'secret_key' => getenv('PAYSTACK_SECRET_KEY') ?: '',
        'verify_url' => getenv('PAYSTACK_VERIFY_URL') ?: 'https://api.paystack.co/transaction/verify/',
        'webhook_secret' => getenv('PAYSTACK_WEBHOOK_SECRET') ?: '',
    ],
    'cryptocurrency' => [
        'provider' => getenv('CRYPTO_PROVIDER') ?: 'mock',
        'api_key' => getenv('CRYPTO_API_KEY') ?: '',
        'api_secret' => getenv('CRYPTO_API_SECRET') ?: '',
    ],
    'smtp' => [
        'host' => getenv('SMTP_HOST') ?: 'smtp.example.com',
        'port' => (int)(getenv('SMTP_PORT') ?: 587),
        'username' => getenv('SMTP_USERNAME') ?: '',
        'password' => getenv('SMTP_PASSWORD') ?: '',
        'from_name' => getenv('SMTP_FROM_NAME') ?: 'SafaraOrphanage',
        'from_email' => getenv('SMTP_FROM_EMAIL') ?: 'no-reply@example.com',
    ],
    'session_lifetime' => (int)(getenv('SESSION_LIFETIME') ?: 3600),
];
