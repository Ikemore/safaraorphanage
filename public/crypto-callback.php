<?php

declare(strict_types=1);

require __DIR__ . '/../app/helpers/functions.php';
require __DIR__ . '/../app/config/app.php';
include __DIR__ . '/../app/views/header.php';
?>
<main class="container py-5">
    <div class="card p-5">
        <h1>Crypto donation received</h1>
        <p>Your crypto payment has been logged and will be verified once the provider confirms the transaction.</p>
        <p><strong>Transaction hash:</strong> <?= e($_GET['hash'] ?? 'Awaiting confirmation') ?></p>
        <a href="<?= e(public_url('index.php')) ?>" class="btn btn-primary">Back to home</a>
    </div>
</main>
<?php include __DIR__ . '/../app/views/footer.php'; ?>
