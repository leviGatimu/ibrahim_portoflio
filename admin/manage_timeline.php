<?php
require_once __DIR__ . '/includes/admin-auth.php';

// Handle Delete
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM timeline_items WHERE id = ?")->execute([$_GET['delete']]);
    header("Location: manage_timeline.php");
    exit;
}

// Handle Add / Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $year_label  = trim($_POST['year_label'] ?? '');
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $sort_order  = (int) ($_POST['sort_order'] ?? 0);
    $id          = $_POST['id'] ?? null;

    if ($title !== '') {
        if ($id) {
            $stmt = $pdo->prepare("UPDATE timeline_items SET year_label=?, title=?, description=?, sort_order=? WHERE id=?");
            $stmt->execute([$year_label, $title, $description, $sort_order, $id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO timeline_items (year_label, title, description, sort_order) VALUES (?, ?, ?, ?)");
            $stmt->execute([$year_label, $title, $description, $sort_order]);
        }
    }
    header("Location: manage_timeline.php");
    exit;
}

// Edit-load
$editing = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM timeline_items WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editing = $stmt->fetch();
}

$items = $pdo->query("SELECT * FROM timeline_items ORDER BY sort_order ASC, id ASC")->fetchAll();

// Flag entries still carrying the placeholder-year note
$needsYear = 0;
foreach ($items as $it) {
    if (preg_match('/\[PLACEHOLDER/i', (string) $it['description'])) $needsYear++;
}

$adminPage  = 'timeline';
$adminTitle = 'Timeline';
$adminSub   = 'Milestones shown on the Journey page';
require_once __DIR__ . '/includes/admin-header.php';
?>

<?php if ($needsYear > 0): ?>
    <div class="alert alert--warn">
        <i data-lucide="alert-circle"></i>
        <span><strong><?php echo $needsYear; ?></strong> milestone<?php echo $needsYear === 1 ? '' : 's'; ?> still contain a placeholder-year note.
        Set the real year and delete the bracketed note from the description — the note is hidden on the public site, but the year currently shows as “—”.</span>
    </div>
<?php endif; ?>

<div class="split">
    <div class="card">
        <h2 class="card__title">Milestones <small><?php echo count($items); ?> total</small></h2>
        <?php if (empty($items)): ?>
            <div class="empty" style="border:0;padding:30px 0;">
                <i data-lucide="milestone"></i>
                <h3>No milestones yet</h3>
                <p>Add the first milestone using the form beside this list.</p>
            </div>
        <?php else: ?>
            <div class="items">
                <?php foreach ($items as $it): ?>
                    <div class="item">
                        <span class="item__order"><?php echo (int) $it['sort_order']; ?></span>
                        <div class="item__body">
                            <strong><?php echo htmlspecialchars($it['title']); ?></strong>
                            <p><?php echo htmlspecialchars($it['description']); ?></p>
                        </div>
                        <div class="item__actions">
                            <span class="tag"><?php echo htmlspecialchars($it['year_label'] ?: '—'); ?></span>
                            <a href="manage_timeline.php?edit=<?php echo $it['id']; ?>" class="linkbtn"><i data-lucide="pencil"></i></a>
                            <a href="manage_timeline.php?delete=<?php echo $it['id']; ?>" class="linkbtn linkbtn--danger"
                               onclick="return confirm('Delete this milestone?')"><i data-lucide="trash-2"></i></a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="card">
        <h2 class="card__title"><?php echo $editing ? 'Edit milestone' : 'Add milestone'; ?></h2>
        <form method="POST">
            <?php if ($editing): ?>
                <input type="hidden" name="id" value="<?php echo (int) $editing['id']; ?>">
            <?php endif; ?>
            <div class="field">
                <label for="f-year">Year label</label>
                <input type="text" id="f-year" name="year_label" placeholder="e.g. 2012, or Education" value="<?php echo htmlspecialchars($editing['year_label'] ?? ''); ?>">
                <p class="hint">Free text — a year, a range, or a word like “Education”.</p>
            </div>
            <div class="field">
                <label for="f-title">Title</label>
                <input type="text" id="f-title" name="title" required value="<?php echo htmlspecialchars($editing['title'] ?? ''); ?>">
            </div>
            <div class="field">
                <label for="f-desc">Description</label>
                <textarea id="f-desc" name="description" rows="4"><?php echo htmlspecialchars($editing['description'] ?? ''); ?></textarea>
            </div>
            <div class="field">
                <label for="f-sort">Sort order</label>
                <input type="number" id="f-sort" name="sort_order" value="<?php echo (int) ($editing['sort_order'] ?? 0); ?>">
            </div>
            <button type="submit" class="btn btn--block"><?php echo $editing ? 'Update' : 'Save'; ?> milestone</button>
            <?php if ($editing): ?>
                <p style="text-align:center;margin-top:14px;"><a href="manage_timeline.php" class="linkbtn">Cancel edit</a></p>
            <?php endif; ?>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
