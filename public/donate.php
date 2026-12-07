<?php

declare(strict_types=1);

require __DIR__ . '/../app/helpers/functions.php';
require __DIR__ . '/../app/config/app.php';

$contactEmail = (string) config('contact.email', 'apponly79@gmail.com');
$whatsappUrl = whatsapp_url('Hello SafaraOrphanage, I would like to discuss supporting your work.');
$pageTitle = 'Support our work';
$usdtWalletAddress = 'THUf38XbT9M65KwKeEZbYmfUteQBSnRTeb';
$ethWalletAddress = '0x0f9f1dd2d927ec6d00c65d14e9907a4dcd654054';

include __DIR__ . '/../app/views/header.php';
?>
<main class="container py-5 content-page">
    <p class="section-eyebrow">Support SafaraOrphanage</p>
    <h1 class="section-heading">Your care can help keep a welcome waiting.</h1>
    <div class="notice-panel mt-4" role="status">
        <h2 class="h4">Choose a way to give</h2>
        <p class="mb-0">For your security, confirm payment details with our team before sending money. Online card checkout is not available yet.</p>
    </div>
    <div class="row g-3 mt-2">
        <div class="col-md-6">
            <section class="card h-100 p-4">
                <h2 class="h4">Bank transfer</h2>
                <p>Request the current verified bank details from our team before making a transfer.</p>
                <a class="btn btn-outline-primary mt-auto align-self-start" href="<?= e('mailto:' . $contactEmail . '?subject=' . rawurlencode('Bank transfer donation details')) ?>">Request bank details</a>
            </section>
        </div>
        <div class="col-md-6">
            <section class="card h-100 p-4">
                <h2 class="h4">Mobile Money</h2>
                <p>Contact our team for current Mobile Money availability and payment instructions.</p>
                <a class="btn btn-primary mt-auto align-self-start" href="<?= e($whatsappUrl) ?>" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-whatsapp me-2" aria-hidden="true"></i>Ask on WhatsApp</a>
            </section>
        </div>
        <div class="col-md-6">
            <section class="card h-100 p-4">
                <h2 class="h4">Card / online checkout</h2>
                <p class="mb-0">Online checkout is not active yet. We are not collecting payment or donor details through this option.</p>
            </section>
        </div>
        <div class="col-12">
            <section class="card p-4">
                <h2 class="h4">Cryptocurrency</h2>
                <p>Send only the specified asset over the matching network. Transfers sent on another network may be unrecoverable. Crypto transfers are not automatically verified on this website.</p>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="notice-panel h-100">
                            <h3 class="h5">USDT — TRC20 (Tron)</h3>
                            <p>Send USDT using the TRC20 network only.</p>
                            <label class="form-label" for="usdt-wallet-address">USDT receiving address</label>
                            <div class="input-group">
                                <input class="form-control" id="usdt-wallet-address" type="text" value="<?= e($usdtWalletAddress) ?>" readonly>
                                <button class="btn btn-outline-primary" type="button" data-copy-wallet="usdt-wallet-address" aria-describedby="usdt-copy-status">Copy</button>
                            </div>
                            <p class="small mt-2 mb-0" id="usdt-copy-status" data-copy-status="usdt-wallet-address" role="status" aria-live="polite"></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="notice-panel h-100">
                            <h3 class="h5">Ethereum (ETH)</h3>
                            <p>Send ETH on the Ethereum network only.</p>
                            <label class="form-label" for="eth-wallet-address">ETH receiving address</label>
                            <div class="input-group">
                                <input class="form-control" id="eth-wallet-address" type="text" value="<?= e($ethWalletAddress) ?>" readonly>
                                <button class="btn btn-outline-primary" type="button" data-copy-wallet="eth-wallet-address" aria-describedby="eth-copy-status">Copy</button>
                            </div>
                            <p class="small mt-2 mb-0" id="eth-copy-status" data-copy-status="eth-wallet-address" role="status" aria-live="polite"></p>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</main>
<?php include __DIR__ . '/../app/views/footer.php'; ?>
