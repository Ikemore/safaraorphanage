<?php

declare(strict_types=1);

require __DIR__ . '/../app/helpers/functions.php';
require __DIR__ . '/../app/config/app.php';
require __DIR__ . '/../app/controllers/AdminController.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
if (empty($_SESSION['admin_id'])) {
    header('Location: login.php', true, 302);
    exit;
}

$stats = (new AdminController())->dashboardStats();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(config('app_name', 'SafaraOrphanage')) ?> | Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(public_url('assets/css/styles.css')) ?>">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?= e(admin_url('dashboard.php')) ?>"><?= e(config('app_name', 'SafaraOrphanage')) ?> Admin</a>
        <div class="ms-auto">
            <a class="btn btn-outline-light btn-sm me-2" href="<?= e(public_url('index.php')) ?>">View main site</a>
            <span class="text-light me-3"><?= e($_SESSION['admin_name'] ?? 'Administrator') ?></span>
            <a class="btn btn-outline-light btn-sm" href="<?= e(admin_url('logout.php')) ?>">Logout</a>
        </div>
    </div>
</nav>
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Admin dashboard</h1>
            <p class="text-muted mb-0">Manage photos shown in the public gallery.</p>
        </div>
        <a class="btn btn-primary" href="<?= e(admin_url('gallery.php')) ?>"><i class="fa-regular fa-images me-2" aria-hidden="true"></i>Manage photo gallery</a>
    </div>
    <div class="row g-4 mb-4">
        <?php
        $metricItems = [
            ['label' => 'Total donations', 'value' => $stats['total_donations']],
            ['label' => 'Donations today', 'value' => $stats['donations_today']],
            ['label' => 'This month', 'value' => $stats['donations_this_month']],
            ['label' => 'Successful transactions', 'value' => $stats['successful_transactions']],
            ['label' => 'Pending transactions', 'value' => $stats['pending_transactions']],
            ['label' => 'Failed transactions', 'value' => $stats['failed_transactions']],
            ['label' => 'Active campaigns', 'value' => $stats['active_campaigns']],
            ['label' => 'Registered donors', 'value' => $stats['registered_donors']],
            ['label' => 'Volunteer apps', 'value' => $stats['volunteer_applications']],
        ];
        foreach ($metricItems as $item):
        ?>
            <div class="col-md-4 col-xl-3">
                <div class="card p-3 h-100">
                    <div class="small text-muted"><?= e($item['label']) ?></div>
                    <div class="display-6 fw-bold"><?= e((string) $item['value']) ?></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card p-4">
                <h4>System overview</h4>
                <p>Secure admin access, donation management and programme oversight are ready for configuration.</p>
                <ul class="mb-0">
                    <li>Donation management</li>
                    <li>Financial reporting</li>
                    <li>Campaign lifecycle</li>
                    <li>Volunteer processing</li>
                    <li>Content and file management</li>
                </ul>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-4">
                <h4>Next actions</h4>
                <ol class="mb-0">
                    <li>Import the MySQL schema into MySQL.</li>
                    <li>Create an administrator with the setup script.</li>
                    <li>Configure payment and SMTP credentials in .env.</li>
                    <li>Publish campaigns and content through the CMS.</li>
                </ol>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
