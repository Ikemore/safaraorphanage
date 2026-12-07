<?php

declare(strict_types=1);

require __DIR__ . '/../app/helpers/functions.php';
require __DIR__ . '/../app/config/app.php';
require __DIR__ . '/../app/models/Project.php';

$pageTitle = 'Programmes';
try {
    $projects = Project::findAll();
} catch (Throwable $e) {
    $projects = [];
}

include __DIR__ . '/../app/views/header.php';
?>
<main>
    <section class="page-hero">
        <div class="container">
            <p class="section-eyebrow">What we do</p>
            <h1 class="section-heading">Programmes built around children and communities</h1>
            <p>Our work is focused on safety, wellbeing and practical opportunities for children and families.</p>
        </div>
    </section>
    <section class="container py-5">
        <div class="row g-4">
            <?php
            $programmes = [
                ['fa-shield-heart', 'Child protection', 'Promoting safe environments, respectful care and safeguarding in every programme.'],
                ['fa-book-open', 'Education', 'Helping children access learning, school support and the tools to explore their potential.'],
                ['fa-apple-whole', 'Health and nutrition', 'Supporting healthy growth through nutrition, wellbeing and appropriate healthcare access.'],
                ['fa-people-group', 'Family and community support', 'Working alongside families and local partners to build stronger support networks.'],
            ];
            foreach ($programmes as [$icon, $title, $description]):
            ?>
                <div class="col-md-6">
                    <article class="card h-100 p-4 p-lg-5">
                        <span class="programme-icon"><i class="fa-solid <?= e($icon) ?>"></i></span>
                        <h2 class="h4 mt-4"><?= e($title) ?></h2>
                        <p class="mb-0"><?= e($description) ?></p>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
        <?php if ($projects): ?>
            <div class="mt-5">
                <p class="section-eyebrow">In action</p>
                <h2 class="section-heading mb-4">Project highlights</h2>
                <div class="row g-4">
                    <?php foreach ($projects as $project): ?>
                        <div class="col-md-6 col-lg-4">
                            <article class="card h-100 p-4">
                                <h3 class="h5"><?= e($project['title'] ?? 'Project') ?></h3>
                                <p><?= e($project['summary'] ?? '') ?></p>
                                <?php if (!empty($project['location'])): ?><span class="text-muted small"><i class="fa-solid fa-location-dot me-2"></i><?= e($project['location']) ?></span><?php endif; ?>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </section>
</main>
<?php include __DIR__ . '/../app/views/footer.php'; ?>
