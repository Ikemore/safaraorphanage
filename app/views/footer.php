<?php

declare(strict_types=1);

$contactEmail = (string) config('contact.email', 'apponly79@gmail.com');
$whatsappUrl = whatsapp_url();
?>
<footer class="site-footer">
    <?php if (!empty($isHome)): ?>
    <div class="container landing-footer-content" id="contact">
        <div class="landing-footer-grid">
            <div class="landing-footer-about">
                <a class="footer-brand" href="<?= e(public_url('index.php')) ?>">
                    <span class="brand-mark" aria-hidden="true">
                        <svg viewBox="0 0 32 32"><path d="M16 27S4 20 4 12.5A6.5 6.5 0 0 1 16 9a6.5 6.5 0 0 1 12 3.5C28 20 16 27 16 27Z"/><path d="M9 17h4l2-4 3 8 2-4h3"/></svg>
                    </span>
                    <?= e($siteName ?? 'SafaraOrphanage') ?>
                </a>
                <p class="footer-copy">Care. Dignity. Opportunity.</p>
                <p class="footer-copy">A steady welcome, and someone who answers.</p>
            </div>
            <div>
                <h5>Contact us</h5>
                <p class="footer-copy"><a href="<?= e('mailto:' . $contactEmail) ?>"><?= e($contactEmail) ?></a></p>
                <p class="footer-copy"><a href="<?= e($whatsappUrl) ?>" target="_blank" rel="noopener noreferrer">Message us on WhatsApp</a></p>
            </div>
            <div>
                <h5>Quick links</h5>
                <ul class="footer-links">
                    <li><a href="#story">Our Story</a></li>
                    <li><a href="#home-gives">What a Home Gives</a></li>
                    <li><a href="#gallery">Gallery</a></li>
                    <li><a href="#campaigns">Campaigns</a></li>
                    <li><a href="<?= e(public_url('safeguarding.php')) ?>">Safeguarding</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; <?= date('Y') ?> <?= e($siteName ?? 'SafaraOrphanage') ?>.</span>
            <span>Every child deserves care, dignity, and opportunity.</span>
        </div>
    </div>
    <?php else: ?>
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <a class="footer-brand" href="<?= e(public_url('index.php')) ?>"><span class="brand-mark"><i class="fa-solid fa-hands-holding-child"></i></span><?= e(config('app_name', 'SafaraOrphanage')) ?></a>
                <p class="footer-copy mt-3">Supporting children, families and communities through care, dignity and sustainable development.</p>
            </div>
            <div class="col-md-4">
                <h5>Explore</h5>
                <ul class="footer-links">
                    <li><a href="<?= e(public_url('about.php')) ?>">About us</a></li>
                    <li><a href="<?= e(public_url('programmes.php')) ?>">Programmes</a></li>
                    <li><a href="<?= e(public_url('campaigns.php')) ?>">Campaigns</a></li>
                    <li><a href="<?= e(public_url('impact.php')) ?>">Our impact</a></li>
                    <li><a href="<?= e(public_url('transparency.php')) ?>">Transparency</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h5>Let’s connect</h5>
                <p class="footer-copy">Questions, ideas or ways to help? We’d love to hear from you.</p>
                <a class="footer-contact" href="<?= e('mailto:' . $contactEmail) ?>">Email our team <i class="fa-solid fa-arrow-right ms-2"></i></a>
                <p class="mt-2 mb-0"><a class="footer-contact" href="<?= e($whatsappUrl) ?>" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-whatsapp me-2" aria-hidden="true"></i>Message us on WhatsApp</a></p>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; <?= date('Y') ?> <?= e(config('app_name', 'SafaraOrphanage')) ?>. All rights reserved.</span>
            <div><a href="<?= e(public_url('privacy.php')) ?>">Privacy</a><a href="<?= e(public_url('safeguarding.php')) ?>">Safeguarding</a></div>
        </div>
    </div>
    <?php endif; ?>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(public_url('assets/js/site.js')) ?>"></script>
</body>
</html>
