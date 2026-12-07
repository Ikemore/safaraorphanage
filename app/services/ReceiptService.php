<?php

declare(strict_types=1);

class ReceiptService
{
    public function generate(array $donation): string
    {
        $reference = $donation['donation_reference'] ?? generate_reference('RCPT');
        $template = <<<'HTML'
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Donation Receipt</title>
</head>
<body>
    <h1>SafaraOrphanage</h1>
    <p>Receipt Number: %s</p>
    <p>Donor: %s</p>
    <p>Amount: %s %s</p>
    <p>Purpose: %s</p>
    <p>Payment Status: %s</p>
    <p>Reference: %s</p>
</body>
</html>
HTML;

        $html = sprintf(
            $template,
            $reference,
            e($donation['donor_name'] ?? 'Anonymous Donor'),
            $donation['amount'] ?? 0,
            $donation['currency'] ?? 'GHS',
            $donation['donation_purpose'] ?? 'General support',
            $donation['payment_status'] ?? 'pending',
            $donation['donation_reference'] ?? $reference
        );

        $path = app_root() . '/storage/receipts/' . $reference . '.html';
        file_put_contents($path, $html);

        return $path;
    }
}
