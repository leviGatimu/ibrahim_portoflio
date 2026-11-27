<?php
require_once 'includes/config.php';

// Fetch all settings
$settings = [];
$stmt = $pdo->query("SELECT * FROM settings");
while ($row = $stmt->fetch()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

// Fetch Work Items
$works = $pdo->query("SELECT * FROM work_items ORDER BY sort_order ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($settings['hero_title'] ?? 'Ibrahim Ngugi Gatimu'); ?> | Author • Entrepreneur •
        Leader</title>
    <meta name="description"
        content="Transforming Africa through values-based leadership, youth empowerment, and entrepreneurial excellence.">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #0F172A;
            --accent: #B89441;
            --bg: #FFFFFF;
            --white: #FFFFFF;
            --text-main: #1E293B;
            --text-muted: #64748B;
            --border: #E2E8F0;
            --serif: 'Georgia', serif;
            --sans: 'Inter', sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: var(--sans);
            background: var(--bg);
            color: var(--text-main);
            overflow-x: hidden;
            line-height: 1.5;
        }

        h1,
        h2,
        h3,
        h4,
        h5 {
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        /* Navigation */
        .nav {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 24px 60px;
            transition: all 0.3s ease;
            background: transparent;
        }

        .nav.scrolled {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 16px 60px;
            border-bottom: 1px solid var(--border);
        }

        .nav-logo {
            font-weight: 800;
            font-size: 1.2rem;
            color: var(--primary);
            text-decoration: none;
            letter-spacing: -1px;
        }

        .nav-links {
            display: flex;
            gap: 32px;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--primary);
            font-size: 0.85rem;
            font-weight: 600;
            transition: color 0.3s;
        }

        .nav-links a:hover {
            color: var(--accent);
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            background: #F8FAFC;
            padding-top: 80px;
        }

        .hero-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 40px;
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: center;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 32px;
        }

        .hero-badge .line {
            width: 32px;
            height: 1px;
            background: var(--accent);
        }

        .hero-badge span {
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--accent);
        }

        .hero h1 {
            font-size: clamp(3rem, 6vw, 5rem);
            line-height: 1.1;
            color: var(--primary);
            margin-bottom: 24px;
        }

        .hero h1 span.accent {
            color: var(--accent);
        }

        .hero-subtitle {
            font-size: 1.2rem;
            color: var(--text-muted);
            line-height: 1.6;
            margin-bottom: 40px;
            max-width: 500px;
        }

        .hero-cta {
            display: flex;
            gap: 16px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 14px 28px;
            font-size: 0.9rem;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.2s ease;
            border-radius: 4px;
        }

        .btn-primary {
            background: var(--primary);
            color: var(--white);
        }

        .btn-primary:hover {
            background: #1e293b;
            transform: translateY(-2px);
        }

        .btn-outline {
            border: 1px solid var(--primary);
            color: var(--primary);
        }

        .btn-outline:hover {
            background: var(--primary);
            color: var(--white);
        }

        .hero-image {
            position: relative;
        }

        .hero-photo {
            width: 100%;
            border-radius: 8px;
            box-shadow: 20px 20px 0 var(--border);
        }

        /* Stats */
        .stats {
            padding: 80px 40px;
            background: var(--white);
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            max-width: 1200px;
            margin: -60px auto 0;
            position: relative;
            z-index: 10;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.05);
            border-radius: 8px;
        }

        .stat {
            text-align: center;
            border-right: 1px solid var(--border);
        }

        .stat:last-child {
            border-right: none;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 8px;
        }

        .stat-label {
            font-size: 0.75rem;
            color: var(--text-muted);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        /* Sections */
        .section {
            padding: 120px 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-header {
            margin-bottom: 60px;
        }

        .section-label {
            display: inline-block;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 16px;
        }

        .section-title {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 24px;
        }

        .section-desc {
            font-size: 1.1rem;
            color: var(--text-muted);
            max-width: 700px;
        }

        /* About */
        .about-content-centered {
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
        }

        .about-content-centered p {
            font-size: 1.2rem;
            color: var(--text-muted);
            margin-bottom: 32px;
            line-height: 1.8;
        }

        .about-credentials-centered {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin-top: 60px;
        }

        .credential {
            padding: 20px;
            background: #F8FAFC;
            border-radius: 4px;
        }

        .credential h4 {
            font-size: 0.8rem;
            color: var(--primary);
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .credential p {
            font-size: 0.95rem;
            margin: 0;
        }

        /* Work Section */
        .work-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
        }

        .work-card {
            text-decoration: none;
            display: flex;
            flex-direction: column;
            background: #FFFFFF;
            border: 1px solid var(--border);
            padding: 40px;
            transition: all 0.3s ease;
            border-radius: 4px;
            height: 100%;
        }

        .work-card:hover {
            border-color: var(--primary);
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
        }

        .work-icon {
            width: 56px;
            height: 56px;
            background: #F1F5F9;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 24px;
            color: var(--primary);
            border-radius: 4px;
        }

        .work-category {
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--accent);
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .work-title {
            font-size: 1.5rem;
            color: var(--primary);
            margin-bottom: 16px;
        }

        .work-desc {
            font-size: 0.95rem;
            color: var(--text-muted);
            line-height: 1.6;
            margin-bottom: 24px;
        }

        .work-link {
            margin-top: auto;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--primary);
        }

        /* Quote */
        .quote-section {
            background: var(--primary);
            color: var(--white);
            padding: 120px 40px;
            text-align: center;
        }

        .quote-text {
            font-size: 2.4rem;
            font-family: var(--serif);
            font-style: italic;
            max-width: 900px;
            margin: 0 auto 32px;
            line-height: 1.4;
        }

        /* Contact */
        .contact-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 40px;
        }

        .contact-item {
            text-align: center;
            padding: 40px;
            background: #F8FAFC;
            border-radius: 4px;
            transition: transform 0.3s ease;
        }

        .contact-item:hover {
            transform: translateY(-5px);
        }

        .contact-item h4 {
            margin: 16px 0 8px;
        }

        .contact-item a {
            color: var(--text-muted);
            text-decoration: none;
        }

        /* Footer */
        .footer {
            padding: 80px 40px 40px;
            border-top: 1px solid var(--border);
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 60px;
            max-width: 1200px;
            margin: 0 auto 60px;
        }

        .footer-col h4 {
            font-size: 0.9rem;
            text-transform: uppercase;
            margin-bottom: 24px;
        }

        .footer-col ul {
            list-style: none;
        }

        .footer-col li {
            margin-bottom: 12px;
        }

        .footer-col a {
            text-decoration: none;
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .footer-bottom {
            max-width: 1200px;
            margin: 0 auto;
            padding-top: 40px;
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        /* Animations */
        .reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        @media (max-width: 1024px) {

            .hero-content,
            .work-grid,
            .contact-grid {
                grid-template-columns: 1fr;
            }

            .stats {
                grid-template-columns: repeat(2, 1fr);
                margin-top: 40px;
            }

            .footer-grid {
                grid-template-columns: 1fr 1fr;
            }

            .about-credentials-centered {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .nav {
                padding: 20px 30px;
            }

            .nav-links {
                display: none;
            }

            .stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body x-data="{ scrolled: false }" @scroll.window="scrolled = (window.pageYOffset > 50)">

    <!-- Navigation -->
    <nav class="nav" :class="scrolled ? 'scrolled' : ''">
        <a href="index.php" class="nav-logo">IBRAHIM.</a>
        <ul class="nav-links">
            <li><a href="#about">About</a></li>
            <li><a href="#work">My Work</a></li>
            <li><a href="blog.php">Blog</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <div class="hero-text">
                <div class="hero-badge">
                    <div class="line"></div>
                    <span><?php echo htmlspecialchars($settings['hero_badge'] ?? 'Visionary Leader & Author'); ?></span>
                </div>
                <h1><?php echo nl2br(htmlspecialchars($settings['hero_title'] ?? 'Ibrahim Ngugi Gatimu')); ?></h1>
                <p class="hero-subtitle">
                    <?php echo htmlspecialchars($settings['hero_subtitle'] ?? 'Transforming Africa through values-based leadership...'); ?>
                </p>
                <div class="hero-cta">
                    <a href="#about" class="btn btn-primary">Discover Mission</a>
                    <a href="#work" class="btn btn-outline">View Portfolio</a>
                </div>
            </div>
            <div class="hero-image">
                <img src="assets/auther.jpeg" alt="Ibrahim Ngugi Gatimu" class="hero-photo">
            </div>
        </div>
    </section>

    <!-- Stats -->
    <section class="stats">
        <div class="stat">
            <div class="stat-number">20+</div>
            <div class="stat-label">Years of Impact</div>
        </div>
        <div class="stat">
            <div class="stat-number">3</div>
            <div class="stat-label">Ventures Founded</div>
        </div>
        <div class="stat">
            <div class="stat-number">10K+</div>
            <div class="stat-label">Leaders Trained</div>
        </div>
        <div class="stat">
            <div class="stat-number">5+</div>
            <div class="stat-label">Nations Reached</div>
        </div>
    </section>

    <!-- About Section -->
    <section class="section" id="about">
        <div class="about-content-centered reveal">
            <div class="section-label">Biography</div>
            <h2 class="section-title">
                <?php echo htmlspecialchars($settings['about_title'] ?? 'A Legacy of Principled Leadership'); ?>
            </h2>
            <p><?php echo nl2br(htmlspecialchars($settings['about_p1'] ?? '')); ?></p>
            <p><?php echo nl2br(htmlspecialchars($settings['about_p2'] ?? '')); ?></p>

            <div class="about-credentials-centered">
                <div class="credential">
                    <h4>Expertise</h4>
                    <p>Governance, Finance &<br>Values-Based Leadership</p>
                </div>
                <!-- <div class="credential">
                    <h4>Certification</h4>
                    <p>ICPAK & ICPAR<br>Certified Professional</p>
                </div> -->
                <div class="credential">
                    <h4>Audit & Investigation</h4>
                    <p>Independent certification and quality assurance that ensures financial transparency and builds
                        stakeholder
                        trust. </p>
                </div>
                <div class="credential">
                    <h4>Facilitation & Training</h4>
                    <p>Transforming Africa<br>Through Empowerment</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Work Section -->
    <section class="section" id="work">
        <div class="section-header reveal">
            <div class="section-label">Portfolio</div>
            <h2 class="section-title">My Work</h2>
            <p class="section-desc">A collection of organizations and projects driving the transformation of African
                leadership.</p>
        </div>

        <div class="work-grid">
            <?php foreach ($works as $item): ?>
                <a href="<?php echo htmlspecialchars($item['link']); ?>" target="_blank" class="work-card reveal">
                    <div class="work-icon"><i data-lucide="<?php echo htmlspecialchars($item['icon']); ?>"></i></div>
                    <span class="work-category"><?php echo htmlspecialchars($item['category']); ?></span>
                    <h3 class="work-title"><?php echo htmlspecialchars($item['title']); ?></h3>
                    <p class="work-desc"><?php echo htmlspecialchars($item['description']); ?></p>
                    <div class="work-link">
                        <span>Explore</span>
                        <i data-lucide="arrow-right" size="16"></i>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Quote -->
    <section class="quote-section">
        <div class="reveal">
            <p class="quote-text">"Education is the most powerful weapon which you can use to change the world."</p>
            <div
                style="font-size: 0.9rem; font-weight: 700; letter-spacing: 0.3em; text-transform: uppercase; color: var(--accent);">
                Nelson Mandela</div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="section" id="contact">
        <div class="section-header reveal">
            <div class="section-label">Connect</div>
            <h2 class="section-title">Let's Build the Future</h2>
            <p class="section-desc">Available for leadership consulting, speaking engagements, and strategic
                partnerships.</p>
        </div>

        <div class="contact-grid">
            <div class="contact-item reveal">
                <i data-lucide="mail"></i>
                <h4>Email</h4>
                <p><a
                        href="mailto:<?php echo htmlspecialchars($settings['contact_email'] ?? ''); ?>"><?php echo htmlspecialchars($settings['contact_email'] ?? ''); ?></a>
                </p>
            </div>
            <div class="contact-item reveal">
                <i data-lucide="map-pin"></i>
                <h4>Location</h4>
                <p><?php echo htmlspecialchars($settings['contact_location'] ?? ''); ?></p>
            </div>
            <div class="contact-item reveal">
                <i data-lucide="share-2"></i>
                <h4>Web</h4>
                <p><a href="https://<?php echo htmlspecialchars($settings['contact_web'] ?? ''); ?>"
                        target="_blank"><?php echo htmlspecialchars($settings['contact_web'] ?? ''); ?></a></p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-grid">
            <div class="footer-brand">
                <h3 style="margin-bottom: 16px;">Ibrahim Ngugi Gatimu</h3>
                <p style="color: var(--text-muted);"><?php echo htmlspecialchars($settings['footer_text'] ?? ''); ?></p>
            </div>
            <div class="footer-col">
                <h4>Navigation</h4>
                <ul>
                    <li><a href="#about">About</a></li>
                    <li><a href="#work">My Work</a></li>
                    <li><a href="blog.php">Blog</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Connect</h4>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 12px;"><a
                            href="mailto:<?php echo htmlspecialchars($settings['contact_email'] ?? ''); ?>"
                            style="text-decoration: none; color: var(--text-muted); font-size: 0.95rem;"><?php echo htmlspecialchars($settings['contact_email'] ?? ''); ?></a>
                    </li>
                    <?php if (!empty($settings['contact_phone'])): ?>
                        <li style="margin-bottom: 12px; color: var(--text-muted); font-size: 0.95rem;">
                            <?php echo htmlspecialchars($settings['contact_phone']); ?>
                        </li>
                    <?php endif; ?>
                    <li style="display: flex; gap: 16px; margin-top: 20px;">
                        <?php if (!empty($settings['social_linkedin'])): ?>
                            <a href="<?php echo htmlspecialchars($settings['social_linkedin']); ?>" target="_blank"
                                style="color: var(--primary);"><i data-lucide="linkedin" size="20"></i></a>
                        <?php endif; ?>
                        <?php if (!empty($settings['social_instagram'])): ?>
                            <a href="<?php echo htmlspecialchars($settings['social_instagram']); ?>" target="_blank"
                                style="color: var(--primary);"><i data-lucide="instagram" size="20"></i></a>
                        <?php endif; ?>
                    </li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Admin</h4>
                <ul>
                    <li><a href="admin/login.php">Admin Login</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© <?php echo date('Y'); ?> Ibrahim Ngugi Gatimu.</p>
            <p>Visionary Leadership.</p>
        </div>
    </footer>

    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) entry.target.classList.add('visible');
                });
            }, { threshold: 0.1 });
            document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
        });
    </script>
</body>

</html>