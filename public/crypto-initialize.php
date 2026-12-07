<?php

declare(strict_types=1);

require __DIR__ . '/../app/helpers/functions.php';
require __DIR__ . '/../app/config/app.php';
require __DIR__ . '/../app/services/CryptoPaymentService.php';

$service = new CryptoPaymentService();
$result = $service->createInvoice([
    'amount' => $_POST['amount'] ?? 0,
    'currency' => $_POST['currency'] ?? 'BTC',
]);

header('Content-Type: application/json');
if (!$result['status']) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $result['message'] ?? 'Crypto payment failed.']);
    exit;
}

echo json_encode(['success' => true, 'data' => $result['data']]);
