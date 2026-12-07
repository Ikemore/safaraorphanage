<?php

declare(strict_types=1);

return [
    'paystack' => [
        'public_key' => env('PAYSTACK_PUBLIC_KEY', ''),
        'secret_key' => env('PAYSTACK_SECRET_KEY', ''),
        'verify_url' => env('PAYSTACK_VERIFY_URL', 'https://api.paystack.co/transaction/verify/'),
        'webhook_secret' => env('PAYSTACK_WEBHOOK_SECRET', ''),
    ],
    'crypto' => [
        'provider' => env('CRYPTO_PROVIDER', 'mock'),
        'api_key' => env('CRYPTO_API_KEY', ''),
        'api_secret' => env('CRYPTO_API_SECRET', ''),
    ],
];
