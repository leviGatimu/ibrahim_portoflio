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

$pageTitle = $post['title'] . ' — Ibrahim Ngugi Gatimu';
$pageDesc  = $post['excerpt'] ?: 'An essay by Ibrahim Ngugi Gatimu.';
$activeNav = 'journal';

require 'includes/header.php';
?>

<article>
    <header class="page-head article-head">
        <div class="container">
            <?php if (!empty($post['category'])): ?>
                <p class="eyebrow fade-up" style="justify-content:center;"><?php echo htmlspecialchars($post['category']); ?></p>
            <?php endif; ?>
            <h1 class="fade-up" style="--d:1"><?php echo htmlspecialchars($post['title']); ?></h1>
            <div class="article-head__meta fade-up" style="--d:2">
                <span><?php echo date('F j, Y', strtotime($post['created_at'])); ?></span>
                <span>By <?php echo htmlspecialchars($post['author']); ?></span>
            </div>
        </div>
    </header>

    <div class="container--prose">
        <div class="article-body">
            <?php echo nl2br(htmlspecialchars($post['content'])); ?>
        </div>

        <footer class="article-foot">
            <a href="blog.php" class="text-link"><em>←</em> Back to the journal</a>
            <a href="contact.php" class="text-link">Get in touch <em>→</em></a>
        </footer>
    </div>
</article>

<?php require 'includes/footer.php'; ?>
