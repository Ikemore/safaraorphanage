<?php

declare(strict_types=1);

return [
    'host' => env('SMTP_HOST', ''),
    'port' => (int) env('SMTP_PORT', 587),
    'username' => env('SMTP_USERNAME', ''),
    'password' => env('SMTP_PASSWORD', ''),
    'from_name' => env('SMTP_FROM_NAME', 'SafaraOrphanage'),
    'from_email' => env('SMTP_FROM_EMAIL', 'no-reply@example.com'),
];
