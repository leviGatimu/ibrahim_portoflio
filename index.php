<?php
require_once 'includes/config.php';

$settings = [];
foreach ($pdo->query("SELECT * FROM settings") as $row) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

$works = $pdo->query("SELECT * FROM work_items ORDER BY sort_order ASC")->fetchAll();

$pageTitle = ($settings['hero_title'] ?? 'Ibrahim Ngugi Gatimu') . ' — Author · Entrepreneur · Leader';
$pageDesc  = $settings['footer_text'] ?? 'Transforming Africa through values-based leadership, youth empowerment, and entrepreneurial excellence.';
$activeNav = 'home';
$ogType = 'profile';
$headExtra = <<<HTML
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Person",
        "name": "Ibrahim Ngugi Gatimu",
        "jobTitle": "Author, Entrepreneur, Leader",
        "url": "https://ibrahim.sowiseafrica.org/",
        "image": "https://ibrahim.sowiseafrica.org/assets/auther.jpeg",
        "worksFor": { "@type": "Organization", "name": "SoW!SE Africa" },
        "address": { "@type": "PostalAddress", "addressLocality": "Kigali", "addressCountry": "Rwanda" },
        "alumniOf": ["JKUAT", "Strathmore University"]
    }
    </script>
HTML;

require 'includes/header.php';
?>

<!-- Hero -->
<section class="hero">
    <div class="container">
        <div class="hero__grid">
            <div>
                <p class="eyebrow fade-up"><?php echo htmlspecialchars($settings['hero_badge'] ?? 'Visionary Leader & Author'); ?></p>
                <h1 class="fade-up" style="--d:1">Ibrahim <em>Ngugi</em> Gatimu</h1>
                <p class="hero__lead fade-up" style="--d:2"><?php echo htmlspecialchars($settings['hero_subtitle'] ?? ''); ?></p>
                <div class="hero__actions fade-up" style="--d:3">
                    <a href="contact.php" class="btn">Get in Touch</a>
                    <a href="about.php" class="text-link">About Ibrahim <em>→</em></a>
                </div>
            </div>
            <figure class="hero__portrait fade-up" style="--d:2">
                <img src="assets/auther.jpeg" alt="Portrait of Ibrahim Ngugi Gatimu"
                     width="400" height="400" fetchpriority="high" decoding="async">
                <figcaption>
                    <span>Ibrahim N. Gatimu</span>
                    <span><?php echo htmlspecialchars($settings['contact_location'] ?? 'Kigali, Rwanda'); ?></span>
                </figcaption>
            </figure>
        </div>

        <div class="affiliations fade-up" style="--d:4" aria-label="Affiliated and certified">
            <span class="affiliations__label">Affiliated &amp; Certified</span>
            <span>JKUAT</span>
            <span>Strathmore University</span>
            <span>ICPAK</span>
            <span>ICPAR</span>
            <span>SoW!SE Africa</span>
        </div>
    </div>
</section>

<!-- Introduction -->
<section class="band band--alt">
    <div class="container about-grid">
        <div data-reveal>
            <p class="eyebrow">Biography</p>
            <h2 class="sec-title"><?php echo htmlspecialchars($settings['about_title'] ?? 'A Legacy of Principled Leadership'); ?></h2>
        </div>
        <div class="about-copy" data-reveal style="--i:1">
            <p class="lede"><?php echo nl2br(htmlspecialchars($settings['about_p1'] ?? '')); ?></p>
            <p style="margin-top:26px;"><a href="about.php" class="text-link">Read his story <em>→</em></a></p>
        </div>
    </div>
</section>

<!-- Stats -->
<section class="band" style="padding-block: clamp(56px, 7vw, 96px);">
    <div class="container">
        <div class="stats" data-reveal>
            <div class="stat"><b>1st</b><span>Class Honors — JKUAT</span></div>
            <div class="stat"><b>20+</b><span>Years of Experience</span></div>
            <div class="stat"><b>10K+</b><span>Leaders Trained</span></div>
            <div class="stat"><b>8</b><span>East and centrall &amp;Africa Including Ethopia</span></div>
        </div>
    </div>
</section>

<!-- Ventures preview -->
<?php if (!empty($works)): ?>
<section class="band band--line">
    <div class="container">
        <div class="sec-head" data-reveal>
            <p class="eyebrow">Ventures</p>
            <h2 class="sec-title">Organizations he has <em>built</em></h2>
            <p class="sec-lead">Driving the transformation of African leadership across the non-profit and professional sectors.</p>
        </div>
        <div class="ventures">
            <?php foreach ($works as $i => $item):
                $link = $item['link'];
                $isExternal = (bool) preg_match('#^https?://#i', $link);
            ?>
                <article class="venture" data-reveal style="--i:<?php echo $i; ?>">
                    <span class="venture__tag"><?php echo htmlspecialchars($item['category']); ?></span>
                    <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                    <p><?php echo htmlspecialchars($item['description']); ?></p>
                    <a href="<?php echo htmlspecialchars($link); ?>"
                       <?php if ($isExternal) echo 'target="_blank" rel="noopener noreferrer"'; ?>
                       class="text-link">Explore <em>→</em></a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Books preview -->
<section class="band band--alt">
    <div class="container">
        <div class="sec-head" data-reveal>
            <p class="eyebrow">The Author</p>
            <h2 class="sec-title">Two frameworks, <em>two decades</em> in the making</h2>
        </div>
        <div class="books-teaser">
            <div class="bookteaser" data-reveal>
                <div class="">
                    <img src="assets/profesional.jpg" alt="The 13th Profesional cover" loading="lazy" decoding="async"
                     style="border:1px solid var(--line);border-radius:var(--radius);">
                </div>
                <div class="bookteaser__info">
                    <span class="kicker">Avialable on Amazon</span>
                    <h3><?php echo htmlspecialchars($settings['book1_title'] ?? 'The 13th Professional'); ?></h3>
                    <p class="tagline"><?php echo htmlspecialchars($settings['book1_tagline'] ?? ''); ?></p>
                    <a href="books.php" class="text-link">About the book <em>→</em></a>
                </div>
            </div>
            <div class="bookteaser" data-reveal style="--i:1">
                <img src="assets/Front%20page.png" alt="ZIBRAH CODE book cover" loading="lazy" decoding="async"
                     style="border:1px solid var(--line);border-radius:var(--radius);">
                <div class="bookteaser__info">
                    <span class="kicker">Framework</span>
                    <h3><?php echo str_replace('™', '<sup class="tm">™</sup>', htmlspecialchars($settings['book2_title'] ?? 'ZIBRAH CODE™')); ?></h3>
                    <p class="tagline"><?php echo htmlspecialchars($settings['book2_tagline'] ?? ''); ?></p>
                    <a href="books.php" class="text-link">About the model <em>→</em></a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Pull quote -->
<section class="pullquote">
    <div class="container" data-reveal>
        <blockquote>“Nobody is born <em>a failure.</em>”</blockquote>
        <cite>Ibrahim Ngugi Gatimu — Core Philosophy</cite>
    </div>
</section>

<!-- Closing -->
<section class="band--dark on-dark">
    <div class="container closing" data-reveal>
        <p class="eyebrow">Connect</p>
        <h2 style="margin-top:18px;">Let’s build <em>the future</em></h2>
        <p>Available for leadership consulting, speaking engagements, and strategic partnerships.</p>
        <div class="closing__actions">
            <a href="contact.php" class="btn btn--on-dark">Start a Conversation</a>
            <a href="ventures.php" class="text-link">Explore the ventures <em>→</em></a>
        </div>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
