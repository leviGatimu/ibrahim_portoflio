<?php
require_once 'includes/config.php';
session_start();

// CSRF token for the contact form
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf = $_SESSION['csrf_token'];

// One-time flash from the contact handler (Post/Redirect/Get)
$flash = $_SESSION['contact_flash'] ?? null;
unset($_SESSION['contact_flash']);
$flashStatus = $flash['status'] ?? null;
$flashErrors = $flash['errors'] ?? [];
$old = $flash['old'] ?? [];

$settings = [];
foreach ($pdo->query("SELECT * FROM settings") as $row) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

$faqs = [];
try {
    $faqs = $pdo->query("SELECT * FROM faqs ORDER BY sort_order ASC, id ASC")->fetchAll();
} catch (PDOException $e) {
    $faqs = [];
}

$pageTitle = 'Contact — Ibrahim Ngugi Gatimu';
$pageDesc  = 'Available for leadership consulting, speaking engagements, and strategic partnerships.';
$activeNav = 'contact';

require 'includes/header.php';
?>

<header class="page-head">
    <div class="container">
        <p class="eyebrow fade-up">Connect</p>
        <h1 class="fade-up" style="--d:1">Let’s build <em>the future</em></h1>
        <p class="lead fade-up" style="--d:2">Available for leadership consulting, speaking engagements, and strategic partnerships.</p>
    </div>
</header>

<section class="band band--dark on-dark" id="contact-form">
    <div class="container contact">
        <div data-reveal>
            <h2 style="font-size:clamp(1.5rem,2.4vw,1.9rem);">Direct lines</h2>
            <div class="contact__rows">
                <?php if (!empty($settings['contact_email'])): ?>
                    <div class="contact__row">
                        <span>Email</span>
                        <a href="mailto:<?php echo htmlspecialchars($settings['contact_email']); ?>"><?php echo htmlspecialchars($settings['contact_email']); ?></a>
                    </div>
                <?php endif; ?>
                <?php if (!empty($settings['contact_location'])): ?>
                    <div class="contact__row">
                        <span>Location</span>
                        <p><?php echo htmlspecialchars($settings['contact_location']); ?></p>
                    </div>
                <?php endif; ?>
                <?php if (!empty($settings['contact_web'])): ?>
                    <div class="contact__row">
                        <span>Web</span>
                        <a href="https://<?php echo htmlspecialchars($settings['contact_web']); ?>" target="_blank" rel="noopener noreferrer"><?php echo htmlspecialchars($settings['contact_web']); ?></a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div data-reveal style="--i:1">
            <?php if ($flashStatus === 'ok'): ?>
                <div class="form-alert form-alert--success" role="status">
                    Thank you — your message has been received. Ibrahim will be in touch shortly.
                </div>
            <?php elseif ($flashStatus === 'error' && !empty($flashErrors['general'])): ?>
                <div class="form-alert form-alert--error" role="alert">
                    <?php echo htmlspecialchars($flashErrors['general']); ?>
                </div>
            <?php endif; ?>

            <form class="contact-form" action="contact_submit.php" method="post" novalidate>
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>">
                <div class="hp-field" aria-hidden="true">
                    <label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>

                <div class="form-row">
                    <div class="form-field">
                        <label for="cf-name">Name</label>
                        <input type="text" id="cf-name" name="name" required maxlength="120"
                               value="<?php echo htmlspecialchars($old['name'] ?? ''); ?>"
                               <?php echo isset($flashErrors['name']) ? 'aria-invalid="true"' : ''; ?>>
                        <?php if (isset($flashErrors['name'])): ?>
                            <span class="form-error"><?php echo htmlspecialchars($flashErrors['name']); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="form-field">
                        <label for="cf-email">Email</label>
                        <input type="email" id="cf-email" name="email" required maxlength="180"
                               value="<?php echo htmlspecialchars($old['email'] ?? ''); ?>"
                               <?php echo isset($flashErrors['email']) ? 'aria-invalid="true"' : ''; ?>>
                        <?php if (isset($flashErrors['email'])): ?>
                            <span class="form-error"><?php echo htmlspecialchars($flashErrors['email']); ?></span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="form-field">
                    <label for="cf-intent">What is this about?</label>
                    <select id="cf-intent" name="intent" required
                            <?php echo isset($flashErrors['intent']) ? 'aria-invalid="true"' : ''; ?>>
                        <?php
                        $intents = ['Consulting', 'Speaking', 'Partnership', 'Other'];
                        $sel = $old['intent'] ?? '';
                        ?>
                        <option value="" disabled <?php echo $sel === '' ? 'selected' : ''; ?>>Select an option…</option>
                        <?php foreach ($intents as $opt): ?>
                            <option value="<?php echo $opt; ?>" <?php echo $sel === $opt ? 'selected' : ''; ?>><?php echo $opt; ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($flashErrors['intent'])): ?>
                        <span class="form-error"><?php echo htmlspecialchars($flashErrors['intent']); ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-field">
                    <label for="cf-message">Message</label>
                    <textarea id="cf-message" name="message" rows="5" required maxlength="5000"
                              <?php echo isset($flashErrors['message']) ? 'aria-invalid="true"' : ''; ?>><?php echo htmlspecialchars($old['message'] ?? ''); ?></textarea>
                    <?php if (isset($flashErrors['message'])): ?>
                        <span class="form-error"><?php echo htmlspecialchars($flashErrors['message']); ?></span>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn--on-dark">Send Message</button>
            </form>
        </div>
    </div>
</section>

<?php if (!empty($faqs)): ?>
<section class="band">
    <div class="container">
        <div class="sec-head sec-head--center" data-reveal>
            <p class="eyebrow" style="justify-content:center;">FAQ</p>
            <h2 class="sec-title">Common <em>questions</em></h2>
        </div>
        <div class="faq">
            <?php foreach ($faqs as $i => $f): ?>
                <div class="faq__item<?php echo $i === 0 ? ' is-open' : ''; ?>" data-reveal>
                    <button class="faq__q" aria-expanded="<?php echo $i === 0 ? 'true' : 'false'; ?>">
                        <span class="faq__t"><?php echo htmlspecialchars($f['question']); ?></span>
                        <span class="x" aria-hidden="true"></span>
                    </button>
                    <div class="faq__a">
                        <div><p><?php echo htmlspecialchars($f['answer']); ?></p></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php require 'includes/footer.php'; ?>
