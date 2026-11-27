<?php
require_once __DIR__ . '/includes/admin-auth.php';

// Handle Delete
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM services WHERE id = ?")->execute([$_GET['delete']]);
    header("Location: manage_services.php");
    exit;
}

// Handle Publish toggle
if (isset($_GET['toggle'])) {
    $pdo->prepare("UPDATE services SET is_published = 1 - is_published WHERE id = ?")->execute([$_GET['toggle']]);
    header("Location: manage_services.php");
    exit;
}

// Handle Add / Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $icon        = trim($_POST['icon'] ?? '') ?: 'briefcase';
    $sort_order  = (int) ($_POST['sort_order'] ?? 0);
    $id          = $_POST['id'] ?? null;

    if ($title !== '') {
        if ($id) {
            $stmt = $pdo->prepare("UPDATE services SET title=?, description=?, icon=?, sort_order=? WHERE id=?");
            $stmt->execute([$title, $description, $icon, $sort_order, $id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO services (title, description, icon, sort_order) VALUES (?, ?, ?, ?)");
            $stmt->execute([$title, $description, $icon, $sort_order]);
        }
    }
    header("Location: manage_services.php");
    exit;
}

// Edit-load
$editing = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editing = $stmt->fetch();
}

$services = $pdo->query("SELECT * FROM services ORDER BY sort_order ASC, id ASC")->fetchAll();

$adminPage  = 'services';
$adminTitle = 'Services';
$adminSub   = 'Areas of engagement listed on the About page';
require_once __DIR__ . '/includes/admin-header.php';
?>

<div class="split">
    <div class="card">
        <h2 class="card__title">Services <small><?php echo count($services); ?> total</small></h2>
        <?php if (empty($services)): ?>
            <div class="empty" style="border:0;padding:30px 0;">
                <i data-lucide="sparkles"></i>
                <h3>No services yet</h3>
                <p>Add the first service using the form beside this list.</p>
            </div>
        <?php else: ?>
            <div class="items">
                <?php foreach ($services as $s): ?>
                    <div class="item">
                        <span class="item__order"><?php echo (int) $s['sort_order']; ?></span>
                        <div class="item__body">
                            <strong><?php echo htmlspecialchars($s['title']); ?></strong>
                            <p><?php echo htmlspecialchars($s['description']); ?></p>
                        </div>
                        <div class="item__actions">
                            <a href="manage_services.php?toggle=<?php echo $s['id']; ?>"
                               class="tag <?php echo $s['is_published'] ? 'tag--on' : 'tag--off'; ?>"
                               title="Click to toggle"><?php echo $s['is_published'] ? 'Live' : 'Hidden'; ?></a>
                            <a href="manage_services.php?edit=<?php echo $s['id']; ?>" class="linkbtn"><i data-lucide="pencil"></i></a>
                            <a href="manage_services.php?delete=<?php echo $s['id']; ?>" class="linkbtn linkbtn--danger"
                               onclick="return confirm('Delete this service?')"><i data-lucide="trash-2"></i></a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="card">
        <h2 class="card__title"><?php echo $editing ? 'Edit service' : 'Add service'; ?></h2>
        <form method="POST">
            <?php if ($editing): ?>
                <input type="hidden" name="id" value="<?php echo (int) $editing['id']; ?>">
            <?php endif; ?>
            <div class="field">
                <label for="f-title">Title</label>
                <input type="text" id="f-title" name="title" required value="<?php echo htmlspecialchars($editing['title'] ?? ''); ?>">
            </div>
            <div class="field">
                <label for="f-desc">Description</label>
                <textarea id="f-desc" name="description" rows="4"><?php echo htmlspecialchars($editing['description'] ?? ''); ?></textarea>
            </div>
            <div class="field-row">
                <div class="field">
                    <label for="f-icon">Icon name</label>
                    <input type="text" id="f-icon" name="icon" value="<?php echo htmlspecialchars($editing['icon'] ?? 'briefcase'); ?>">
                </div>
                <div class="field">
                    <label for="f-sort">Sort order</label>
                    <input type="number" id="f-sort" name="sort_order" value="<?php echo (int) ($editing['sort_order'] ?? 0); ?>">
                </div>
            </div>
            <button type="submit" class="btn btn--block"><?php echo $editing ? 'Update' : 'Save'; ?> service</button>
            <?php if ($editing): ?>
                <p style="text-align:center;margin-top:14px;"><a href="manage_services.php" class="linkbtn">Cancel edit</a></p>
            <?php endif; ?>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
