<?php

declare(strict_types=1);

header('Content-Type: application/json');
require __DIR__ . '/../app/helpers/functions.php';
require __DIR__ . '/../app/config/app.php';
require __DIR__ . '/../app/services/CryptoPaymentService.php';

$hash = $_GET['hash'] ?? '';
$service = new CryptoPaymentService();
$result = $service->verifyTransaction($hash);

echo json_encode($result);
