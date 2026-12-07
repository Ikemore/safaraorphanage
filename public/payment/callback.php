<?php

declare(strict_types=1);

require __DIR__ . '/../../app/helpers/functions.php';
require __DIR__ . '/../../app/config/app.php';
include __DIR__ . '/../../app/views/header.php';
?>
<main class="container py-5">
    <div class="card p-5">
        <h1>Payment status</h1>
        <p>Thank you for your support. Please wait while the payment is verified.</p>
        <p><strong>Reference:</strong> <?= e($_GET['reference'] ?? 'N/A') ?></p>
        <a href="<?= e(public_url('index.php')) ?>" class="btn btn-primary">Return home</a>
    </div>
</main>
<?php include __DIR__ . '/../../app/views/footer.php'; ?>
