<?php
require_once 'includes/config.php';

$settings = [];
foreach ($pdo->query("SELECT * FROM settings") as $row) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

$works = $pdo->query("SELECT * FROM work_items ORDER BY sort_order ASC")->fetchAll();

$programFocusAreas = [
    'Values-Based Leadership',
    'Entrepreneurial Empowerment',
    'Social Reconciliation',
    'Holistic Human Development',
];

$pageTitle = 'Ventures — Ibrahim Ngugi Gatimu';
$pageDesc  = 'Organizations and projects driving the transformation of African leadership.';
$activeNav = 'ventures';

$orgGraph = [];
foreach ($works as $w) {
    $org = [
        '@type' => 'Organization',
        'name' => $w['title'],
        'description' => $w['description'],
        'founder' => ['@type' => 'Person', 'name' => 'Ibrahim Ngugi Gatimu'],
    ];
    if (preg_match('#^https?://#i', $w['link'])) {
        $org['url'] = $w['link'];
    }
    $orgGraph[] = $org;
}
$headExtra = '<script type="application/ld+json">' . json_encode(
    ['@context' => 'https://schema.org', '@graph' => $orgGraph],
    JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
) . '</script>';

require 'includes/header.php';
?>

<header class="page-head">
    <div class="container">
        <p class="eyebrow fade-up">Ventures</p>
        <h1 class="fade-up" style="--d:1">Organizations he has <em>built</em></h1>
        <p class="lead fade-up" style="--d:2">Driving the transformation of African leadership across the non-profit and professional sectors.</p>
    </div>
</header>

<section class="band band--line" style="padding-top: clamp(48px, 6vw, 80px);">
    <div class="container">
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

<!-- Flagship program -->
<section class="band band--alt">
    <div class="container program">
        <div data-reveal>
            <p class="eyebrow">Flagship Program</p>
            <h2 class="sec-title"><?php echo htmlspecialchars($settings['program_title'] ?? "Let's Talk Dialogue-Unlimited (LTD-U)"); ?></h2>
            <p class="sec-lead"><?php echo htmlspecialchars($settings['program_description'] ?? ''); ?></p>
            <ul class="program__list">
                <?php foreach ($programFocusAreas as $i => $area): ?>
                    <li><em>0<?php echo $i + 1; ?></em> <?php echo htmlspecialchars($area); ?></li>
                <?php endforeach; ?>
            </ul>
            <div class="program__cta">
                <a href="contact.php" class="btn">Inquire About This Program</a>
            </div>
        </div>
        <div class="program__panel" data-reveal style="--i:1">
            <span class="org">SoW!SE Africa — Proprietary</span>
            <span class="mark">LTD‑U</span>
            <span class="rule"></span>
            <p class="full">Let’s Talk Dialogue-Unlimited — from job-seeking to job-creating.</p>
        </div>
    </div>
</section>

<section class="closing band--line">
    <div class="container" data-reveal>
        <h2>Interested in working <em>together?</em></h2>
        <p>Partnerships, programs, and professional engagements begin with a conversation.</p>
        <div class="closing__actions">
            <a href="contact.php" class="btn">Start a Conversation</a>
            <a href="about.php" class="text-link">About Ibrahim <em>→</em></a>
        </div>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
