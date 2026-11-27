<?php
require_once __DIR__ . '/includes/config.php';
http_response_code(404);

$pageTitle = 'Page not found — Ibrahim Ngugi Gatimu';
$pageDesc  = 'The page you are looking for does not exist.';
$headExtra = '<meta name="robots" content="noindex">';

require __DIR__ . '/includes/header.php';
?>

<section class="page-head">
    <div class="container" style="text-align:center;">
        <p class="eyebrow fade-up" style="justify-content:center;">Error 404</p>
        <h1 class="fade-up" style="--d:1; margin-inline:auto;">This page could not be found</h1>
        <p class="lead fade-up" style="--d:2; margin-inline:auto;">The address may have been mistyped, or the page may have moved.</p>
        <div class="page-head__actions fade-up" style="--d:3; justify-content:center;">
            <a href="index.php" class="btn">Back to Home</a>
            <a href="contact.php" class="text-link">Contact <em>→</em></a>
        </div>
    </div>
</section>

<section class="band band--line" style="padding-block: clamp(40px, 5vw, 64px); margin-top: clamp(40px, 6vw, 80px);">
    <div class="container">
        <div class="sec-head" style="margin-bottom: 32px;">
            <p class="eyebrow">Perhaps you were looking for</p>
        </div>
        <nav style="display: flex; gap: 28px; flex-wrap: wrap;" aria-label="Suggestions">
            <a href="about.php" class="text-link">About</a>
            <a href="journey.php" class="text-link">Journey</a>
            <a href="ventures.php" class="text-link">Ventures</a>
            <a href="books.php" class="text-link">Books</a>
            <a href="blog.php" class="text-link">Journal</a>
        </nav>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
