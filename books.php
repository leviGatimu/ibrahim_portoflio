<?php
require_once 'includes/config.php';

$settings = [];
foreach ($pdo->query("SELECT * FROM settings") as $row) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

$pageTitle = 'Books — Ibrahim Ngugi Gatimu';
$pageDesc  = 'Two works distilling two decades of professional and ethical leadership experience into practical frameworks.';
$activeNav = 'books';

$author = ['@type' => 'Person', 'name' => 'Ibrahim Ngugi Gatimu', 'url' => SITE_URL . '/about.php'];
$headExtra = '<script type="application/ld+json">' . json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Book',
            'name' => $settings['book1_title'] ?? 'The 13th Professional',
            'description' => $settings['book1_description'] ?? '',
            'author' => $author,
            'url' => $settings['book1_buy_link'] ?? '',
        ],
        [
            '@type' => 'Book',
            'name' => $settings['book2_title'] ?? 'ZIBRAH CODE™',
            'description' => $settings['book2_description'] ?? '',
            'author' => $author,
            'url' => $settings['book2_external_link'] ?? 'https://zibrahcode.com',
            'image' => SITE_URL . '/assets/Front%20page.png',
        ],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';

require 'includes/header.php';
?>

<header class="page-head">
    <div class="container">
        <p class="eyebrow fade-up">The Author</p>
        <h1 class="fade-up" style="--d:1">Two frameworks, <em>two decades</em> in the making</h1>
        <p class="lead fade-up" style="--d:2">Works distilling twenty years of professional and ethical leadership experience into practical frameworks.</p>
    </div>
</header>

<section class="band band--line" style="padding-top: clamp(32px, 4vw, 48px);">
    <div class="container">


<!-- Commented --!>

        <!-- The 13th Professional -->
        <article class="book" data-reveal>
            <div class="book__cover">
               <img src="assets/profesional.jpg" alt="The 13th Profesional cover" loading="lazy" decoding="async"
                     style="border:1px solid var(--line);border-radius:var(--radius);">
            </div>
            <div class="book__info">
                <span class="book__tag">Amazon Bestseller</span>
                <h3><?php echo htmlspecialchars($settings['book1_title'] ?? 'The 13th Professional'); ?></h3>
                <p class="book__tagline"><?php echo htmlspecialchars($settings['book1_tagline'] ?? ''); ?></p>
                <p><?php echo htmlspecialchars($settings['book1_description'] ?? ''); ?></p>
                <div class="book__actions">
                    <a href="<?php echo htmlspecialchars($settings['book1_buy_link'] ?? '#'); ?>" target="_blank" rel="noopener noreferrer" class="btn">View on Amazon</a>
                </div>
            </div>
        </article>

        <!-- ZIBRAH CODE -->
        <article class="book book--flip" data-reveal>
            <div class="book__cover">
                <img src="assets/Front%20page.png" alt="ZIBRAH CODE book cover — The Geometry of Truth and Wisdom Model" loading="lazy" decoding="async">
            </div>
            <div class="book__info">
                <span class="book__tag">Framework</span>
                <h3><?php echo str_replace('™', '<sup class="tm">™</sup>', htmlspecialchars($settings['book2_title'] ?? 'ZIBRAH CODE™')); ?></h3>
                <p class="book__tagline"><?php echo htmlspecialchars($settings['book2_tagline'] ?? ''); ?></p>
                <p><?php echo htmlspecialchars($settings['book2_description'] ?? ''); ?></p>
                <div class="book__actions">
                    <a href="<?php echo htmlspecialchars($settings['book2_local_page'] ?? 'zibrah-code.php'); ?>" class="btn">Explore the Model</a>
                    <a href="<?php echo htmlspecialchars($settings['book2_external_link'] ?? 'https://zibrahcode.com'); ?>" target="_blank" rel="noopener noreferrer" class="text-link">zibrahcode.com <em>↗</em></a>
                </div>
            </div>
        </article>

    </div>
</section>

<section class="pullquote band--line">
    <div class="container" data-reveal>
        <blockquote>“Nobody is born <em>a failure.</em>”</blockquote>
        <cite>The conviction behind both works</cite>
    </div>
</section>

<section class="closing band--line">
    <div class="container" data-reveal>
        <h2>Bring these frameworks to <em>your organization</em></h2>
        <p>Keynotes, workshops, and mentorship built on the books’ principles.</p>
        <div class="closing__actions">
            <a href="contact.php" class="btn">Get in Touch</a>
            <a href="about.php" class="text-link">About the author <em>→</em></a>
        </div>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
