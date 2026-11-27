<?php
require_once __DIR__ . '/includes/admin-auth.php';

// Handle Delete
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM work_items WHERE id = ?")->execute([$_GET['delete']]);
    header("Location: manage_work.php");
    exit;
}

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $link = $_POST['link'];
    $icon = $_POST['icon'];
    $id = $_POST['id'] ?? null;

    if ($id) {
        $stmt = $pdo->prepare("UPDATE work_items SET title=?, category=?, description=?, link=?, icon=? WHERE id=?");
        $stmt->execute([$title, $category, $description, $link, $icon, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO work_items (title, category, description, link, icon) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$title, $category, $description, $link, $icon]);
    }
    header("Location: manage_work.php");
    exit;
}

// Edit-load
$editing = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM work_items WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editing = $stmt->fetch();
}

$works = $pdo->query("SELECT * FROM work_items ORDER BY sort_order ASC")->fetchAll();

$adminPage  = 'work';
$adminTitle = 'Ventures';
$adminSub   = 'Organizations shown on the Ventures page';
require_once __DIR__ . '/includes/admin-header.php';
?>

<div class="split">
    <div class="card">
        <h2 class="card__title">Current ventures <small><?php echo count($works); ?> total</small></h2>
        <?php if (empty($works)): ?>
            <div class="empty" style="border:0;padding:30px 0;">
                <i data-lucide="layers"></i>
                <h3>No ventures yet</h3>
                <p>Add the first organization using the form beside this list.</p>
            </div>
        <?php else: ?>
            <div class="items">
                <?php foreach ($works as $item): ?>
                    <div class="item">
                        <div class="item__body">
                            <strong><?php echo htmlspecialchars($item['title']); ?></strong>
                            <p><?php echo htmlspecialchars($item['category']); ?></p>
                        </div>
                        <div class="item__actions">
                            <a href="manage_work.php?edit=<?php echo $item['id']; ?>" class="linkbtn"><i data-lucide="pencil"></i> Edit</a>
                            <a href="manage_work.php?delete=<?php echo $item['id']; ?>" class="linkbtn linkbtn--danger"
                               onclick="return confirm('Delete this venture?')"><i data-lucide="trash-2"></i> Delete</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="card">
        <h2 class="card__title"><?php echo $editing ? 'Edit venture' : 'Add venture'; ?></h2>
        <form method="POST">
            <?php if ($editing): ?>
                <input type="hidden" name="id" value="<?php echo (int) $editing['id']; ?>">
            <?php endif; ?>
            <div class="field">
                <label for="f-title">Title</label>
                <input type="text" id="f-title" name="title" placeholder="Organization name" required value="<?php echo htmlspecialchars($editing['title'] ?? ''); ?>">
            </div>
            <div class="field">
                <label for="f-category">Category</label>
                <input type="text" id="f-category" name="category" placeholder="e.g. NGO / Education" value="<?php echo htmlspecialchars($editing['category'] ?? ''); ?>">
            </div>
            <div class="field">
                <label for="f-desc">Description</label>
                <textarea id="f-desc" name="description" rows="3"><?php echo htmlspecialchars($editing['description'] ?? ''); ?></textarea>
            </div>
            <div class="field">
                <label for="f-link">Link</label>
                <input type="text" id="f-link" name="link" placeholder="https://…  or  gni.php" value="<?php echo htmlspecialchars($editing['link'] ?? ''); ?>">
                <p class="hint">Full URL for external sites, or a local filename such as <code>gni.php</code>.</p>
            </div>
            <div class="field">
                <label for="f-icon">Icon name</label>
                <input type="text" id="f-icon" name="icon" value="<?php echo htmlspecialchars($editing['icon'] ?? 'briefcase'); ?>">
                <p class="hint">Stored for reference; the public design is typographic and shows no icons.</p>
            </div>
            <button type="submit" class="btn btn--block"><?php echo $editing ? 'Update' : 'Save'; ?> venture</button>
            <?php if ($editing): ?>
                <p style="text-align:center;margin-top:14px;"><a href="manage_work.php" class="linkbtn">Cancel edit</a></p>
            <?php endif; ?>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
