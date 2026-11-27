<?php
require_once __DIR__ . '/includes/admin-auth.php';

// Handle Delete
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM testimonials WHERE id = ?")->execute([$_GET['delete']]);
    header("Location: manage_testimonials.php");
    exit;
}

// Handle Publish toggle
if (isset($_GET['toggle'])) {
    $pdo->prepare("UPDATE testimonials SET is_published = 1 - is_published WHERE id = ?")->execute([$_GET['toggle']]);
    header("Location: manage_testimonials.php");
    exit;
}

// Handle Add / Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name       = trim($_POST['name'] ?? '');
    $role       = trim($_POST['role'] ?? '');
    $quote      = trim($_POST['quote'] ?? '');
    $avatar     = trim($_POST['avatar'] ?? '');
    $sort_order = (int) ($_POST['sort_order'] ?? 0);
    $id         = $_POST['id'] ?? null;

    if ($name !== '' && $quote !== '') {
        if ($id) {
            $stmt = $pdo->prepare("UPDATE testimonials SET name=?, role=?, quote=?, avatar=?, sort_order=? WHERE id=?");
            $stmt->execute([$name, $role, $quote, $avatar, $sort_order, $id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO testimonials (name, role, quote, avatar, sort_order) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $role, $quote, $avatar, $sort_order]);
        }
    }
    header("Location: manage_testimonials.php");
    exit;
}

// Edit-load
$editing = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM testimonials WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editing = $stmt->fetch();
}

$testimonials = $pdo->query("SELECT * FROM testimonials ORDER BY sort_order ASC, id ASC")->fetchAll();

$adminPage  = 'testimonials';
$adminTitle = 'Testimonials';
$adminSub   = 'Quotes shown on the About page';
require_once __DIR__ . '/includes/admin-header.php';
?>

<div class="split">
    <div class="card">
        <h2 class="card__title">Testimonials <small><?php echo count($testimonials); ?> total</small></h2>
        <?php if (empty($testimonials)): ?>
            <div class="empty" style="border:0;padding:30px 0;">
                <i data-lucide="quote"></i>
                <h3>No testimonials yet</h3>
                <p>The testimonials section is hidden on the About page until at least one is published.</p>
            </div>
        <?php else: ?>
            <div class="items">
                <?php foreach ($testimonials as $t): ?>
                    <div class="item">
                        <span class="item__order"><?php echo (int) $t['sort_order']; ?></span>
                        <div class="item__body">
                            <strong><?php echo htmlspecialchars($t['name']); ?><?php if (!empty($t['role'])): ?><span style="font-weight:400;color:var(--muted);"> — <?php echo htmlspecialchars($t['role']); ?></span><?php endif; ?></strong>
                            <p><?php echo htmlspecialchars($t['quote']); ?></p>
                        </div>
                        <div class="item__actions">
                            <a href="manage_testimonials.php?toggle=<?php echo $t['id']; ?>"
                               class="tag <?php echo $t['is_published'] ? 'tag--on' : 'tag--off'; ?>"
                               title="Click to toggle"><?php echo $t['is_published'] ? 'Live' : 'Hidden'; ?></a>
                            <a href="manage_testimonials.php?edit=<?php echo $t['id']; ?>" class="linkbtn"><i data-lucide="pencil"></i></a>
                            <a href="manage_testimonials.php?delete=<?php echo $t['id']; ?>" class="linkbtn linkbtn--danger"
                               onclick="return confirm('Delete this testimonial?')"><i data-lucide="trash-2"></i></a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="card">
        <h2 class="card__title"><?php echo $editing ? 'Edit testimonial' : 'Add testimonial'; ?></h2>
        <form method="POST">
            <?php if ($editing): ?>
                <input type="hidden" name="id" value="<?php echo (int) $editing['id']; ?>">
            <?php endif; ?>
            <div class="field">
                <label for="f-name">Name</label>
                <input type="text" id="f-name" name="name" required value="<?php echo htmlspecialchars($editing['name'] ?? ''); ?>">
            </div>
            <div class="field">
                <label for="f-role">Role / organization</label>
                <input type="text" id="f-role" name="role" placeholder="e.g. Director, East Africa Leadership Forum" value="<?php echo htmlspecialchars($editing['role'] ?? ''); ?>">
            </div>
            <div class="field">
                <label for="f-quote">Quote</label>
                <textarea id="f-quote" name="quote" rows="6" required><?php echo htmlspecialchars($editing['quote'] ?? ''); ?></textarea>
            </div>
            <div class="field">
                <label for="f-avatar">Avatar URL</label>
                <input type="url" id="f-avatar" name="avatar" placeholder="https://…" value="<?php echo htmlspecialchars($editing['avatar'] ?? ''); ?>">
                <p class="hint">Stored but not displayed — the current design shows quotes without portraits.</p>
            </div>
            <div class="field">
                <label for="f-sort">Sort order</label>
                <input type="number" id="f-sort" name="sort_order" value="<?php echo (int) ($editing['sort_order'] ?? 0); ?>">
            </div>
            <button type="submit" class="btn btn--block"><?php echo $editing ? 'Update' : 'Save'; ?> testimonial</button>
            <?php if ($editing): ?>
                <p style="text-align:center;margin-top:14px;"><a href="manage_testimonials.php" class="linkbtn">Cancel edit</a></p>
            <?php endif; ?>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
