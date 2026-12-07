<?php

declare(strict_types=1);

$siteName = $siteName ?? (string) config('app_name', 'SafaraOrphanage');
$pageTitle = isset($pageTitle) ? $pageTitle . ' | ' . $siteName : $siteName;
$pageDescription = isset($pageDescription)
    ? (string) $pageDescription
    : 'SafaraOrphanage supports vulnerable children and families through safe care, education, safeguarding and community-led programmes.';
$canonicalUrl = rtrim((string) config('app_url', 'https://safaraorphanage.com'), '/') . '/';
$canonicalPath = trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/', '/');
if ($canonicalPath !== '') {
    $canonicalUrl = rtrim((string) config('app_url', 'https://safaraorphanage.com'), '/') . '/' . ltrim($canonicalPath, '/');
}
$organizationSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'NGO',
    'name' => $siteName,
    'url' => rtrim((string) config('app_url', 'https://safaraorphanage.com'), '/') . '/',
    'description' => $pageDescription,
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="robots" content="index,follow,max-image-preview:large">
    <link rel="canonical" href="<?= e($canonicalUrl) ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= e($siteName) ?>">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDescription) ?>">
    <meta property="og:url" content="<?= e($canonicalUrl) ?>">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="<?= e($pageTitle) ?>">
    <meta name="twitter:description" content="<?= e($pageDescription) ?>">
    <script type="application/ld+json"><?= json_encode($organizationSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></noscript>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"></noscript>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"></noscript>
    <link rel="stylesheet" href="<?= e(public_url('assets/css/styles.css')) ?>">
</head>
<body class="<?= e($pageClass ?? '') ?>">
<?php include __DIR__ . '/navigation.php'; ?>
