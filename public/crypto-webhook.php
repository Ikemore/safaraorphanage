<?php

declare(strict_types=1);

header('Content-Type: application/json');
require __DIR__ . '/../app/helpers/functions.php';
require __DIR__ . '/../app/config/app.php';

$payload = file_get_contents('php://input');
$db = db();
$stmt = $db->prepare('INSERT INTO payment_webhook_events (gateway, event_type, payload, processed, created_at) VALUES (:gateway, :event_type, :payload, 0, NOW())');
$stmt->execute([
    ':gateway' => 'crypto',
    ':event_type' => 'crypto.payment',
    ':payload' => $payload,
]);

echo json_encode(['success' => true, 'message' => 'Crypto webhook received.']);
