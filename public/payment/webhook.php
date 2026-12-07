<?php

declare(strict_types=1);

header('Content-Type: application/json');
require __DIR__ . '/../../app/helpers/functions.php';
require __DIR__ . '/../../app/config/app.php';

$payload = file_get_contents('php://input');
$signature = $_SERVER['HTTP_X_PAYSTACK_SIGNATURE'] ?? '';
$expected = hash_hmac('sha512', $payload, (string) env('PAYSTACK_WEBHOOK_SECRET', ''));

if ($signature !== $expected) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Invalid signature.']);
    exit;
}

$db = db();
$stmt = $db->prepare('INSERT INTO payment_webhook_events (gateway, event_type, payload, signature, processed, created_at) VALUES (:gateway, :event_type, :payload, :signature, 0, NOW())');
$stmt->execute([
    ':gateway' => 'paystack',
    ':event_type' => 'payment.event',
    ':payload' => $payload,
    ':signature' => $signature,
]);

echo json_encode(['success' => true, 'message' => 'Webhook recorded.']);
