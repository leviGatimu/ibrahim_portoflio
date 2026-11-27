<?php
/**
 * Shared admin shell: auth guard, document head, sidebar, topbar.
 *
 * Pages set before requiring this file:
 *   $adminPage    — nav slug (dashboard|settings|blog|work|services|timeline|media|faqs|testimonials|messages)
 *   $adminTitle   — page heading
 *   $adminSub     — optional sub-line under the heading
 *   $adminActions — optional raw HTML rendered at the right of the topbar
 */
require_once __DIR__ . '/admin-auth.php';

$adminPage  = $adminPage ?? '';
$adminTitle = $adminTitle ?? 'Dashboard';

// Unread count powers the inbox pill on every page.
$unreadCount = 0;
try {
    $unreadCount = (int) $pdo->query("SELECT COUNT(*) c FROM contact_messages WHERE is_read = 0")->fetch()['c'];
} catch (PDOException $e) {
    $unreadCount = 0;
}

$adminNav = [
    ['dashboard',    'dashboard.php',            'home',        'Overview'],
    ['settings',     'settings.php',             'settings',    'Site Settings'],
    ['blog',         'manage_blog.php',          'file-text',   'Journal Posts'],
    ['work',         'manage_work.php',          'briefcase',   'Ventures'],
    ['services',     'manage_services.php',      'sparkles',    'Services'],
    ['timeline',     'manage_timeline.php',      'milestone',   'Timeline'],
    ['media',        'manage_media.php',         'video',       'Media & Talks'],
    ['faqs',         'manage_faqs.php',          'help-circle', 'FAQs'],
    ['testimonials', 'manage_testimonials.php',  'quote',       'Testimonials'],
    ['messages',     'messages.php',             'inbox',       'Messages'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?php echo htmlspecialchars($adminTitle); ?> — Ibrahim Gatimu CMS</title>
    <link rel="icon" type="image/png" sizes="32x32" href="../assets/favicon-32.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:opsz,wght@6..72,400;6..72,500&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin.css?v=1">
    <script src="https://unpkg.com/lucide@latest" defer></script>
</head>
<body>
<div class="admin">

    <aside class="sidebar" id="sidebar">
        <div class="sidebar__brand">
            Ibrahim Gatimu
            <span>Content Manager</span>
        </div>
        <nav class="sidebar__nav" aria-label="Admin sections">
            <?php foreach ($adminNav as [$slug, $href, $icon, $label]): ?>
                <a href="<?php echo $href; ?>" class="<?php echo $adminPage === $slug ? 'is-active' : ''; ?>"
                   <?php if ($adminPage === $slug) echo 'aria-current="page"'; ?>>
                    <i data-lucide="<?php echo $icon; ?>"></i>
                    <?php echo htmlspecialchars($label); ?>
                    <?php if ($slug === 'messages' && $unreadCount > 0): ?>
                        <span class="sidebar__pill"><?php echo $unreadCount; ?></span>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </nav>
        <div class="sidebar__foot">
            <a href="../index.php" target="_blank" rel="noopener"><i data-lucide="external-link"></i> View Site</a>
            <a href="logout.php"><i data-lucide="log-out"></i> Sign Out</a>
        </div>
    </aside>

    <div class="scrim" data-nav-close></div>

    <main class="content">
        <div class="topbar">
            <div>
                <button class="burger" data-nav-open aria-controls="sidebar" aria-expanded="false">
                    <i data-lucide="menu"></i> Menu
                </button>
                <h1><?php echo htmlspecialchars($adminTitle); ?></h1>
                <?php if (!empty($adminSub)): ?>
                    <p class="topbar__sub"><?php echo htmlspecialchars($adminSub); ?></p>
                <?php endif; ?>
            </div>
            <?php if (!empty($adminActions)): ?>
                <div class="topbar__actions"><?php echo $adminActions; ?></div>
            <?php endif; ?>
        </div>
