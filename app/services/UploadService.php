<?php

declare(strict_types=1);

class UploadService
{
    public function storeGalleryImage(array $file): array
    {
        if (
            !isset($file['error'], $file['tmp_name'], $file['size'])
            || !is_string($file['tmp_name'])
            || (int) $file['error'] !== UPLOAD_ERR_OK
            || !is_uploaded_file($file['tmp_name'])
        ) {
            return ['ok' => false, 'message' => 'Choose an image to upload.'];
        }

        if (!function_exists('getimagesize') || !class_exists('finfo')) {
            return ['ok' => false, 'message' => 'Image validation is unavailable. Enable PHP fileinfo before uploading.'];
        }

        if ((int) $file['size'] < 1 || (int) $file['size'] > 5 * 1024 * 1024) {
            return ['ok' => false, 'message' => 'Images must be 5 MB or smaller.'];
        }

        $imageInfo = @getimagesize($file['tmp_name']);
        $mimeType = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $imageTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];
        if ($imageInfo === false || !isset($imageTypes[$mimeType]) || ($imageInfo['mime'] ?? null) !== $mimeType) {
            return ['ok' => false, 'message' => 'Upload a valid JPEG, PNG, or WebP image.'];
        }

        $width = (int) ($imageInfo[0] ?? 0);
        $height = (int) ($imageInfo[1] ?? 0);
        if ($width < 1 || $height < 1 || $width * $height > 25000000) {
            return ['ok' => false, 'message' => 'Image dimensions are too large to process safely.'];
        }

        $destDir = app_root() . '/storage/gallery';
        if (!is_dir($destDir) && !mkdir($destDir, 0775, true) && !is_dir($destDir)) {
            return ['ok' => false, 'message' => 'The gallery upload folder could not be created.'];
        }

        $fileName = bin2hex(random_bytes(16)) . '.' . $imageTypes[$mimeType];
        $target = $destDir . '/' . $fileName;
        if (!move_uploaded_file($file['tmp_name'], $target)) {
            return ['ok' => false, 'message' => 'Unable to save the uploaded image.'];
        }

        return [
            'ok' => true,
            'path' => $fileName,
            'absolute_path' => $target,
        ];
    }

    public function store(array $file, string $directory): array
    {
        if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            return ['ok' => false, 'message' => 'Upload missing.'];
        }

        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'pdf', 'doc', 'docx'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed, true)) {
            return ['ok' => false, 'message' => 'File type is not allowed.'];
        }

        if ((int) $file['size'] > 5 * 1024 * 1024) {
            return ['ok' => false, 'message' => 'File exceeds 5MB.'];
        }

        $destDir = app_root() . '/public/uploads/' . trim($directory, '/');
        if (!is_dir($destDir)) {
            mkdir($destDir, 0775, true);
        }

        $safeName = safe_upload_path($file['name']);
        $target = $destDir . '/' . uniqid('upload_', true) . '_' . $safeName;
        if (!move_uploaded_file($file['tmp_name'], $target)) {
            return ['ok' => false, 'message' => 'Unable to save the uploaded file.'];
        }

        return ['ok' => true, 'path' => str_replace(app_root() . '/public', '/uploads', $target)];
    }
}
