<?php

declare(strict_types=1);

class CryptoPaymentService
{
    public function __construct(private array $config = [])
    {
        $this->config = $config ?: [
            'provider' => (string) env('CRYPTO_PROVIDER', 'mock'),
            'api_key' => (string) env('CRYPTO_API_KEY', ''),
            'api_secret' => (string) env('CRYPTO_API_SECRET', ''),
        ];
    }

    public function createInvoice(array $payload): array
    {
        $provider = $this->config['provider'] ?? 'mock';
        if ($provider === 'mock') {
            return [
                'status' => true,
                'data' => [
                    'payment_id' => 'crypto_' . bin2hex(random_bytes(8)),
                    'wallet' => 'bc1qexamplewalletaddress',
                    'network' => 'BTC',
                    'amount' => (string) ($payload['amount'] ?? '0'),
                    'currency' => strtoupper((string) ($payload['currency'] ?? 'BTC')),
                    'expires_at' => gmdate('c', time() + 3600),
                ],
            ];
        }

        return ['status' => false, 'message' => 'Real crypto provider not configured yet.'];
    }

    public function verifyTransaction(string $transactionHash): array
    {
        if ($transactionHash === '') {
            return ['status' => false, 'message' => 'Transaction hash missing.'];
        }

        return ['status' => true, 'data' => ['hash' => $transactionHash, 'confirmed' => false]];
    }
}
