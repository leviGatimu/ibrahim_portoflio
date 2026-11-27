<?php
require_once __DIR__ . '/includes/admin-auth.php';

/**
 * Editable settings, grouped for the form below.
 * This list is also the save whitelist — only these keys can be written,
 * so a crafted POST cannot inject arbitrary rows into the settings table.
 *   key => [label, type, placeholder, hint]
 */
$settingGroups = [
    'Hero' => [
        'hero_title'    => ['Name / headline', 'text', '', ''],
        'hero_badge'    => ['Eyebrow label', 'text', 'e.g. Visionary Leader & Author', 'Small line above the name.'],
        'hero_subtitle' => ['Introduction', 'textarea', '', 'The short paragraph under the name.'],
    ],
    'About' => [
        'about_title' => ['Section title', 'text', '', ''],
        'about_p1'    => ['Opening paragraph', 'textarea', '', 'Shown on both the home and About pages.'],
        'about_p2'    => ['Second paragraph', 'textarea', '', 'Shown on the About page only.'],
    ],
    'Book one' => [
        'book1_title'       => ['Title', 'text', '', ''],
        'book1_tagline'     => ['Tagline', 'text', '', ''],
        'book1_description' => ['Description', 'textarea', '', ''],
        'book1_buy_link'    => ['Purchase link', 'url', 'https://amazon.com/…', ''],
    ],
    'Book two' => [
        'book2_title'         => ['Title', 'text', '', ''],
        'book2_tagline'       => ['Tagline', 'text', '', ''],
        'book2_description'   => ['Description', 'textarea', '', ''],
        'book2_external_link' => ['External site', 'url', 'https://zibrahcode.com', ''],
    ],
    'Flagship program' => [
        'program_title'       => ['Program title', 'text', '', ''],
        'program_description' => ['Program description', 'textarea', '', 'Shown on the Ventures page.'],
    ],
    'Contact' => [
        'contact_email'    => ['Email address', 'email', '', 'Contact form notifications are sent here.'],
        'contact_phone'    => ['Phone number', 'text', '+250 …', 'Optional — appears in the footer when filled.'],
        'contact_location' => ['Location', 'text', 'Kigali, Rwanda', ''],
        'contact_web'      => ['Website', 'text', 'sowiseafrica.org', 'Without https:// — it is added automatically.'],
    ],
    'Social & footer' => [
        'social_linkedin'  => ['LinkedIn URL', 'url', 'https://linkedin.com/in/…', 'Optional — appears in the footer when filled.'],
        'social_instagram' => ['Instagram URL', 'url', 'https://instagram.com/…', 'Optional — appears in the footer when filled.'],
        'footer_text'      => ['Footer statement', 'textarea', '', 'The sentence under the name in the site footer.'],
    ],
];

// Flatten to a whitelist of allowed keys
$allowed = [];
foreach ($settingGroups as $fields) {
    foreach ($fields as $key => $meta) {
        $allowed[] = $key;
    }
}

$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $saved = 0;
    foreach ($_POST as $key => $value) {
        if (in_array($key, $allowed, true) && is_string($value)) {
            setSetting($key, trim($value));
            $saved++;
        }
    }
    $success = "Saved — $saved field" . ($saved === 1 ? '' : 's') . " updated.";
}

$settings = [];
foreach ($pdo->query("SELECT * FROM settings") as $row) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

$adminPage  = 'settings';
$adminTitle = 'Site Settings';
$adminSub   = 'Text content used across the public pages';
$adminActions = '<a href="../index.php" target="_blank" rel="noopener" class="linkbtn"><i data-lucide="external-link"></i> Preview site</a>';
require_once __DIR__ . '/includes/admin-header.php';
?>

<div class="card" style="max-width: 780px;">
    <?php if ($success): ?>
        <div class="alert alert--ok" role="status">
            <i data-lucide="check-circle"></i>
            <span><?php echo htmlspecialchars($success); ?></span>
        </div>
    <?php endif; ?>

    <form method="POST">
        <?php foreach ($settingGroups as $groupName => $fields): ?>
            <div class="fieldset">
                <p class="fieldset__legend"><?php echo htmlspecialchars($groupName); ?></p>
                <?php foreach ($fields as $key => [$label, $type, $placeholder, $hint]): ?>
                    <div class="field">
                        <label for="s-<?php echo $key; ?>"><?php echo htmlspecialchars($label); ?></label>
                        <?php if ($type === 'textarea'): ?>
                            <textarea id="s-<?php echo $key; ?>" name="<?php echo $key; ?>" rows="4"><?php echo htmlspecialchars($settings[$key] ?? ''); ?></textarea>
                        <?php else: ?>
                            <input type="<?php echo $type; ?>" id="s-<?php echo $key; ?>" name="<?php echo $key; ?>"
                                   <?php if ($placeholder): ?>placeholder="<?php echo htmlspecialchars($placeholder); ?>"<?php endif; ?>
                                   value="<?php echo htmlspecialchars($settings[$key] ?? ''); ?>">
                        <?php endif; ?>
                        <?php if ($hint): ?><p class="hint"><?php echo htmlspecialchars($hint); ?></p><?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>

        <button type="submit" class="btn">Save all changes</button>
    </form>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
