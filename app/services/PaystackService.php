<?php

declare(strict_types=1);

class PaystackService
{
    public function __construct(private array $config = [])
    {
        $this->config = $config ?: [
            'secret_key' => (string) env('PAYSTACK_SECRET_KEY', ''),
            'public_key' => (string) env('PAYSTACK_PUBLIC_KEY', ''),
            'verify_url' => (string) env('PAYSTACK_VERIFY_URL', 'https://api.paystack.co/transaction/verify/'),
        ];
    }

    public function initialize(array $payload): array
    {
        $secretKey = $this->config['secret_key'] ?? '';
        if ($secretKey === '') {
            return ['status' => false, 'message' => 'Paystack is not configured.'];
        }

        $payload['email'] = $payload['email'] ?? 'donor@example.com';
        $payload['amount'] = (int) round((float) $payload['amount'] * 100);
        $payload['currency'] = strtoupper((string) ($payload['currency'] ?? 'GHS'));

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://api.paystack.co/transaction/initialize',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query($payload),
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $secretKey,
                'Content-Type: application/x-www-form-urlencoded',
            ],
            CURLOPT_TIMEOUT => 30,
        ]);

        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        $decoded = json_decode((string) $response, true);
        if (!is_array($decoded) || $httpCode >= 400) {
            return ['status' => false, 'message' => $decoded['message'] ?? 'Unable to initialize Paystack transaction.'];
        }

        return ['status' => true, 'data' => $decoded['data'] ?? [], 'message' => $decoded['message'] ?? 'Initialized'];
    }

    public function verify(string $reference): array
    {
        $secretKey = $this->config['secret_key'] ?? '';
        if ($secretKey === '') {
            return ['status' => false, 'message' => 'Paystack secret key is missing.'];
        }

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => $this->config['verify_url'] . rawurlencode($reference),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $secretKey,
                'Content-Type: application/json',
            ],
            CURLOPT_TIMEOUT => 30,
        ]);

        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        $decoded = json_decode((string) $response, true);
        if ($httpCode >= 400 || !isset($decoded['data'])) {
            return ['status' => false, 'message' => $decoded['message'] ?? 'Unable to verify Paystack transaction.'];
        }

        return ['status' => true, 'data' => $decoded['data']];
    }
}
