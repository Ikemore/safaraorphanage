<?php

declare(strict_types=1);

require __DIR__ . '/../app/helpers/functions.php';
require __DIR__ . '/../app/config/app.php';
include __DIR__ . '/../app/views/header.php';
?>
<main class="container py-5">
    <div class="row align-items-center g-4">
        <div class="col-lg-6">
            <p class="text-uppercase text-success fw-semibold">About us</p>
            <h1>Compassion-informed care rooted in dignity and community.</h1>
            <p>We are a child-focused NGO dedicated to protecting vulnerable children and supporting families through holistic, community-led development.</p>
            <p>Our work combines direct support, local partnerships and evidence-informed programmes that strengthen health, education, safeguarding and resilience.</p>
        </div>
        <div class="col-lg-6">
            <div class="about-illustration" role="img" aria-label="Illustration of a welcoming home, a heart, and growing leaves">
                <svg viewBox="0 0 640 440" aria-hidden="true">
                    <rect x="14" y="14" width="612" height="412" rx="38" fill="#e5f3ec"/>
                    <circle cx="505" cy="104" r="52" fill="#f4b860" opacity=".8"/>
                    <path d="M75 354c64-47 136-53 214-19 82-41 179-41 274 5v76H75z" fill="#c2ddce"/>
                    <path d="m174 232 146-112 146 112v122H174z" fill="#fff" stroke="#0b7a5a" stroke-width="8" stroke-linejoin="round"/>
                    <path d="m147 237 173-137 173 137" fill="none" stroke="#03302a" stroke-width="14" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M286 354v-95h68v95" fill="#0b7a5a"/>
                    <rect x="205" y="240" width="52" height="54" rx="5" fill="#f4b860"/>
                    <rect x="383" y="240" width="52" height="54" rx="5" fill="#f4b860"/>
                    <path d="M231 240v54m-26-27h52m152-27v54m-26-27h52" stroke="#fff" stroke-width="5"/>
                    <path d="M320 202c-8-13-31-10-31 8 0 14 31 34 31 34s31-20 31-34c0-18-23-21-31-8z" fill="#0b7a5a"/>
                    <path d="M115 356c-3-45 19-69 56-77m-56 77c2-24-9-40-29-49m403 49c2-40 24-63 56-70m-56 70c2-21-8-37-26-45" fill="none" stroke="#0b7a5a" stroke-width="8" stroke-linecap="round"/>
                </svg>
                <p>Illustration — not a photograph of Safara children.</p>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-4">
        <div class="col-md-4">
            <div class="card h-100 p-4">
                <h4>Our mission</h4>
                <p>To protect children and strengthen families through practical support, safeguarding and opportunity.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 p-4">
                <h4>Our vision</h4>
                <p>To see every child growing in safe, healthy and hopeful communities.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 p-4">
                <h4>Our approach</h4>
                <p>We combine local knowledge, responsible management and child-centred service delivery.</p>
            </div>
        </div>
    </div>
</main>
<?php include __DIR__ . '/../app/views/footer.php'; ?>
