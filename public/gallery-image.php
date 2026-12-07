<?php

declare(strict_types=1);

require __DIR__ . '/../app/helpers/functions.php';
require __DIR__ . '/../app/config/app.php';
require __DIR__ . '/../app/models/GalleryImage.php';

$imageId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($imageId === false || $imageId === null || $imageId < 1) {
    http_response_code(404);
    exit;
}

try {
    $image = GalleryImage::findForDisplay($imageId);
} catch (Throwable $e) {
    error_log(sprintf('Gallery image could not be loaded: %s in %s:%d', $e->getMessage(), $e->getFile(), $e->getLine()));
    http_response_code(503);
    exit('Gallery image is temporarily unavailable.');
}

if ($image === null) {
    http_response_code(404);
    exit;
}

$isPublished = $image['publication_status'] === 'published' && (int) $image['consent_confirmed'] === 1;
$isAdmin = false;
if (!$isPublished) {
    start_app_session();
    $isAdmin = !empty($_SESSION['admin_id']);
}

if (!$isPublished && !$isAdmin) {
    http_response_code(404);
    exit;
}

$fileName = (string) $image['file_name'];
if (!preg_match('/\A[a-f0-9]{32}\.(?:jpg|png|webp)\z/', $fileName)) {
    http_response_code(404);
    exit;
}

$filePath = app_root() . '/storage/gallery/' . $fileName;
if (!is_file($filePath) || !is_readable($filePath)) {
    http_response_code(404);
    exit;
}

$mimeTypes = ['jpg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'];
$extension = pathinfo($fileName, PATHINFO_EXTENSION);
header('Content-Type: ' . $mimeTypes[$extension]);
header('Content-Length: ' . (string) filesize($filePath));
header('X-Content-Type-Options: nosniff');
header('Cache-Control: ' . ($isPublished ? 'public, max-age=3600' : 'private, no-store'));
readfile($filePath);
