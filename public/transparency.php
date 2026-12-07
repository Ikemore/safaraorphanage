<?php

declare(strict_types=1);

require __DIR__ . '/../app/helpers/functions.php';
require __DIR__ . '/../app/config/app.php';
$pageTitle = 'Transparency';
include __DIR__ . '/../app/views/header.php';
?>
<main>
    <section class="page-hero">
        <div class="container">
            <p class="section-eyebrow">Accountability</p>
            <h1 class="section-heading">Trust is built through transparency</h1>
            <p>We are committed to responsible stewardship and clear, evidence-based reporting about how donations support our work.</p>
        </div>
    </section>
    <section class="container py-5">
        <div class="row g-4">
            <div class="col-lg-7">
                <article class="card p-4 p-lg-5">
                    <h2 class="h3">How we approach accountability</h2>
                    <ul class="accountability-list">
                        <li><i class="fa-solid fa-check"></i><span>Record donations and payment status separately, and do not count pending payments as received income.</span></li>
                        <li><i class="fa-solid fa-check"></i><span>Share financial and programme reports only after they have been reviewed and approved.</span></li>
                        <li><i class="fa-solid fa-check"></i><span>Protect donor information and the identities and sensitive details of children.</span></li>
                        <li><i class="fa-solid fa-check"></i><span>Publish registration and accreditation details only when verified.</span></li>
                    </ul>
                </article>
            </div>
            <div class="col-lg-5">
                <article class="transparency-callout h-100">
                    <span class="programme-icon"><i class="fa-solid fa-file-shield"></i></span>
                    <h2 class="h4 mt-4">Reports and documents</h2>
                    <p>Verified annual reports, financial statements and organisation documents will be listed here once approved for public release.</p>
                    <a href="<?= e(public_url('contact.php')) ?>" class="btn btn-light">Request information</a>
                </article>
            </div>
        </div>
    </section>
</main>
<?php include __DIR__ . '/../app/views/footer.php'; ?>
