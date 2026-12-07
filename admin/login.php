<?php

declare(strict_types=1);

require __DIR__ . '/../app/helpers/functions.php';
require __DIR__ . '/../app/config/app.php';
require __DIR__ . '/../app/controllers/AuthController.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!empty($_SESSION['admin_id'])) {
    header('Location: dashboard.php', true, 302);
    exit;
}

$errors = [];
$flashMessage = flash('error');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $controller = new AuthController();
        $result = $controller->login($_POST);
        if ($result['success']) {
            header('Location: dashboard.php', true, 302);
            exit;
        }
        $errors = $result['errors'] ?? [];
    } catch (Throwable $e) {
        $errors['general'] = 'Unable to process login at the moment.';
        error_log($e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(config('app_name', 'SafaraOrphanage')) ?> | Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(public_url('assets/css/styles.css')) ?>">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-4">
            <div class="card p-4 shadow-sm">
                <a class="admin-brand" href="<?= e(public_url('index.php')) ?>"><?= e(config('app_name', 'SafaraOrphanage')) ?></a>
                <h2 class="mb-2 text-center">Welcome back</h2>
                <p class="text-center text-muted mb-4">Sign in to the administration portal.</p>
                <?php if ($flashMessage): ?>
                    <div class="alert alert-danger"><?= e((string) $flashMessage) ?></div>
                <?php endif; ?>
                <?php if (!empty($errors['general'])): ?>
                    <div class="alert alert-danger"><?= e($errors['general']) ?></div>
                <?php endif; ?>
                <form method="post" data-validate>
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <?php if (!empty($errors['email'])): ?><div class="text-danger small"><?= e($errors['email']) ?></div><?php endif; ?>
                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>
                <p class="small text-muted text-center mt-3 mb-0">Authorised administrators only. Use your account password; do not share access codes.</p>
                <p class="text-center mt-3 mb-0"><a href="<?= e(public_url('index.php')) ?>">Back to the main site</a></p>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(public_url('assets/js/site.js')) ?>"></script>
</body>
</html>
