<?php
require_once __DIR__ . '/includes/admin-auth.php';

// Handle Delete
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM faqs WHERE id = ?")->execute([$_GET['delete']]);
    header("Location: manage_faqs.php");
    exit;
}

// Handle Add / Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $question   = trim($_POST['question'] ?? '');
    $answer     = trim($_POST['answer'] ?? '');
    $sort_order = (int) ($_POST['sort_order'] ?? 0);
    $id         = $_POST['id'] ?? null;

    if ($question !== '') {
        if ($id) {
            $stmt = $pdo->prepare("UPDATE faqs SET question=?, answer=?, sort_order=? WHERE id=?");
            $stmt->execute([$question, $answer, $sort_order, $id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO faqs (question, answer, sort_order) VALUES (?, ?, ?)");
            $stmt->execute([$question, $answer, $sort_order]);
        }
    }
    header("Location: manage_faqs.php");
    exit;
}

// Edit-load
$editing = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM faqs WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editing = $stmt->fetch();
}

$faqs = $pdo->query("SELECT * FROM faqs ORDER BY sort_order ASC, id ASC")->fetchAll();

$adminPage  = 'faqs';
$adminTitle = 'FAQs';
$adminSub   = 'Questions answered on the Contact page';
require_once __DIR__ . '/includes/admin-header.php';
?>

<div class="split">
    <div class="card">
        <h2 class="card__title">Questions <small><?php echo count($faqs); ?> total</small></h2>
        <?php if (empty($faqs)): ?>
            <div class="empty" style="border:0;padding:30px 0;">
                <i data-lucide="help-circle"></i>
                <h3>No questions yet</h3>
                <p>The FAQ section is hidden on the Contact page until at least one question exists.</p>
            </div>
        <?php else: ?>
            <div class="items">
                <?php foreach ($faqs as $f): ?>
                    <div class="item">
                        <span class="item__order"><?php echo (int) $f['sort_order']; ?></span>
                        <div class="item__body">
                            <strong><?php echo htmlspecialchars($f['question']); ?></strong>
                            <p><?php echo htmlspecialchars($f['answer']); ?></p>
                        </div>
                        <div class="item__actions">
                            <a href="manage_faqs.php?edit=<?php echo $f['id']; ?>" class="linkbtn"><i data-lucide="pencil"></i></a>
                            <a href="manage_faqs.php?delete=<?php echo $f['id']; ?>" class="linkbtn linkbtn--danger"
                               onclick="return confirm('Delete this question?')"><i data-lucide="trash-2"></i></a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="card">
        <h2 class="card__title"><?php echo $editing ? 'Edit question' : 'Add question'; ?></h2>
        <form method="POST">
            <?php if ($editing): ?>
                <input type="hidden" name="id" value="<?php echo (int) $editing['id']; ?>">
            <?php endif; ?>
            <div class="field">
                <label for="f-q">Question</label>
                <input type="text" id="f-q" name="question" required value="<?php echo htmlspecialchars($editing['question'] ?? ''); ?>">
            </div>
            <div class="field">
                <label for="f-a">Answer</label>
                <textarea id="f-a" name="answer" rows="6"><?php echo htmlspecialchars($editing['answer'] ?? ''); ?></textarea>
            </div>
            <div class="field">
                <label for="f-sort">Sort order</label>
                <input type="number" id="f-sort" name="sort_order" value="<?php echo (int) ($editing['sort_order'] ?? 0); ?>">
            </div>
            <button type="submit" class="btn btn--block"><?php echo $editing ? 'Update' : 'Save'; ?> question</button>
            <?php if ($editing): ?>
                <p style="text-align:center;margin-top:14px;"><a href="manage_faqs.php" class="linkbtn">Cancel edit</a></p>
            <?php endif; ?>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
