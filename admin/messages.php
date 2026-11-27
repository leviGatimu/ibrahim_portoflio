<?php
require_once __DIR__ . '/includes/admin-auth.php';

// Delete
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM contact_messages WHERE id = ?")->execute([$_GET['delete']]);
    header("Location: messages.php");
    exit;
}

// Toggle read / unread
if (isset($_GET['read'])) {
    $pdo->prepare("UPDATE contact_messages SET is_read = 1 - is_read WHERE id = ?")->execute([$_GET['read']]);
    header("Location: messages.php");
    exit;
}

$messages = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC, id DESC")->fetchAll();
$unread = 0;
foreach ($messages as $m) {
    if (!$m['is_read']) $unread++;
}

$adminPage  = 'messages';
$adminTitle = 'Messages';
$adminSub   = count($messages) . ' total · ' . $unread . ' unread';
require_once __DIR__ . '/includes/admin-header.php';
?>

<?php if (empty($messages)): ?>
    <div class="empty">
        <i data-lucide="inbox"></i>
        <h3>No messages yet</h3>
        <p>Submissions from the site’s contact form will appear here, and a copy is emailed to the address in Site Settings.</p>
    </div>
<?php else: ?>
    <div style="max-width: 820px;">
        <?php foreach ($messages as $m): ?>
            <article class="msg <?php echo $m['is_read'] ? '' : 'is-unread'; ?>">
                <div class="msg__head">
                    <div>
                        <div class="msg__from">
                            <?php if (!$m['is_read']): ?><span class="dot" title="Unread"></span><?php endif; ?>
                            <?php echo htmlspecialchars($m['name']); ?>
                        </div>
                        <div class="msg__email"><?php echo htmlspecialchars($m['email']); ?></div>
                    </div>
                    <div class="msg__meta">
                        <span class="tag"><?php echo htmlspecialchars($m['intent']); ?></span>
                        <div class="msg__date"><?php echo date('M j, Y · H:i', strtotime($m['created_at'])); ?></div>
                    </div>
                </div>

                <div class="msg__body"><?php echo htmlspecialchars($m['message']); ?></div>

                <div class="msg__actions">
                    <a class="linkbtn" href="mailto:<?php echo htmlspecialchars($m['email']); ?>?subject=Re:%20<?php echo rawurlencode($m['intent']); ?>">
                        <i data-lucide="reply"></i> Reply
                    </a>
                    <a class="linkbtn" href="messages.php?read=<?php echo $m['id']; ?>">
                        <i data-lucide="<?php echo $m['is_read'] ? 'mail' : 'check'; ?>"></i>
                        <?php echo $m['is_read'] ? 'Mark unread' : 'Mark read'; ?>
                    </a>
                    <a class="linkbtn linkbtn--danger" href="messages.php?delete=<?php echo $m['id']; ?>"
                       onclick="return confirm('Delete this message? This cannot be undone.')">
                        <i data-lucide="trash-2"></i> Delete
                    </a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
