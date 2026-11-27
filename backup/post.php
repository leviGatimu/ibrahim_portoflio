<?php
require_once 'includes/config.php';

$slug = $_GET['slug'] ?? '';
$stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE slug = ?");
$stmt->execute([$slug]);
$post = $stmt->fetch();

if (!$post) {
    header("Location: blog.php");
    exit;
}

// Sidebar posts
$recent_posts = $pdo->query("SELECT title, slug, created_at FROM blog_posts WHERE id != {$post['id']} ORDER BY created_at DESC LIMIT 5")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($post['title']); ?> | Ibrahim Ngugi Gatimu</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root { --primary: #0F172A; --accent: #B89441; --bg: #FFFFFF; --text-main: #1E293B; --text-muted: #64748B; --border: #E2E8F0; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #F8FAFC; color: var(--text-main); line-height: 1.7; }

        .nav { background: #FFFFFF; border-bottom: 1px solid var(--border); padding: 1.25rem 60px; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 1000; }
        .nav-logo { font-weight: 800; font-size: 1.25rem; color: var(--primary); text-decoration: none; }
        .nav-links { display: flex; gap: 2.5rem; list-style: none; }
        .nav-links a { text-decoration: none; color: var(--primary); font-size: 0.9rem; font-weight: 600; }

        .container { max-width: 1200px; margin: 0 auto; padding: 4rem 40px; display: grid; grid-template-columns: 1fr 350px; gap: 60px; }
        
        .post-header { margin-bottom: 3rem; }
        .category { font-size: 0.75rem; font-weight: 700; color: var(--accent); text-transform: uppercase; margin-bottom: 1rem; display: block; }
        h1 { font-size: 3rem; color: var(--primary); line-height: 1.2; margin-bottom: 1.5rem; }
        .meta { color: var(--text-muted); font-size: 0.9rem; display: flex; gap: 1.5rem; }

        .featured-img { width: 100%; border-radius: 4px; margin-bottom: 3rem; }
        
        .post-body { font-size: 1.15rem; color: #334155; }
        .post-body p { margin-bottom: 1.5rem; }
        .post-body h2, .post-body h3 { color: var(--primary); margin: 2.5rem 0 1rem; }

        .sidebar-title { font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--primary); border-bottom: 2px solid var(--primary); padding-bottom: 0.75rem; margin-bottom: 1.5rem; font-weight: 800; }
        .sidebar-list { list-style: none; }
        .sidebar-item { margin-bottom: 1.25rem; }
        .sidebar-link { text-decoration: none; color: var(--primary); font-weight: 600; display: block; }
        .sidebar-link:hover { color: var(--accent); }

        footer { background: #FFFFFF; border-top: 1px solid var(--border); padding: 4rem 40px; text-align: center; color: var(--text-muted); }
        @media (max-width: 1024px) { .container { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

    <nav class="nav">
        <a href="index.php" class="nav-logo">IBRAHIM.</a>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="blog.php">Blog</a></li>
        </ul>
    </nav>

    <div class="container">
        <main>
            <article>
                <header class="post-header">
                    <span class="category"><?php echo htmlspecialchars($post['category']); ?></span>
                    <h1><?php echo htmlspecialchars($post['title']); ?></h1>
                    <div class="meta">
                        <span>Published on <?php echo date('F j, Y', strtotime($post['created_at'])); ?></span>
                        <span>•</span>
                        <span>By <?php echo htmlspecialchars($post['author']); ?></span>
                    </div>
                </header>

                <?php if ($post['image_url']): ?>
                    <img src="<?php echo htmlspecialchars($post['image_url']); ?>" class="featured-img" alt="">
                <?php endif; ?>

                <div class="post-body">
                    <?php echo nl2br($post['content']); ?>
                </div>
            </article>
        </main>

        <aside>
            <div class="sidebar-section">
                <h3 class="sidebar-title">Recent Posts</h3>
                <ul class="sidebar-list">
                    <?php foreach ($recent_posts as $recent): ?>
                    <li class="sidebar-item">
                        <a href="post.php?slug=<?php echo $recent['slug']; ?>" class="sidebar-link"><?php echo htmlspecialchars($recent['title']); ?></a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </aside>
    </div>

    <footer>
        <p>© <?php echo date('Y'); ?> Ibrahim Ngugi Gatimu. All rights reserved.</p>
    </footer>

    <script>lucide.createIcons();</script>
</body>
</html>