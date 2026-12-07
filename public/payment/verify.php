<?php

declare(strict_types=1);

header('Content-Type: application/json');
require __DIR__ . '/../../app/helpers/functions.php';
require __DIR__ . '/../../app/config/app.php';
require __DIR__ . '/../../app/services/PaystackService.php';

$reference = $_GET['reference'] ?? '';
if ($reference === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Reference missing.']);
    exit;
}

$service = new PaystackService();
$result = $service->verify($reference);
if (!$result['status']) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $result['message']]);
    exit;
}

echo json_encode(['success' => true, 'data' => $result['data']]);
