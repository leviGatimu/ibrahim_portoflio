<?php
require_once 'includes/config.php';

$settings = [];
foreach ($pdo->query("SELECT * FROM settings") as $row) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

$fetch = function (string $sql) use ($pdo): array {
    try { return $pdo->query($sql)->fetchAll(); } catch (PDOException $e) { return []; }
};
$services     = $fetch("SELECT * FROM services WHERE is_published = 1 ORDER BY sort_order ASC, id ASC");
$testimonials = $fetch("SELECT * FROM testimonials WHERE is_published = 1 ORDER BY sort_order ASC, id ASC");

$pageTitle = 'About — Ibrahim Ngugi Gatimu';
$pageDesc  = $settings['about_p1'] ?? '';
$activeNav = 'about';

require 'includes/header.php';
?>

<!-- Page head -->
<header class="page-head">
    <div class="container">
        <p class="eyebrow fade-up">Biography</p>
        <h1 class="fade-up" style="--d:1"><?php echo htmlspecialchars($settings['about_title'] ?? 'A Legacy of Principled Leadership'); ?></h1>
    </div>
</header>

<!-- Story -->
<section class="band band--line" style="padding-top: clamp(56px, 7vw, 96px);">
    <div class="container about-grid">
        <figure class="hero__portrait" data-reveal style="max-width:340px;">
            <img src="assets/auther.jpeg" alt="Portrait of Ibrahim Ngugi Gatimu" width="400" height="400" decoding="async">
            <figcaption>
                <span>Ibrahim N. Gatimu</span>
                <span><?php echo htmlspecialchars($settings['contact_location'] ?? 'Kigali, Rwanda'); ?></span>
            </figcaption>
        </figure>
        <div class="about-copy" data-reveal style="--i:1">
            <p class="lede"><?php echo nl2br(htmlspecialchars($settings['about_p1'] ?? '')); ?></p>
            <p><?php echo nl2br(htmlspecialchars($settings['about_p2'] ?? '')); ?></p>

            <div class="credentials">
                <div class="credential">
                    <span>Education</span>
                    <p>B.Comm (Finance), 1st Class Honors — JKUAT &amp; Strathmore University</p>
                </div>
                <div class="credential">
                    <span>Author</span>
                    <p><i>The 13th Professional</i> &amp; <i>ZIBRAH CODE™</i></p>
                </div>
                <div class="credential">
                    <span>Core pillars</span>
                    <p>Values-Based Leadership &amp; Entrepreneurial Empowerment</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats -->
<section class="band band--alt" style="padding-block: clamp(56px, 7vw, 96px);">
    <div class="container">
        <div class="stats" style="border-color:transparent;" data-reveal>
            <div class="stat"><b>1st</b><span>Class Honors — JKUAT</span></div>
            <div class="stat"><b>20+</b><span>Years of Experience</span></div>
            <div class="stat"><b>10K+</b><span>Leaders Trained</span></div>
            <div class="stat"><b>2</b><span>Nations — Kenya &amp; Rwanda</span></div>
        </div>
    </div>
</section>

<!-- Expertise -->
<?php if (!empty($services)): ?>
<section class="band">
    <div class="container">
        <div class="sec-head" data-reveal>
            <p class="eyebrow">Expertise</p>
            <h2 class="sec-title">Areas of <em>engagement</em></h2>
            <p class="sec-lead">Available for engagements across leadership consulting, speaking, financial advisory, and mentorship.</p>
        </div>
        <div class="services">
            <?php foreach ($services as $i => $s): ?>
                <div class="service" data-reveal style="--i:<?php echo $i % 2; ?>">
                    <em>0<?php echo $i + 1; ?></em>
                    <h3><?php echo htmlspecialchars($s['title']); ?></h3>
                    <p><?php echo htmlspecialchars($s['description']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Testimonials -->
<?php if (!empty($testimonials)): ?>
<section class="band band--alt">
    <div class="container">
        <div class="sec-head" data-reveal>
            <p class="eyebrow">Testimonials</p>
            <h2 class="sec-title">Trusted by <em>leaders</em></h2>
        </div>
        <div class="testimonials">
            <?php foreach ($testimonials as $i => $t): ?>
                <figure class="tstm" data-reveal style="--i:<?php echo $i; ?>">
                    <blockquote><?php echo htmlspecialchars($t['quote']); ?></blockquote>
                    <figcaption>
                        <b><?php echo htmlspecialchars($t['name']); ?></b>
                        <?php if (!empty($t['role'])): ?><span><?php echo htmlspecialchars($t['role']); ?></span><?php endif; ?>
                    </figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Closing -->
<section class="closing band--line">
    <div class="container" data-reveal>
        <h2>Follow the journey from <em>distinction to impact</em></h2>
        <p>The milestones that shaped two decades of leadership.</p>
        <div class="closing__actions">
            <a href="journey.php" class="btn">View the Journey</a>
            <a href="contact.php" class="text-link">Get in touch <em>→</em></a>
        </div>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
