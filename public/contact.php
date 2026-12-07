<?php

declare(strict_types=1);

require __DIR__ . '/../app/helpers/functions.php';
require __DIR__ . '/../app/config/app.php';
$contactEmail = (string) config('contact.email', 'apponly79@gmail.com');
$whatsappUrl = whatsapp_url('Hello SafaraOrphanage, I would like to get in touch.');

include __DIR__ . '/../app/views/header.php';
?>
<main class="container py-5 content-page">
    <p class="section-eyebrow">Get in touch</p>
    <h1 class="section-heading">We’d be glad to hear from you.</h1>
    <p class="lead">For donor questions, partnerships, volunteering or support, message or email our team. Online donations are not available yet.</p>
    <div class="card p-4 mt-4">
        <h2 class="h4">Contact SafaraOrphanage</h2>
        <p class="mb-3">Reach us at <a href="<?= e('mailto:' . $contactEmail) ?>"><?= e($contactEmail) ?></a>.</p>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-primary" href="<?= e($whatsappUrl) ?>" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-whatsapp me-2" aria-hidden="true"></i>Message us on WhatsApp</a>
            <a class="btn btn-outline-primary" href="<?= e('mailto:' . $contactEmail) ?>">Email our team</a>
        </div>
    </div>
</main>
<?php include __DIR__ . '/../app/views/footer.php'; ?>
