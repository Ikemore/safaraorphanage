<?php

declare(strict_types=1);

require __DIR__ . '/../app/helpers/functions.php';
require __DIR__ . '/../app/config/app.php';
require __DIR__ . '/../app/models/Campaign.php';

$campaigns = [];
$campaignsUnavailable = false;
try {
    $campaigns = Campaign::findActive(50);
} catch (Throwable $e) {
    error_log(sprintf('Campaign page data is unavailable: %s in %s:%d', $e->getMessage(), $e->getFile(), $e->getLine()));
    $campaignsUnavailable = true;
}

include __DIR__ . '/../app/views/header.php';
?>
<main class="container py-5">
    <div class="mb-5 text-center">
        <p class="text-uppercase text-success fw-semibold">Take action</p>
        <h1>Fundraising campaigns</h1>
    </div>
    <div class="row g-4">
        <?php if ($campaigns): foreach ($campaigns as $campaign): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 p-4">
                    <span class="badge bg-success-subtle text-success mb-3"><?= e($campaign['category'] ?? 'Community') ?></span>
                    <h3><?= e((string) $campaign['title']) ?></h3>
                    <p><?= e((string) ($campaign['short_description'] ?? '')) ?></p>
                    <?php if ((float) $campaign['goal_amount'] > 0): ?>
                        <div class="progress mb-3" style="height: 10px;">
                            <div class="progress-bar bg-success" role="progressbar" aria-label="<?= e((string) $campaign['title']) ?> funding progress" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?= (int) $campaign['progress_percent'] ?>" style="width: <?= (int) $campaign['progress_percent'] ?>%"></div>
                        </div>
                        <div class="d-flex justify-content-between small text-muted mb-3">
                            <span>Raised <?= e((string) $campaign['currency']) ?> <?= number_format((float) $campaign['amount_raised'], 2) ?></span>
                            <span>Goal <?= e((string) $campaign['currency']) ?> <?= number_format((float) $campaign['goal_amount'], 2) ?></span>
                        </div>
                    <?php else: ?>
                        <p class="small text-muted">Funding goal to be announced.</p>
                    <?php endif; ?>
                    <a href="<?= e(public_url('donate.php?campaign=' . (int) ($campaign['campaign_id'] ?? 0))) ?>" class="btn btn-primary w-100">Donate</a>
                </div>
            </div>
        <?php endforeach; elseif ($campaignsUnavailable): ?>
            <div class="col-12">
                <div class="alert alert-warning" role="status">Campaign information is temporarily unavailable. Please try again later.</div>
            </div>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info">Campaigns will appear here after the admin team publishes them.</div>
            </div>
        <?php endif; ?>
    </div>
</main>
<?php include __DIR__ . '/../app/views/footer.php'; ?>
