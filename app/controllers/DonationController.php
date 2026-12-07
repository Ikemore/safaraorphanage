<?php

declare(strict_types=1);

class DonationController
{
    public function handle(array $data): array
    {
        $required = ['donor_name', 'donor_email', 'country', 'amount', 'currency', 'donation_frequency', 'payment_method', 'donation_purpose', 'consent_to_privacy'];
        $errors = validate_required($required, $data);
        $email = (string) ($data['donor_email'] ?? '');
        $currency = strtoupper((string) ($data['currency'] ?? ''));
        $frequency = (string) ($data['donation_frequency'] ?? '');
        $paymentMethod = (string) ($data['payment_method'] ?? '');
        $campaignId = null;

        if ($email !== '' && !validate_email($email)) {
            $errors['donor_email'] = 'Please provide a valid email address.';
        }

        if (!validate_amount($data['amount'] ?? 0)) {
            $errors['amount'] = 'Please enter a valid donation amount.';
        }

        if ($currency !== '' && !in_array($currency, ['GHS', 'USD', 'EUR'], true)) {
            $errors['currency'] = 'Please choose a supported currency.';
        }

        if ($frequency !== '' && !in_array($frequency, ['one_time', 'monthly'], true)) {
            $errors['donation_frequency'] = 'Please choose a supported donation frequency.';
        }

        if ($paymentMethod !== '' && !in_array($paymentMethod, ['paystack', 'mobile_money', 'crypto'], true)) {
            $errors['payment_method'] = 'Please choose a supported payment method.';
        }

        if (($data['consent_to_privacy'] ?? null) !== '1' && ($data['consent_to_privacy'] ?? null) !== 1) {
            $errors['consent_to_privacy'] = 'Please confirm the privacy notice.';
        }

        $submittedCampaignId = trim((string) ($data['campaign_id'] ?? ''));
        if ($submittedCampaignId !== '' && $submittedCampaignId !== '0') {
            $campaignId = filter_var($submittedCampaignId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if ($campaignId === false) {
                $errors['campaign_id'] = 'Please choose a valid campaign.';
                $campaignId = null;
            }
        }

        if (!isset($data['csrf_token']) || !is_valid_csrf((string) $data['csrf_token'])) {
            $errors['csrf_token'] = 'Security validation failed. Please try again.';
        }

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        if ($campaignId !== null && !Campaign::isActive($campaignId)) {
            return ['success' => false, 'errors' => ['campaign_id' => 'That campaign is no longer available. Please choose another option.']];
        }

        $donationReference = generate_reference('DON');
        $db = db();
        $db->beginTransaction();
        try {
            $donationId = Donation::create([
                'donor_name' => sanitize_text((string) $data['donor_name']),
                'donor_email' => sanitize_email($email),
                'donor_phone' => sanitize_text((string) ($data['donor_phone'] ?? '')),
                'country' => sanitize_text((string) $data['country']),
                'amount' => (string) $data['amount'],
                'currency' => $currency,
                'donation_frequency' => $frequency,
                'campaign_id' => $campaignId,
                'donation_purpose' => sanitize_text((string) $data['donation_purpose']),
                'payment_method' => $paymentMethod,
                'payment_status' => 'pending',
                'is_anonymous' => isset($data['is_anonymous']) ? 1 : 0,
                'is_recurring' => $frequency === 'monthly' ? 1 : 0,
                'donor_message' => sanitize_text((string) ($data['donor_message'] ?? '')),
                'consent_to_privacy' => 1,
                'donation_reference' => $donationReference,
            ]);

            $stmt = $db->prepare('INSERT INTO transactions (donation_id, gateway, gateway_reference, provider_transaction_id, amount, currency, transaction_status, gateway_response, created_at, updated_at) VALUES (:donation_id, :gateway, :gateway_reference, NULL, :amount, :currency, :transaction_status, :gateway_response, NOW(), NOW())');
            $stmt->execute([
                ':donation_id' => $donationId,
                ':gateway' => $paymentMethod,
                ':gateway_reference' => $donationReference,
                ':amount' => (string) $data['amount'],
                ':currency' => $currency,
                ':transaction_status' => 'pending',
                ':gateway_response' => json_encode(['status' => 'created'], JSON_THROW_ON_ERROR),
            ]);

            $db->commit();
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }

        return ['success' => true, 'reference' => $donationReference, 'donation_id' => $donationId];
    }
}
