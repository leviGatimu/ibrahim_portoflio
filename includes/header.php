<?php
/**
 * Shared document head + navigation.
 *
 * Expects (all optional):
 *   $pageTitle  — <title> text
 *   $pageDesc   — meta description
 *   $activeNav  — 'home' | 'about' | 'journey' | 'ventures' | 'books' | 'journal' | 'contact'
 *   $headExtra  — raw HTML appended to <head> (og tags, json-ld…)
 *   $settings   — site settings map; loaded here if the page didn't already
 */
if (!isset($settings) || !is_array($settings)) {
    $settings = [];
    foreach ($pdo->query("SELECT * FROM settings") as $row) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
}
$pageTitle = $pageTitle ?? 'Ibrahim Ngugi Gatimu — Author · Entrepreneur · Leader';
$pageDesc  = $pageDesc ?? ($settings['footer_text'] ?? 'Transforming Africa through values-based leadership, youth empowerment, and entrepreneurial excellence.');
$activeNav = $activeNav ?? '';

// Canonical URL: pages may override via $canonical (path or absolute); defaults to the current script.
if (empty($canonical)) {
    $script = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
    $canonical = $script === 'index.php' ? '/' : '/' . $script;
}
if (!preg_match('#^https?://#i', $canonical)) {
    $canonical = SITE_URL . $canonical;
}

$navItems = [
    'about'    => ['about.php',    'About'],
    'journey'  => ['journey.php',  'Journey'],
    'ventures' => ['ventures.php', 'Ventures'],
    'books'    => ['books.php',    'Books'],
    'journal'  => ['blog.php',     'Journal'],
];
?>
<!DOCTYPE html>
<html lang="en" class="no-js">
<head>
    <script>document.documentElement.classList.remove('no-js');</script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($pageDesc); ?>">
    <meta name="theme-color" content="#14181B">
    <link rel="canonical" href="<?php echo htmlspecialchars($canonical); ?>">
    <meta property="og:type" content="<?php echo !empty($ogType) ? htmlspecialchars($ogType) : 'website'; ?>">
    <meta property="og:site_name" content="Ibrahim Ngugi Gatimu">
    <meta property="og:title" content="<?php echo htmlspecialchars($pageTitle); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($pageDesc); ?>">
    <meta property="og:url" content="<?php echo htmlspecialchars($canonical); ?>">
    <meta property="og:image" content="<?php echo SITE_URL; ?>/assets/auther.jpeg">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/favicon-32.png">
    <link rel="icon" type="image/png" sizes="64x64" href="assets/favicon-64.png">
    <link rel="apple-touch-icon" href="assets/apple-touch-icon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:opsz,wght@6..72,400;6..72,500&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css?v=7">
    <?php if (!empty($headExtra)) echo $headExtra; ?>
</head>
<body>

<a class="skip-link" href="#main">Skip to content</a>

<header class="site-nav" data-nav>
    <div class="site-nav__inner">
        <a href="index.php" class="brand" aria-label="Ibrahim Ngugi Gatimu — home">Ibrahim <em>Ngugi</em> Gatimu</a>
        <nav class="site-nav__links" aria-label="Primary">
            <?php foreach ($navItems as $key => [$href, $label]): ?>
                <a href="<?php echo $href; ?>" <?php if ($activeNav === $key) echo 'aria-current="page"'; ?>><?php echo $label; ?></a>
            <?php endforeach; ?>
        </nav>
        <div class="site-nav__cta">
            <a href="contact.php" class="btn<?php echo $activeNav === 'contact' ? '' : ' btn--ghost'; ?>">Contact</a>
        </div>
        <button class="nav-burger" data-menu-open aria-label="Open menu" aria-expanded="false" aria-controls="site-menu">
            <span></span><span></span>
        </button>
    </div>
</header>

<div class="site-menu" id="site-menu" data-menu>
    <div class="site-menu__head">
        <span class="brand">Ibrahim <em>Ngugi</em> Gatimu</span>
        <button class="site-menu__close" data-menu-close aria-label="Close menu">Close</button>
    </div>
    <nav class="site-menu__links" aria-label="Mobile">
        <?php $i = 1; foreach (array_merge($navItems, ['contact' => ['contact.php', 'Contact']]) as $key => [$href, $label]): ?>
            <a href="<?php echo $href; ?>"><?php echo $label; ?> <em>0<?php echo $i++; ?></em></a>
        <?php endforeach; ?>
    </nav>
    <div class="site-menu__foot">
        <a href="mailto:<?php echo htmlspecialchars($settings['contact_email'] ?? ''); ?>"><?php echo htmlspecialchars($settings['contact_email'] ?? ''); ?></a>
        <span><?php echo htmlspecialchars($settings['contact_location'] ?? 'Kigali, Rwanda'); ?></span>
    </div>
</div>

<main id="main">
