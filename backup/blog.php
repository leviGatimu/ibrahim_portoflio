<?php
require_once 'includes/config.php';

// Fetch all blog posts for sidebar
$all_posts = $pdo->query("SELECT title, slug, created_at FROM blog_posts ORDER BY created_at DESC LIMIT 5")->fetchAll();

// Fetch main list
$posts = $pdo->query("SELECT * FROM blog_posts ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog & Insights | Ibrahim Ngugi Gatimu</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --primary: #0F172A;
            --accent: #B89441;
            --bg: #FFFFFF;
            --text-main: #1E293B;
            --text-muted: #64748B;
            --border: #E2E8F0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #F8FAFC;
            color: var(--text-main);
            line-height: 1.6;
        }

        /* Nav - Standard Professional */
        .nav {
            background: #FFFFFF;
            border-bottom: 1px solid var(--border);
            padding: 1.25rem 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav-logo {
            font-weight: 800;
            font-size: 1.25rem;
            color: var(--primary);
            text-decoration: none;
            letter-spacing: -0.5px;
        }

        .nav-links {
            display: flex;
            gap: 2.5rem;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--primary);
            font-size: 0.9rem;
            font-weight: 600;
        }

        .nav-links a:hover {
            color: var(--accent);
        }

        /* Layout */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 3rem 40px;
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 60px;
        }

        .page-header {
            background: #FFFFFF;
            border-bottom: 1px solid var(--border);
            padding: 4rem 40px;
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
        }

        h1 {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .header-desc {
            color: var(--text-muted);
            font-size: 1.1rem;
        }

        /* Blog Posts */
        .post-entry {
            background: #FFFFFF;
            border: 1px solid var(--border);
            margin-bottom: 3rem;
            transition: transform 0.2s;
        }

        .post-img {
            width: 100%;
            aspect-ratio: 21/9;
            object-fit: cover;
            background: #F1F5F9;
            border-bottom: 1px solid var(--border);
        }

        .post-content {
            padding: 2.5rem;
        }

        .post-meta {
            font-size: 0.85rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 1rem;
            display: flex;
            gap: 1rem;
        }

        .post-title {
            font-size: 1.85rem;
            margin-bottom: 1.25rem;
            color: var(--primary);
            text-decoration: none;
            display: block;
            line-height: 1.3;
        }

        .post-title:hover {
            color: var(--accent);
        }

        .post-excerpt {
            color: var(--text-muted);
            font-size: 1.05rem;
            margin-bottom: 2rem;
        }

        .read-more {
            font-weight: 700;
            color: var(--primary);
            text-decoration: none;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .read-more:hover {
            text-decoration: underline;
        }

        /* Sidebar */
        .sidebar-section {
            margin-bottom: 3rem;
        }

        .sidebar-title {
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--primary);
            border-bottom: 2px solid var(--primary);
            padding-bottom: 0.75rem;
            margin-bottom: 1.5rem;
            font-weight: 800;
        }

        .sidebar-list {
            list-style: none;
        }

        .sidebar-item {
            margin-bottom: 1.25rem;
        }

        .sidebar-link {
            text-decoration: none;
            color: var(--primary);
            font-weight: 600;
            font-size: 0.95rem;
            display: block;
            line-height: 1.4;
        }

        .sidebar-link:hover {
            color: var(--accent);
        }

        .sidebar-date {
            font-size: 0.75rem;
            color: var(--text-muted);
            margin-top: 0.25rem;
            display: block;
        }

        footer {
            background: #FFFFFF;
            border-top: 1px solid var(--border);
            padding: 4rem 40px;
            text-align: center;
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        @media (max-width: 1024px) {
            .container {
                grid-template-columns: 1fr;
            }

            .nav {
                padding: 1.25rem 30px;
            }
        }
    </style>
</head>

<body>

    <nav class="nav">
        <a href="index.php" class="nav-logo">IBRAHIM.</a>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="index.php#about">About</a></li>
            <li><a href="index.php#work">Portfolio</a></li>
            <li><a href="blog.php" style="color: var(--accent);">Blog</a></li>
        </ul>
    </nav>

    <header class="page-header">
        <div class="header-content">
            <h1>Insights & Articles</h1>
            <p class="header-desc">Leadership, Mediation, and Entrepreneurship in Modern Africa.</p>
        </div>
    </header>

    <div class="container">
        <!-- Main Blog List -->
        <main>
            <?php foreach ($posts as $post): ?>
                <article class="post-entry">
                    <?php if ($post['image_url']): ?>
                        <img src="<?php echo htmlspecialchars($post['image_url']); ?>" alt="" class="post-img">
                    <?php endif; ?>
                    <div class="post-content">
                        <div class="post-meta">
                            <span><?php echo date('M d, Y', strtotime($post['created_at'])); ?></span>
                            <span>•</span>
                            <span><?php echo htmlspecialchars($post['category']); ?></span>
                        </div>
                        <a href="post.php?slug=<?php echo $post['slug']; ?>"
                            class="post-title"><?php echo htmlspecialchars($post['title']); ?></a>
                        <p class="post-excerpt"><?php echo htmlspecialchars($post['excerpt']); ?></p>
                        <a href="post.php?slug=<?php echo $post['slug']; ?>" class="read-more">Continue Reading <i
                                data-lucide="arrow-right" size="16"></i></a>
                    </div>
                </article>
            <?php endforeach; ?>
        </main>

        <!-- Professional Sidebar -->
        <aside>
            <div class="sidebar-section">
                <h3 class="sidebar-title">Recent Posts</h3>
                <ul class="sidebar-list">
                    <?php foreach ($all_posts as $recent): ?>
                        <li class="sidebar-item">
                            <a href="post.php?slug=<?php echo $recent['slug']; ?>"
                                class="sidebar-link"><?php echo htmlspecialchars($recent['title']); ?></a>
                            <span
                                class="sidebar-date"><?php echo date('M d, Y', strtotime($recent['created_at'])); ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="sidebar-section">
                <h3 class="sidebar-title">About the Blog</h3>
                <p style="font-size: 0.95rem; color: var(--text-muted);">A platform dedicated to exploring the
                    unshakeable values required for sustainable transformation in African leadership and enterprise.</p>
            </div>
        </aside>
    </div>

    <footer>
        <p>© <?php echo date('Y'); ?> Ibrahim Ngugi Gatimu. All rights reserved.</p>
    </footer>

    <script>lucide.createIcons();</script>
</body>

</html>