<?php
require_once 'includes/config.php';

$timeline = [];
try {
    $timeline = $pdo->query("SELECT * FROM timeline_items ORDER BY sort_order ASC, id ASC")->fetchAll();
} catch (PDOException $e) {
    $timeline = [];
}

// Hide internal editorial notes stored in timeline descriptions
$cleanNote = fn(?string $s): string => trim(preg_replace('/\[PLACEHOLDER[^\]]*\]/i', '', (string) $s));

$pageTitle = 'Journey — Ibrahim Ngugi Gatimu';
$pageDesc  = 'From academic distinction to founding organizations that shape African leadership — the milestones along the way.';
$activeNav = 'journey';

require 'includes/header.php';
?>

<header class="page-head">
    <div class="container">
        <p class="eyebrow fade-up">The Journey</p>
        <h1 class="fade-up" style="--d:1">Milestones <em>along the way</em></h1>
        <p class="lead fade-up" style="--d:2">From academic distinction to founding organizations that shape African leadership.</p>
    </div>
</header>

<section class="band band--line" style="padding-top: clamp(48px, 6vw, 80px);">
    <div class="container">
        <?php if (empty($timeline)): ?>
            <div class="journal-empty" data-reveal>
                <h2>Milestones <em>coming soon</em></h2>
                <p>This chapter is being written. In the meantime, explore what Ibrahim has built.</p>
                <a href="ventures.php" class="text-link">Explore the ventures <em>→</em></a>
            </div>
        <?php else: ?>
            <div class="timeline">
                <?php foreach ($timeline as $t): ?>
                    <div class="timeline__row" data-reveal>
                        <span class="timeline__year"><?php echo htmlspecialchars($t['year_label']); ?></span>
                        <div class="timeline__body">
                            <h3><?php echo str_replace('™', '<sup class="tm">™</sup>', htmlspecialchars($t['title'])); ?></h3>
                            <?php $desc = $cleanNote($t['description'] ?? ''); if ($desc !== ''): ?>
                                <p><?php echo htmlspecialchars($desc); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="pullquote band--line" style="margin-top: var(--sec-pad);">
    <div class="container" data-reveal>
        <blockquote>“Nobody is born <em>a failure.</em>”</blockquote>
        <cite>Ibrahim Ngugi Gatimu — Core Philosophy</cite>
    </div>
</section>

<section class="closing band--line">
    <div class="container" data-reveal>
        <h2>See what these milestones <em>became</em></h2>
        <p>The organizations and books that carry the work forward.</p>
        <div class="closing__actions">
            <a href="ventures.php" class="btn">Explore Ventures</a>
            <a href="books.php" class="text-link">Read the books <em>→</em></a>
        </div>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
