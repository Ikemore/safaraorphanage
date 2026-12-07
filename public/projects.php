<?php

declare(strict_types=1);

require __DIR__ . '/../app/helpers/functions.php';
require __DIR__ . '/../app/config/app.php';
require __DIR__ . '/../app/models/Project.php';

try {
    $projects = Project::findAll();
} catch (Throwable $e) {
    $projects = [];
}

include __DIR__ . '/../app/views/header.php';
?>
<main class="container py-5">
    <div class="mb-5 text-center">
        <p class="text-uppercase text-success fw-semibold">Our work</p>
        <h1>Projects and programmes</h1>
    </div>
    <div class="row g-4">
        <?php if ($projects): foreach ($projects as $project): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 p-4">
                    <h3><?= e($project['title'] ?? 'Project title') ?></h3>
                    <p class="text-muted small"><?= e($project['location'] ?? 'Community') ?></p>
                    <p><?= e($project['summary'] ?? 'Sustainable project supporting community needs.') ?></p>
                    <a href="<?= e(public_url('campaigns.php')) ?>" class="btn btn-outline-primary">See related campaign</a>
                </div>
            </div>
        <?php endforeach; else: ?>
            <div class="col-12">
                <div class="alert alert-info">Project details will be published after content approval.</div>
            </div>
        <?php endif; ?>
    </div>
</main>
<?php include __DIR__ . '/../app/views/footer.php'; ?>
