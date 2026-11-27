<?php
/**
 * sitemap.php — XML sitemap.
 * Static pages plus every published journal post, so search engines pick up
 * new essays automatically. Referenced from robots.txt.
 */
require_once __DIR__ . '/includes/config.php';
header('Content-Type: application/xml; charset=utf-8');

$staticPages = [
    ''                => 'weekly',
    'about.php'       => 'monthly',
    'journey.php'     => 'monthly',
    'ventures.php'    => 'monthly',
    'books.php'       => 'monthly',
    'blog.php'        => 'weekly',
    'contact.php'     => 'monthly',
    'zibrah-code.php' => 'monthly',
    'gni.php'         => 'monthly',
];

$posts = [];
try {
    $posts = $pdo->query("SELECT slug, updated_at FROM blog_posts ORDER BY created_at DESC")->fetchAll();
} catch (PDOException $e) {
    $posts = [];
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($staticPages as $path => $freq): ?>
    <url>
        <loc><?php echo SITE_URL . '/' . $path; ?></loc>
        <changefreq><?php echo $freq; ?></changefreq>
    </url>
<?php endforeach; ?>
<?php foreach ($posts as $p): ?>
    <url>
        <loc><?php echo SITE_URL . '/post.php?slug=' . htmlspecialchars(urlencode($p['slug'])); ?></loc>
        <lastmod><?php echo date('Y-m-d', strtotime($p['updated_at'])); ?></lastmod>
        <changefreq>yearly</changefreq>
    </url>
<?php endforeach; ?>
</urlset>
