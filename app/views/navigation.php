<?php

declare(strict_types=1);

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '/';
$currentPage = basename($requestPath);
if ($currentPage === 'public' || $currentPage === '') {
    $currentPage = 'index.php';
}
$isHome = !empty($isLandingPage);
$siteName = $siteName ?? (string) config('app_name', 'SafaraOrphanage');
$contactEmail = (string) config('contact.email', 'apponly79@gmail.com');
$navItems = $isHome
    ? [
        ['Our Story', '#story'],
        ['What a Home Gives', '#home-gives'],
        ['Photo Gallery', '#gallery'],
        ['Campaigns', '#campaigns'],
        ['Get in Touch', '#contact'],
    ]
    : [
        ['Home', public_url('index.php')],
        ['About us', public_url('about.php')],
        ['Programmes', public_url('programmes.php')],
        ['Our work', public_url('campaigns.php')],
        ['Impact', public_url('impact.php')],
        ['Transparency', public_url('transparency.php')],
        ['Contact', public_url('contact.php')],
    ];
?>
<?php if ($isHome): ?>
<a class="landing-skip-link" href="#main-content">Skip to main content</a>
<?php endif; ?>
<nav class="navbar navbar-expand-xl site-navbar">
    <div class="container">
        <a class="navbar-brand site-brand" href="<?= e(public_url('index.php')) ?>">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 32 32"><path d="M16 27S4 20 4 12.5A6.5 6.5 0 0 1 16 9a6.5 6.5 0 0 1 12 3.5C28 20 16 27 16 27Z"/><path d="M9 17h4l2-4 3 8 2-4h3"/></svg>
            </span>
            <span><?= e($siteName) ?><small>Care. Dignity. Opportunity.</small></span>
        </a>
        <button class="navbar-toggler" type="button" data-nav-toggle aria-controls="mainNav" aria-expanded="false" aria-label="Open navigation menu">
            <span class="nav-toggle-lines" aria-hidden="true"></span>
        </button>
        <div class="navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <?php foreach ($navItems as [$label, $href]): ?>
                    <li class="nav-item">
                        <a class="nav-link<?= !$isHome && $href === public_url($currentPage) ? ' active' : '' ?>"<?= !$isHome && $href === public_url($currentPage) ? ' aria-current="page"' : '' ?> href="<?= e($href) ?>"><?= e($label) ?></a>
                    </li>
                <?php endforeach; ?>
                <li class="nav-item ms-lg-3"><a class="btn btn-donate" href="<?= e(public_url('donate.php')) ?>"><i class="fa-solid fa-heart me-2" aria-hidden="true"></i>Donate</a></li>
            </ul>
        </div>
    </div>
</nav>
