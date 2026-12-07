<?php

declare(strict_types=1);

require __DIR__ . '/../app/helpers/functions.php';
require __DIR__ . '/../app/config/app.php';
$pageTitle = 'Safeguarding';
include __DIR__ . '/../app/views/header.php';
?>
<main class="container content-page py-5">
    <p class="section-eyebrow">Keeping children safe</p>
    <h1 class="section-heading">Safeguarding commitment</h1>
    <div class="card content-card p-4 p-lg-5">
        <p>Children's safety, dignity and best interests must guide every interaction and programme. This website does not share identifiable child profiles or sensitive personal information.</p>
        <h2 class="h4">Volunteers and partners</h2>
        <p>Submitting an application or receiving approval does not grant access to children. Any involvement is subject to appropriate screening, safeguarding orientation, supervision and organisational approval.</p>
        <h2 class="h4">Raise a concern</h2>
        <p class="mb-0">To ask about safeguarding or report a concern, use the <a href="<?= e(public_url('contact.php')) ?>">contact page</a>. A full organisation-specific safeguarding policy should be published after formal approval.</p>
    </div>
</main>
<?php include __DIR__ . '/../app/views/footer.php'; ?>
