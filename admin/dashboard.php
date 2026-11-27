<?php
require_once __DIR__ . '/includes/admin-auth.php';

// Counts for dashboard tiles (fail soft if tables not migrated yet)
$testimonialCount = 0;
$servicesCount = 0;
$timelineCount = 0;
$mediaCount = 0;
$faqsCount = 0;
$postCount = 0;
$ventureCount = 0;
try {
    $testimonialCount = (int) $pdo->query("SELECT COUNT(*) c FROM testimonials")->fetch()['c'];
} catch (PDOException $e) {
    // tables may not exist on older installs — leave counts at 0
}
try {
    $servicesCount = (int) $pdo->query("SELECT COUNT(*) c FROM services")->fetch()['c'];
    $timelineCount = (int) $pdo->query("SELECT COUNT(*) c FROM timeline_items")->fetch()['c'];
    $mediaCount    = (int) $pdo->query("SELECT COUNT(*) c FROM media_items")->fetch()['c'];
    $faqsCount     = (int) $pdo->query("SELECT COUNT(*) c FROM faqs")->fetch()['c'];
} catch (PDOException $e) {
    // new redesign tables may not exist until the migration has run
}
try {
    $postCount    = (int) $pdo->query("SELECT COUNT(*) c FROM blog_posts")->fetch()['c'];
    $ventureCount = (int) $pdo->query("SELECT COUNT(*) c FROM work_items")->fetch()['c'];
} catch (PDOException $e) {
    // leave at 0
}

$adminPage  = 'dashboard';
$adminTitle = 'Overview';
$adminSub   = 'Signed in as ' . ($_SESSION['admin_username'] ?? '');
require_once __DIR__ . '/includes/admin-header.php';

$tiles = [
    ['settings.php',            'monitor',     'Site Settings', 'Hero, about, books, contact',   null,              ''],
    ['manage_blog.php',         'pen-tool',    'Journal',       'Essays and articles',           $postCount,        'posts'],
    ['manage_work.php',         'layers',      'Ventures',      'Organizations founded',         $ventureCount,     'live'],
    ['manage_services.php',     'sparkles',    'Services',      'Areas of engagement',           $servicesCount,    'listed'],
    ['manage_timeline.php',     'milestone',   'Timeline',      'Career milestones',             $timelineCount,    'entries'],
    ['manage_media.php',        'video',       'Media & Talks', $mediaCount === 0 ? 'Empty — section hidden on site' : 'Talks and appearances', $mediaCount, 'items'],
    ['manage_faqs.php',         'help-circle', 'FAQs',          'Questions on the contact page', $faqsCount,        'answered'],
    ['manage_testimonials.php', 'quote',       'Testimonials',  'Social proof',                  $testimonialCount, 'on file'],
    ['messages.php',            'inbox',       'Messages',      'Contact form submissions',      $unreadCount,      'unread'],
];
?>

<div class="tiles">
    <?php foreach ($tiles as [$href, $icon, $title, $desc, $count, $unit]): ?>
        <a href="<?php echo $href; ?>" class="tile">
            <span class="tile__icon"><i data-lucide="<?php echo $icon; ?>"></i></span>
            <div>
                <h3><?php echo htmlspecialchars($title); ?></h3>
                <p><?php echo htmlspecialchars($desc); ?></p>
            </div>
            <?php if ($count !== null): ?>
                <span class="tile__count"><?php echo $count; ?><span><?php echo htmlspecialchars($unit); ?></span></span>
            <?php endif; ?>
        </a>
    <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
