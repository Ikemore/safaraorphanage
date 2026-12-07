<?php

declare(strict_types=1);

require __DIR__ . '/../app/helpers/functions.php';
require __DIR__ . '/../app/helpers/security.php';
require __DIR__ . '/../app/config/app.php';
require __DIR__ . '/../app/services/UploadService.php';
require __DIR__ . '/../app/models/GalleryImage.php';

start_app_session();
if (empty($_SESSION['admin_id'])) {
    header('Location: login.php', true, 302);
    exit;
}

$errors = [];
$successMessage = flash('success');
$databaseError = null;

if (is_post()) {
    if (!is_valid_csrf((string) ($_POST['csrf_token'] ?? ''))) {
        http_response_code(400);
        $errors[] = 'Your session expired. Refresh the page and try again.';
    } elseif (($_POST['action'] ?? '') === 'upload') {
        $captionInput = $_POST['caption'] ?? '';
        $altTextInput = $_POST['alt_text'] ?? '';
        $caption = is_string($captionInput) ? trim($captionInput) : '';
        $altText = is_string($altTextInput) ? trim($altTextInput) : '';
        $consentConfirmed = ($_POST['consent_confirmed'] ?? '') === '1';

        if (!is_string($captionInput) || !is_string($altTextInput)) {
            $errors[] = 'Caption and image description must be plain text.';
        }
        if (mb_strlen($caption) > 500) {
            $errors[] = 'Keep the caption under 500 characters.';
        }
        if ($altText === '' || mb_strlen($altText) > 255) {
            $errors[] = 'Add descriptive alt text (up to 255 characters). Do not include children’s names.';
        }
        if (!$consentConfirmed) {
            $errors[] = 'Confirm that the image is approved for public sharing and that consent has been obtained for identifiable children.';
        }

        if ($errors === []) {
            $storedImage = (new UploadService())->storeGalleryImage($_FILES['image'] ?? []);
            if (!$storedImage['ok']) {
                $errors[] = (string) $storedImage['message'];
            } else {
                try {
                    GalleryImage::add((string) $storedImage['path'], $caption, $altText, true);
                    flash('success', 'Image uploaded as a draft. Publish it below when it is ready for the public gallery.');
                    header('Location: ' . admin_url('gallery.php'), true, 303);
                    exit;
                } catch (Throwable $e) {
                    if (is_file((string) $storedImage['absolute_path']) && !unlink((string) $storedImage['absolute_path'])) {
                        error_log('Unable to remove a gallery image after its database insert failed: ' . $storedImage['absolute_path']);
                    }
                    error_log(sprintf('Gallery upload could not be recorded: %s in %s:%d', $e->getMessage(), $e->getFile(), $e->getLine()));
                    $errors[] = 'The image was uploaded, but could not be added to the gallery. Check the database setup and try again.';
                }
            }
        }
    } elseif (($_POST['action'] ?? '') === 'set_status') {
        $imageId = filter_var($_POST['image_id'] ?? null, FILTER_VALIDATE_INT);
        $status = (string) ($_POST['publication_status'] ?? '');
        if ($imageId === false || $imageId === null || $imageId < 1) {
            $errors[] = 'Select a valid gallery image.';
        } else {
            try {
                if (!GalleryImage::setPublicationStatus($imageId, $status)) {
                    $errors[] = 'This image cannot be published until sharing consent is confirmed, or the image is unchanged.';
                } else {
                    flash('success', 'Gallery image status updated.');
                    header('Location: ' . admin_url('gallery.php'), true, 303);
                    exit;
                }
            } catch (InvalidArgumentException $e) {
                $errors[] = $e->getMessage();
            } catch (Throwable $e) {
                error_log(sprintf('Gallery status could not be updated: %s in %s:%d', $e->getMessage(), $e->getFile(), $e->getLine()));
                $errors[] = 'The gallery status could not be updated. Check the database setup and try again.';
            }
        }
    } else {
        $errors[] = 'Choose a valid gallery action.';
    }
}

$images = [];
try {
    $images = GalleryImage::findAllForAdmin();
} catch (Throwable $e) {
    error_log(sprintf('Admin gallery could not be loaded: %s in %s:%d', $e->getMessage(), $e->getFile(), $e->getLine()));
    $databaseError = 'The gallery database is not ready. Apply the gallery database migration, then reload this page.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(config('app_name', 'SafaraOrphanage')) ?> | Photo gallery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(public_url('assets/css/styles.css')) ?>">
    <style>
        .gallery-admin-preview { width: 100%; aspect-ratio: 4 / 3; object-fit: cover; border-radius: 14px; background: #e5f3ec; }
        .gallery-admin-card { border: 1px solid #dce5dc; border-radius: 18px; }
        .gallery-admin-card .form-select { min-width: 130px; }
    </style>
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="<?= e(admin_url('dashboard.php')) ?>"><?= e(config('app_name', 'SafaraOrphanage')) ?> Admin</a>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-outline-light btn-sm" href="<?= e(public_url('index.php#gallery')) ?>">View public gallery</a>
            <a class="btn btn-outline-light btn-sm" href="<?= e(public_url('index.php')) ?>">Main site</a>
            <a class="btn btn-outline-light btn-sm" href="<?= e(admin_url('dashboard.php')) ?>">Dashboard</a>
        </div>
    </div>
</nav>
<main class="container py-4 py-lg-5">
    <div class="mb-4">
        <p class="section-eyebrow mb-2">Website content</p>
        <h1 class="section-heading mb-2">Photo gallery</h1>
        <p class="text-muted mb-0">Upload approved, respectful photos. Drafts stay private until you publish them.</p>
    </div>

    <?php if ($successMessage): ?><div class="alert alert-success" role="status"><?= e((string) $successMessage) ?></div><?php endif; ?>
    <?php if ($databaseError): ?><div class="alert alert-warning" role="alert"><?= e($databaseError) ?> See the setup instructions in README.</div><?php endif; ?>
    <?php foreach ($errors as $error): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endforeach; ?>

    <section class="card border-0 shadow-sm rounded-4 p-3 p-md-4 mb-5" aria-labelledby="gallery-upload-title">
        <h2 class="h4" id="gallery-upload-title">Add a gallery photo</h2>
        <p class="text-muted">Use clear, dignity-preserving photos. Never include a child’s name or private details. Images are limited to 5 MB (JPEG, PNG, or WebP).</p>
        <form method="post" enctype="multipart/form-data" class="row g-3">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="upload">
            <div class="col-12 col-md-6">
                <label class="form-label" for="gallery-image">Photo</label>
                <input class="form-control" id="gallery-image" type="file" name="image" accept="image/jpeg,image/png,image/webp" required>
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label" for="gallery-caption">Caption <span class="text-muted">(optional)</span></label>
                <input class="form-control" id="gallery-caption" type="text" name="caption" maxlength="500">
            </div>
            <div class="col-12">
                <label class="form-label" for="gallery-alt">Image description for screen readers</label>
                <input class="form-control" id="gallery-alt" type="text" name="alt_text" maxlength="255" required>
            </div>
            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input" id="gallery-consent" type="checkbox" name="consent_confirmed" value="1" required>
                    <label class="form-check-label" for="gallery-consent">I confirm this photo is approved for public sharing and have consent for every identifiable child shown.</label>
                </div>
            </div>
            <div class="col-12">
                <button class="btn btn-primary" type="submit">Upload as draft</button>
            </div>
        </form>
    </section>

    <section aria-labelledby="gallery-manage-title">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
            <div>
                <h2 class="h4 mb-1" id="gallery-manage-title">Uploaded photos</h2>
                <p class="text-muted mb-0">Only published, consent-confirmed photos appear on the landing page.</p>
            </div>
            <span class="small text-muted"><?= count($images) ?> of up to 100 recent uploads</span>
        </div>
        <?php if ($images): ?>
            <div class="row g-3">
                <?php foreach ($images as $image): ?>
                    <div class="col-12 col-md-6 col-xl-4">
                        <article class="card gallery-admin-card shadow-sm h-100">
                            <div class="card-body">
                                <img class="gallery-admin-preview mb-3" src="<?= e(public_url('gallery-image.php?id=' . (int) $image['image_id'])) ?>" alt="<?= e((string) $image['alt_text']) ?>" loading="lazy">
                                <h3 class="h6"><?= e((string) ($image['caption'] ?: 'Untitled photo')) ?></h3>
                                <p class="small text-muted mb-2"><?= e((string) $image['alt_text']) ?></p>
                                <p class="small mb-3">Consent: <?= (int) $image['consent_confirmed'] === 1 ? 'confirmed' : 'not confirmed' ?></p>
                                <form method="post" class="d-flex gap-2 align-items-center">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="set_status">
                                    <input type="hidden" name="image_id" value="<?= (int) $image['image_id'] ?>">
                                    <label class="visually-hidden" for="gallery-status-<?= (int) $image['image_id'] ?>">Publication status</label>
                                    <select class="form-select form-select-sm" id="gallery-status-<?= (int) $image['image_id'] ?>" name="publication_status">
                                        <?php foreach (['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived'] as $value => $label): ?>
                                            <option value="<?= e($value) ?>"<?= $image['publication_status'] === $value ? ' selected' : '' ?>><?= e($label) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button class="btn btn-outline-primary btn-sm" type="submit">Save</button>
                                </form>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php elseif (!$databaseError): ?>
            <div class="p-4 p-md-5 text-center bg-white rounded-4 border">
                <p class="section-eyebrow mb-2">A space for your stories</p>
                <h3 class="h5">Your gallery is ready for its first photo</h3>
                <p class="text-muted mb-0">Approved photos will appear in the public gallery after you publish them here.</p>
            </div>
        <?php endif; ?>
    </section>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
