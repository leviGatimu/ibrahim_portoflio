<?php
require_once __DIR__ . '/includes/admin-auth.php';

// Handle Delete
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM media_items WHERE id = ?")->execute([$_GET['delete']]);
    header("Location: manage_media.php");
    exit;
}

// Handle Publish toggle
if (isset($_GET['toggle'])) {
    $pdo->prepare("UPDATE media_items SET is_published = 1 - is_published WHERE id = ?")->execute([$_GET['toggle']]);
    header("Location: manage_media.php");
    exit;
}

// Handle Add / Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title         = trim($_POST['title'] ?? '');
    $description   = trim($_POST['description'] ?? '');
    $thumbnail_url = trim($_POST['thumbnail_url'] ?? '');
    $link          = trim($_POST['link'] ?? '');
    $sort_order    = (int) ($_POST['sort_order'] ?? 0);
    $id            = $_POST['id'] ?? null;

    if ($title !== '') {
        if ($id) {
            $stmt = $pdo->prepare("UPDATE media_items SET title=?, description=?, thumbnail_url=?, link=?, sort_order=? WHERE id=?");
            $stmt->execute([$title, $description, $thumbnail_url, $link, $sort_order, $id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO media_items (title, description, thumbnail_url, link, sort_order) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$title, $description, $thumbnail_url, $link, $sort_order]);
        }
    }
    header("Location: manage_media.php");
    exit;
}

// Edit-load
$editing = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM media_items WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editing = $stmt->fetch();
}

$items = $pdo->query("SELECT * FROM media_items ORDER BY sort_order ASC, id ASC")->fetchAll();

$adminPage  = 'media';
$adminTitle = 'Media & Talks';
$adminSub   = 'Talks, features, and appearances';
require_once __DIR__ . '/includes/admin-header.php';
?>

<div class="split">
    <div class="card">
        <h2 class="card__title">Items <small><?php echo count($items); ?> total</small></h2>
        <?php if (empty($items)): ?>
            <div class="empty" style="border:0;padding:30px 0;">
                <i data-lucide="video"></i>
                <h3>No media items yet</h3>
                <p>Add talks, interviews, or press features here. Note: the public site does not yet have a Media page — tell your developer when you are ready for one.</p>
            </div>
        <?php else: ?>
            <div class="items">
                <?php foreach ($items as $m): ?>
                    <div class="item">
                        <span class="item__order"><?php echo (int) $m['sort_order']; ?></span>
                        <div class="item__body">
                            <strong><?php echo htmlspecialchars($m['title']); ?></strong>
                            <p><?php echo htmlspecialchars($m['description']); ?></p>
                        </div>
                        <div class="item__actions">
                            <a href="manage_media.php?toggle=<?php echo $m['id']; ?>"
                               class="tag <?php echo $m['is_published'] ? 'tag--on' : 'tag--off'; ?>"
                               title="Click to toggle"><?php echo $m['is_published'] ? 'Live' : 'Hidden'; ?></a>
                            <a href="manage_media.php?edit=<?php echo $m['id']; ?>" class="linkbtn"><i data-lucide="pencil"></i></a>
                            <a href="manage_media.php?delete=<?php echo $m['id']; ?>" class="linkbtn linkbtn--danger"
                               onclick="return confirm('Delete this item?')"><i data-lucide="trash-2"></i></a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="card">
        <h2 class="card__title"><?php echo $editing ? 'Edit item' : 'Add item'; ?></h2>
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
                <textarea id="f-desc" name="description" rows="3"><?php echo htmlspecialchars($editing['description'] ?? ''); ?></textarea>
            </div>
            <div class="field">
                <label for="f-thumb">Thumbnail URL</label>
                <input type="url" id="f-thumb" name="thumbnail_url" placeholder="https://…" value="<?php echo htmlspecialchars($editing['thumbnail_url'] ?? ''); ?>">
            </div>
            <div class="field">
                <label for="f-link">Link</label>
                <input type="url" id="f-link" name="link" placeholder="https://…" value="<?php echo htmlspecialchars($editing['link'] ?? ''); ?>">
            </div>
            <div class="field">
                <label for="f-sort">Sort order</label>
                <input type="number" id="f-sort" name="sort_order" value="<?php echo (int) ($editing['sort_order'] ?? 0); ?>">
            </div>
            <button type="submit" class="btn btn--block"><?php echo $editing ? 'Update' : 'Save'; ?> item</button>
            <?php if ($editing): ?>
                <p style="text-align:center;margin-top:14px;"><a href="manage_media.php" class="linkbtn">Cancel edit</a></p>
            <?php endif; ?>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
