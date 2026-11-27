<?php
/**
 * Shared footer + scripts. Expects $settings (loaded by header.php).
 */
$footerEmail = $settings['contact_email'] ?? '';
?>
</main>

<footer class="site-footer">
    <div class="container footer-top">
        <div class="footer-brand">
            <span class="brand">Ibrahim <em>Ngugi</em> Gatimu</span>
            <p><?php echo htmlspecialchars($settings['footer_text'] ?? ''); ?></p>
        </div>
        <nav class="footer-col" aria-label="Footer">
            <h4>Explore</h4>
            <a href="about.php">About</a>
            <a href="journey.php">Journey</a>
            <a href="ventures.php">Ventures</a>
            <a href="books.php">Books</a>
            <a href="blog.php">Journal</a>
             <a href="admin/login.php">Admin</a>
        </nav>
        <div class="footer-col">
            <h4>Connect</h4>
            <a href="contact.php">Contact</a>
            <?php if ($footerEmail): ?>
                <a href="mailto:<?php echo htmlspecialchars($footerEmail); ?>"><?php echo htmlspecialchars($footerEmail); ?></a>
            <?php endif; ?>
            <?php if (!empty($settings['contact_phone'])): ?>
                <span><?php echo htmlspecialchars($settings['contact_phone']); ?></span>
            <?php endif; ?>
            <?php if (!empty($settings['contact_web'])): ?>
                <a href="https://<?php echo htmlspecialchars($settings['contact_web']); ?>" target="_blank" rel="noopener noreferrer"><?php echo htmlspecialchars($settings['contact_web']); ?></a>
            <?php endif; ?>
            <?php if (!empty($settings['social_linkedin'])): ?>
                <a href="<?php echo htmlspecialchars($settings['social_linkedin']); ?>" target="_blank" rel="noopener noreferrer">LinkedIn</a>
            <?php endif; ?>
            <?php if (!empty($settings['social_instagram'])): ?>
                <a href="<?php echo htmlspecialchars($settings['social_instagram']); ?>" target="_blank" rel="noopener noreferrer">Instagram</a>
            <?php endif; ?>
        </div>
        <div class="footer-col">
            <h4>Based in</h4>
            <span><?php echo htmlspecialchars($settings['contact_location'] ?? 'Kigali, Rwanda'); ?></span>
            <span>Working across East &amp; Central Africa</span>
        </div>
    </div>
    <div class="container footer-bar">
        <span>© <?php echo date('Y'); ?> Ibrahim Ngugi Gatimu</span>
        <span class="footer-bar__motto">Nobody is born a failure.</span>
        <a href="#" class="footer-bar__top" data-to-top>Back to top ↑</a>
    </div>
</footer>

<script src="assets/js/main.js?v=7" defer></script>
</body>
</html>
