<?php
require_once 'includes/config.php';

$pageTitle = 'GNI CPA Ltd — Professional Services | Ibrahim Ngugi Gatimu';
$pageDesc  = 'Excellence in audit, tax, and institutional governance across East Africa. Bridging the gap between compliance and strategic growth.';
$activeNav = 'ventures';

$gniServices = [
    ['title' => 'Audit & Assurance',  'desc' => 'Providing independent verification that ensures financial transparency and builds stakeholder trust.'],
    ['title' => 'Tax Advisory',       'desc' => 'Strategic tax planning and compliance services tailored to regional and international standards.'],
    ['title' => 'Governance',         'desc' => 'Human corporate and institutional development for efficiency and effectiveness.'],
    ['title' => 'Strategic Growth',   'desc' => 'Financial advisory and risk management services to scale your operations effectively for sustainable job creation, discovering talent and purpose.'],
];

require 'includes/header.php';
?>

<header class="page-head">
    <div class="container">
        <p class="eyebrow fade-up">Professional Services — Kigali, Rwanda</p>
        <h1 class="fade-up" style="--d:1">GNI <em>CPA</em> Ltd</h1>
        <p class="lead fade-up" style="--d:2">Excellence in audit, tax, and institutional governance across East Africa — bridging the gap between compliance and strategic growth.</p>
        <div class="page-head__actions fade-up" style="--d:3">
            <a href="contact.php" class="btn">Engage the Firm</a>
            <a href="ventures.php" class="text-link"><em>←</em> All ventures</a>
        </div>
    </div>
</header>

<section class="band band--line" style="padding-top: clamp(56px, 7vw, 96px);">
    <div class="container about-grid">
        <div data-reveal>
            <p class="eyebrow">Overview</p>
            <h2 class="sec-title">Institutional integrity, <em>by design</em></h2>
        </div>
        <div class="about-copy" data-reveal style="--i:1">
            <p class="lede">GNI CPA Ltd is a premier certified professional services firm headquartered in Kigali, Rwanda. Led by Ibrahim Ngugi Gatimu, the firm provides specialized consultancy services to corporations, NGOs, and government institutions.</p>
            <p>Our mission is to foster institutional integrity and financial excellence through rigorous auditing standards and values-based governance frameworks. We combine deep technical expertise with a profound understanding of the East African economic landscape, ensuring our clients not only meet regulatory requirements but thrive in complex markets.</p>
        </div>
    </div>
</section>

<section class="band band--alt">
    <div class="container">
        <div class="sec-head" data-reveal>
            <p class="eyebrow">Capabilities</p>
            <h2 class="sec-title">Our <em>services</em></h2>
        </div>
        <div class="services">
            <?php foreach ($gniServices as $i => $s): ?>
                <div class="service" data-reveal style="--i:<?php echo $i % 2; ?>; background: var(--surface);">
                    <em>0<?php echo $i + 1; ?></em>
                    <h3><?php echo htmlspecialchars($s['title']); ?></h3>
                    <p><?php echo htmlspecialchars($s['desc']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="closing band--line">
    <div class="container" data-reveal>
        <h2>Compliance, meeting <em>strategic growth</em></h2>
        <p>GNI CPA Ltd — a division of the Ibrahim Gatimu leadership ecosystem.</p>
        <div class="closing__actions">
            <a href="contact.php" class="btn">Start a Conversation</a>
        </div>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
