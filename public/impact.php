<?php

declare(strict_types=1);

require __DIR__ . '/../app/helpers/functions.php';
require __DIR__ . '/../app/config/app.php';
$pageTitle = 'Our impact';
include __DIR__ . '/../app/views/header.php';
?>
<main>
    <section class="page-hero">
        <div class="container">
            <p class="section-eyebrow">Our impact</p>
            <h1 class="section-heading">Progress that puts children first</h1>
            <p>We believe impact should be measured carefully, shared honestly and shaped with the communities we work alongside.</p>
        </div>
    </section>
    <section class="container py-5">
        <div class="row g-4">
            <div class="col-md-4"><article class="card h-100 p-4"><span class="programme-icon"><i class="fa-solid fa-heart"></i></span><h2 class="h4 mt-4">Care with dignity</h2><p class="mb-0">Support is designed around the safety, needs and rights of each child and family.</p></article></div>
            <div class="col-md-4"><article class="card h-100 p-4"><span class="programme-icon"><i class="fa-solid fa-seedling"></i></span><h2 class="h4 mt-4">Sustainable support</h2><p class="mb-0">We work with local partners to strengthen long-term wellbeing and opportunity.</p></article></div>
            <div class="col-md-4"><article class="card h-100 p-4"><span class="programme-icon"><i class="fa-solid fa-chart-line"></i></span><h2 class="h4 mt-4">Honest reporting</h2><p class="mb-0">Verified outcomes and reports will be published here as they are approved.</p></article></div>
        </div>
        <div class="notice-panel mt-5"><i class="fa-solid fa-circle-info me-2"></i>We do not publish unverified impact numbers or identifiable information about children.</div>
        <div class="mt-5"><a href="<?= e(public_url('transparency.php')) ?>" class="btn btn-outline-primary">View accountability information <i class="fa-solid fa-arrow-right ms-2"></i></a></div>
    </section>
</main>
<?php include __DIR__ . '/../app/views/footer.php'; ?>
