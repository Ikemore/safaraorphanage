<?php

declare(strict_types=1);

require_once __DIR__ . '/Model.php';

class Donation extends Model
{
    public static function create(array $data): int
    {
        $db = self::db();
        $stmt = $db->prepare(
            'INSERT INTO donations (donor_name, donor_email, donor_phone, country, amount, currency, donation_frequency, campaign_id, donation_purpose, payment_method, payment_status, is_anonymous, is_recurring, donor_message, consent_to_privacy, donation_reference, created_at, updated_at) VALUES (:donor_name, :donor_email, :donor_phone, :country, :amount, :currency, :donation_frequency, :campaign_id, :donation_purpose, :payment_method, :payment_status, :is_anonymous, :is_recurring, :donor_message, :consent_to_privacy, :donation_reference, NOW(), NOW())'
        );

        $stmt->execute([
            ':donor_name' => trim((string) ($data['donor_name'] ?? '')),
            ':donor_email' => strtolower(trim((string) ($data['donor_email'] ?? ''))),
            ':donor_phone' => trim((string) ($data['donor_phone'] ?? '')),
            ':country' => trim((string) ($data['country'] ?? '')),
            ':amount' => (string) ($data['amount'] ?? '0'),
            ':currency' => strtoupper((string) ($data['currency'] ?? 'GHS')),
            ':donation_frequency' => (string) ($data['donation_frequency'] ?? 'one_time'),
            ':campaign_id' => isset($data['campaign_id']) ? (int) $data['campaign_id'] : null,
            ':donation_purpose' => (string) ($data['donation_purpose'] ?? 'General support'),
            ':payment_method' => (string) ($data['payment_method'] ?? 'paystack'),
            ':payment_status' => (string) ($data['payment_status'] ?? 'pending'),
            ':is_anonymous' => isset($data['is_anonymous']) ? (int) $data['is_anonymous'] : 0,
            ':is_recurring' => isset($data['is_recurring']) ? (int) $data['is_recurring'] : 0,
            ':donor_message' => trim((string) ($data['donor_message'] ?? '')),
            ':consent_to_privacy' => isset($data['consent_to_privacy']) ? (int) $data['consent_to_privacy'] : 0,
            ':donation_reference' => $data['donation_reference'] ?? generate_reference('DON'),
        ]);

        return (int) $db->lastInsertId();
    }

    public static function findAll(int $limit = 20): array
    {
        $stmt = self::db()->query('SELECT * FROM donations ORDER BY created_at DESC LIMIT ' . (int) $limit);
        return $stmt->fetchAll();
    }

    public static function countByStatus(string $status): int
    {
        $stmt = self::db()->prepare('SELECT COUNT(*) FROM donations WHERE payment_status = :status');
        $stmt->execute([':status' => $status]);
        return (int) $stmt->fetchColumn();
    }

    public static function totals(): array
    {
        $stmt = self::db()->query('SELECT SUM(amount) as total_amount, COUNT(*) as donations_count FROM donations WHERE payment_status = "successful"');
        return $stmt->fetch() ?: ['total_amount' => 0, 'donations_count' => 0];
    }
}
