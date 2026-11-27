<?php
require_once 'includes/config.php';

$posts = $pdo->query("SELECT * FROM blog_posts ORDER BY created_at DESC")->fetchAll();

$pageTitle = 'Journal — Ibrahim Ngugi Gatimu';
$pageDesc  = 'Insights on leadership, mediation, and entrepreneurship in modern Africa by Ibrahim Ngugi Gatimu.';
$activeNav = 'journal';

require 'includes/header.php';
?>

<header class="page-head">
    <div class="container">
        <p class="eyebrow fade-up">Journal</p>
        <h1 class="fade-up" style="--d:1">Insights &amp; <em>articles</em></h1>
        <p class="lead fade-up" style="--d:2">Leadership, mediation, and entrepreneurship in modern Africa.</p>
    </div>
</header>

<div class="container">
    <?php if (empty($posts)): ?>
        <div class="journal-empty" data-reveal>
            <h2>New essays <em>in progress</em></h2>
            <p>Ibrahim is preparing his first entries on values-based leadership and enterprise. In the meantime, his two books carry the full frameworks.</p>
            <a href="books.php" class="text-link">Explore the books <em>→</em></a>
        </div>
    <?php else: ?>
        <div class="journal">
            <?php foreach ($posts as $post): ?>
                <a href="post.php?slug=<?php echo urlencode($post['slug']); ?>" class="journal__row" data-reveal>
                    <span class="journal__meta">
                        <span><?php echo date('M d, Y', strtotime($post['created_at'])); ?></span>
                        <?php if (!empty($post['category'])): ?><span><?php echo htmlspecialchars($post['category']); ?></span><?php endif; ?>
                    </span>
                    <div>
                        <h2><?php echo htmlspecialchars($post['title']); ?></h2>
                        <?php if (!empty($post['excerpt'])): ?><p><?php echo htmlspecialchars($post['excerpt']); ?></p><?php endif; ?>
                    </div>
                    <span class="go" aria-hidden="true">→</span>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require 'includes/footer.php'; ?>
