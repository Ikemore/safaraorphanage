<?php

declare(strict_types=1);

require __DIR__ . '/../app/helpers/functions.php';
require __DIR__ . '/../app/config/app.php';
$pageTitle = 'Privacy';
include __DIR__ . '/../app/views/header.php';
?>
<main class="container content-page py-5">
    <p class="section-eyebrow">Your information</p>
    <h1 class="section-heading">Privacy notice</h1>
    <div class="card content-card p-4 p-lg-5">
        <p>We use information submitted through donation and contact forms to respond to requests, process donations and maintain appropriate records. We do not sell personal information.</p>
        <h2 class="h4">Information and choices</h2>
        <p>Only provide information needed for your request. You may contact us to ask about, correct or request deletion of your information, subject to legal and financial recordkeeping requirements.</p>
        <h2 class="h4">Children's privacy</h2>
        <p>We do not publish children's sensitive personal information or identifiable profiles through this website.</p>
        <p class="mb-0">This notice should be reviewed and completed for the organisation's applicable privacy laws before launch.</p>
    </div>
</main>
<?php include __DIR__ . '/../app/views/footer.php'; ?>
