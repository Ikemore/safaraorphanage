<?php

declare(strict_types=1);

header('Content-Type: application/json');
require __DIR__ . '/../../app/helpers/functions.php';
require __DIR__ . '/../../app/config/app.php';
require __DIR__ . '/../../app/services/PaystackService.php';

$payload = [
    'email' => $_POST['donor_email'] ?? 'donor@example.com',
    'amount' => (float) ($_POST['amount'] ?? 0),
    'currency' => strtoupper((string) ($_POST['currency'] ?? 'GHS')),
    'reference' => generate_reference('PAY'),
    'callback_url' => public_url('payment/callback.php'),
];

$service = new PaystackService();
$result = $service->initialize($payload);
if (!$result['status']) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $result['message']]);
    exit;
}

echo json_encode(['success' => true, 'data' => $result['data']]);
