<?php
require_once 'includes/config.php';

$settings = [];
foreach ($pdo->query("SELECT * FROM settings") as $row) {
    $settings[$row['setting_key']] = $row['setting_value'];
}
$externalLink = $settings['book2_external_link'] ?? 'https://zibrahcode.com';

$pageTitle = ($settings['book2_title'] ?? 'ZIBRAH CODE™') . ' — Ibrahim Ngugi Gatimu';
$pageDesc  = $settings['book2_tagline'] ?? 'The Geometry of Truth and Wisdom Model';
$activeNav = 'books';

require 'includes/header.php';
?>

<header class="page-head">
    <div class="container">
        <p class="eyebrow fade-up">A book by Ibrahim Ngugi Gatimu</p>
        <h1 class="fade-up" style="--d:1">Zibrah <em>Code</em><sup class="tm">™</sup></h1>
        <p class="lead fade-up" style="--d:2"><?php echo htmlspecialchars($settings['book2_tagline'] ?? 'The Geometry of Truth and Wisdom Model'); ?></p>
        <div class="page-head__actions fade-up" style="--d:3">
            <a href="<?php echo htmlspecialchars($externalLink); ?>" target="_blank" rel="noopener noreferrer" class="btn">Visit zibrahcode.com</a>
            <a href="books.php" class="text-link"><em>←</em> Back to books</a>
        </div>
    </div>
</header>

<section class="band band--line" style="padding-top: clamp(56px, 7vw, 96px);" id="about-model">
    <div class="container split">
        <div class="split__aside" data-reveal>
            <img src="assets/Front%20page.png" alt="ZIBRAH CODE book cover — Conceptual Architecture" loading="lazy" decoding="async">
        </div>
        <div class="split__body" data-reveal style="--i:1">
            <p class="eyebrow">The Model</p>
            <h2 class="sec-title" style="margin-bottom:26px;">What is <em>Zibrah Code</em><sup class="tm">™</sup>?</h2>
            <p class="lede"><?php echo nl2br(htmlspecialchars($settings['book2_description'] ?? '')); ?></p>
            <p>Like <em>The 13th Professional</em>, ZIBRAH CODE™ grows out of Ibrahim’s core conviction that <strong>“Nobody is born a failure”</strong> — that sustainable professional and institutional excellence is built on unshakeable personal values, not credentials alone.</p>

            <div class="def-rows">
                <div class="def-row">
                    <span>Author</span>
                    <p>Ibrahim Ngugi Gatimu</p>
                </div>
                <div class="def-row">
                    <span>Category</span>
                    <p>Knowledge Model &amp; Framework</p>
                </div>
                <div class="def-row">
                    <span>Learn more</span>
                    <p><a href="<?php echo htmlspecialchars($externalLink); ?>" target="_blank" rel="noopener noreferrer" class="text-link">zibrahcode.com <em>↗</em></a></p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="closing band--alt" style="margin-top: var(--sec-pad);">
    <div class="container" data-reveal>
        <h2>The geometry of <em>truth and wisdom</em></h2>
        <p>Explore the full model at its dedicated home.</p>
        <div class="closing__actions">
            <a href="<?php echo htmlspecialchars($externalLink); ?>" target="_blank" rel="noopener noreferrer" class="btn">Visit zibrahcode.com</a>
            <a href="contact.php" class="text-link">Discuss the model <em>→</em></a>
        </div>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
