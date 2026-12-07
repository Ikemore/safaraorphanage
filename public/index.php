<?php

declare(strict_types=1);

require __DIR__ . '/../app/helpers/functions.php';
require __DIR__ . '/../app/config/app.php';
require __DIR__ . '/../app/models/Campaign.php';
require __DIR__ . '/../app/models/GalleryImage.php';

$isLandingPage = true;
$siteName = (string) config('app_name', 'SafaraOrphanage');
$contactEmail = (string) config('contact.email', 'apponly79@gmail.com');
$whatsappUrl = whatsapp_url('Hello SafaraOrphanage, I would like to learn more about supporting your work.');
$pageTitle = 'Care. Dignity. Opportunity.';
$pageDescription = 'SafaraOrphanage provides vulnerable children with safe care, dignity, education and a community-led path to opportunity.';
$pageClass = 'landing-page';
$campaigns = [];
$campaignsUnavailable = false;
$galleryImages = [];
$galleryUnavailable = false;

try {
    $campaigns = Campaign::findActive(3);
} catch (Throwable $e) {
    error_log(sprintf('Landing page campaigns are unavailable: %s in %s:%d', $e->getMessage(), $e->getFile(), $e->getLine()));
    $campaignsUnavailable = true;
}

try {
    $galleryImages = GalleryImage::findPublished(6);
} catch (Throwable $e) {
    error_log(sprintf('Landing page gallery is unavailable: %s in %s:%d', $e->getMessage(), $e->getFile(), $e->getLine()));
    $galleryUnavailable = true;
}

include __DIR__ . '/../app/views/header.php';
?>
<main id="main-content">
    <section class="home-hero" aria-labelledby="hero-title">
        <div class="container home-hero-inner">
            <div class="home-hero-copy" data-reveal>
                <p class="home-eyebrow"><span aria-hidden="true"></span>Child-centred care</p>
                <h1 id="hero-title">Every child deserves one window that stays lit.</h1>
                <p class="home-hero-lead">Somewhere tonight, a child is listening for footsteps that do not come. We are here so that someone always answers.</p>
                <div class="home-actions">
                    <a class="home-button home-button-primary" href="<?= e(public_url('donate.php')) ?>">Donate Now</a>
                    <a class="home-button home-button-outline" href="#campaigns">Explore Campaigns</a>
                </div>
            </div>

            <div class="home-hero-art" data-reveal>
                <figure class="home-hero-photo">
                    <img src="<?= e(public_url('assets/images/classroom-community.jpg')) ?>" alt="A joyful group of children in the Safara community" width="1200" height="800" fetchpriority="high">
                    <figcaption><span aria-hidden="true"></span>Joy grows when children feel seen.</figcaption>
                </figure>
            </div>
        </div>
    </section>

    <section class="letter-section" id="story" aria-labelledby="letter-title">
        <div class="letter-copy" data-reveal>
            <p class="home-eyebrow home-eyebrow-dark">A letter to you</p>
            <h2 id="letter-title">She learned to be quiet so no one would send her away.</h2>
            <p>Children who arrive at our door often carry very little: a bag, a name they are afraid to say, and a habit of staying small. They have learned that needing things is dangerous. What they need first is not a lesson. It is a bed that is theirs, a plate that is always set, and an adult who says, “I am glad you are here.” Again tomorrow. And the day after that.</p>
            <p class="letter-closing">Love, repeated until it is believed. That is the whole work.</p>
            <p class="letter-signature"><span>SAFARAORPHANAGE TEAM</span><br>SafaraOrphanage</p>
        </div>
    </section>

    <section class="home-gives-section" id="home-gives" aria-labelledby="home-gives-title">
        <div class="container">
            <div class="section-intro" data-reveal>
                <p class="home-eyebrow">Care that stays</p>
                <h2 id="home-gives-title">What a home gives a child that no one can take back</h2>
            </div>
            <div class="gift-grid">
                <article class="gift-card" data-reveal>
                    <span class="gift-icon" aria-hidden="true">
                        <svg viewBox="0 0 48 48"><path d="M8 37V14l16-7 16 7v23M17 37V25h14v12M8 19h32M18 15h.1M24 15h.1M30 15h.1"/></svg>
                    </span>
                    <h3>A name that is called</h3>
                    <p>To be seen, remembered, and welcomed just as you are.</p>
                </article>
                <article class="gift-card" data-reveal>
                    <span class="gift-icon" aria-hidden="true">
                        <svg viewBox="0 0 48 48"><path d="M8 35h32M12 35V20h24v15M17 20v-6h14v6M18 27h.1M24 27h.1M30 27h.1M13 14l-3-4m25 4 3-4"/></svg>
                    </span>
                    <h3>A seat at the table</h3>
                    <p>A place that is yours, with enough to share and time to belong.</p>
                </article>
                <article class="gift-card" data-reveal>
                    <span class="gift-icon" aria-hidden="true">
                        <svg viewBox="0 0 48 48"><path d="M8 39h32M13 39V23l11-9 11 9v16M20 39V28h8v11M24 8v4m-9-1 3 3m15-3-3 3"/></svg>
                    </span>
                    <h3>A tomorrow to plan</h3>
                    <p>Room to wonder, to learn, and to imagine what comes next.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="gallery-section" id="gallery" aria-labelledby="gallery-title">
        <div class="container">
            <div class="gallery-section-heading" data-reveal>
                <div>
                    <p class="home-eyebrow home-eyebrow-dark">Life at Safara</p>
                    <h2 id="gallery-title">Small moments. A place to belong.</h2>
                    <p>Stories and moments shared with care, dignity, and permission.</p>
                </div>
            </div>
            <?php if ($galleryImages): ?>
                <div class="gallery-grid">
                    <?php foreach ($galleryImages as $image): ?>
                        <figure class="gallery-card" data-reveal>
                            <img src="<?= e(public_url('gallery-image.php?id=' . (int) $image['image_id'])) ?>" alt="<?= e((string) $image['alt_text']) ?>" loading="lazy">
                            <?php if (trim((string) ($image['caption'] ?? '')) !== ''): ?>
                                <figcaption><?= e((string) $image['caption']) ?></figcaption>
                            <?php endif; ?>
                        </figure>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="gallery-grid curated-gallery">
                    <figure class="gallery-card" data-reveal>
                        <img src="<?= e(public_url('assets/images/classroom-community.jpg')) ?>" alt="A joyful group of children gathered together" loading="lazy" width="1200" height="800">
                        <figcaption>Belonging begins with a welcoming community.</figcaption>
                    </figure>
                    <figure class="gallery-card" data-reveal>
                        <img src="<?= e(public_url('assets/images/kids-learning.jpg')) ?>" alt="Children enjoying a moment of learning and friendship" loading="lazy" width="1200" height="800">
                        <figcaption>A moment of learning, laughter and possibility.</figcaption>
                    </figure>
                    <figure class="gallery-card" data-reveal>
                        <img src="<?= e(public_url('assets/images/children-community.jpg')) ?>" alt="A child exploring and discovering through play" loading="lazy" width="1200" height="800">
                        <figcaption>Every small discovery is a brighter tomorrow.</figcaption>
                    </figure>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="campaign-section" id="campaigns" aria-labelledby="campaign-title">
        <div class="container">
            <div class="section-intro campaign-intro" data-reveal>
                <p class="home-eyebrow home-eyebrow-dark">Ways to be here</p>
                <h2 id="campaign-title">A little care can help keep the light on.</h2>
                <p>Explore the current ways to support children and families.</p>
            </div>
            <div class="campaign-grid">
                <?php if ($campaignsUnavailable): ?>
                    <div class="campaign-empty-state" role="status">
                        <span class="programme-icon" aria-hidden="true"><i class="fa-solid fa-circle-exclamation"></i></span>
                        <div>
                            <h3 class="h5">Campaigns are temporarily unavailable</h3>
                            <p class="mb-0">Please check back soon. You can still learn about our work or get in touch.</p>
                        </div>
                        <a class="home-button home-button-small" href="#contact">Get in touch</a>
                    </div>
                <?php elseif ($campaigns): foreach ($campaigns as $campaign): ?>
                    <article class="campaign-card" data-reveal>
                        <div class="campaign-art-placeholder" aria-hidden="true">
                            <svg viewBox="0 0 64 64"><path d="M11 30 32 13l21 17v22H11zM6 31 32 9l26 22M26 52V38h12v14M39 30h7v9h-7z"/></svg>
                        </div>
                        <div class="campaign-card-body">
                            <p class="campaign-kicker"><?= e((string) ($campaign['category'] ?? 'Campaign')) ?></p>
                            <h3><?= e((string) $campaign['title']) ?></h3>
                            <p><?= e((string) ($campaign['short_description'] ?? '')) ?></p>
                            <?php if ((float) $campaign['goal_amount'] > 0): ?>
                                <div class="campaign-progress-label">
                                    <span>Raised <?= e((string) $campaign['currency']) ?> <?= number_format((float) $campaign['amount_raised'], 2) ?></span>
                                    <span><?= (int) $campaign['progress_percent'] ?>%</span>
                                </div>
                                <div class="campaign-progress" role="progressbar" aria-label="<?= e((string) $campaign['title']) ?> funding progress" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?= (int) $campaign['progress_percent'] ?>">
                                    <span style="width: <?= (int) $campaign['progress_percent'] ?>%"></span>
                                </div>
                            <?php else: ?>
                                <p class="campaign-progress-label">Funding goal to be announced</p>
                            <?php endif; ?>
                            <a class="home-button home-button-small" href="<?= e(public_url('donate.php?campaign=' . (int) $campaign['campaign_id'])) ?>">Give</a>
                        </div>
                    </article>
                <?php endforeach; else: ?>
                    <div class="campaign-empty-state" role="status">
                        <span class="programme-icon" aria-hidden="true"><i class="fa-solid fa-seedling"></i></span>
                        <div>
                            <h3 class="h5">New campaigns are on the way</h3>
                            <p class="mb-0">Published campaigns will appear here. In the meantime, get in touch to learn how to help.</p>
                        </div>
                        <a class="home-button home-button-small" href="#contact">Get in touch</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="closing-section" id="donate" aria-labelledby="closing-title">
        <div class="closing-panel" data-reveal>
            <span class="closing-spark" aria-hidden="true">✦</span>
            <p class="home-eyebrow home-eyebrow-dark">Care can begin with you</p>
            <h2 id="closing-title">Tonight, someone can answer.</h2>
            <p>Help make a steady welcome possible.</p>
            <a class="home-button closing-button" href="<?= e(public_url('donate.php')) ?>">Give today</a>
            <a class="home-button closing-whatsapp-button" href="<?= e($whatsappUrl) ?>" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-whatsapp me-2" aria-hidden="true"></i>Message us on WhatsApp</a>
            <p class="closing-contact">Questions? <a href="<?= e('mailto:' . $contactEmail) ?>"><?= e($contactEmail) ?></a></p>
        </div>
    </section>
</main>
<?php include __DIR__ . '/../app/views/footer.php'; ?>
