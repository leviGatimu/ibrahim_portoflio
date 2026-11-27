<?php
require_once __DIR__ . '/includes/admin-auth.php';

/**
 * Build a URL-safe slug, then make it unique against blog_posts.slug
 * (the column is UNIQUE — a collision would otherwise abort the save).
 */
function makeSlug(PDO $pdo, string $title, ?int $ignoreId = null): string
{
    $base = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $title), '-'));
    if ($base === '') {
        $base = 'post';
    }
    $slug = $base;
    $n = 2;
    while (true) {
        $sql = "SELECT id FROM blog_posts WHERE slug = ?" . ($ignoreId ? " AND id <> ?" : "");
        $stmt = $pdo->prepare($sql);
        $stmt->execute($ignoreId ? [$slug, $ignoreId] : [$slug]);
        if (!$stmt->fetch()) {
            return $slug;
        }
        $slug = $base . '-' . $n++;
    }
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : null;
$post = ['title' => '', 'category' => '', 'content' => '', 'excerpt' => ''];
$error = '';

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE id = ?");
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if (!$found) {
        header("Location: manage_blog.php");
        exit;
    }
    $post = $found;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title    = trim($_POST['title'] ?? '');
    $category = $_POST['category'] ?? '';
    $content  = $_POST['content'] ?? '';
    $excerpt  = trim($_POST['excerpt'] ?? '');

    if ($title === '') {
        $error = 'A title is required.';
        $post = ['title' => $title, 'category' => $category, 'content' => $content, 'excerpt' => $excerpt];
    } else {
        $slug = makeSlug($pdo, $title, $id);
        if ($id) {
            $stmt = $pdo->prepare("UPDATE blog_posts SET title=?, category=?, content=?, excerpt=?, slug=? WHERE id=?");
            $stmt->execute([$title, $category, $content, $excerpt, $slug, $id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO blog_posts (title, category, content, excerpt, slug) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$title, $category, $content, $excerpt, $slug]);
        }
        header("Location: manage_blog.php?saved=1");
        exit;
    }
}

$categories = ['Leadership', 'Ethics', 'Entrepreneurship', 'Governance'];

$adminPage  = 'blog';
$adminTitle = $id ? 'Edit post' : 'New post';
$adminSub   = $id ? 'Editing an existing journal entry' : 'Write a new journal entry';
$adminActions = '<a href="manage_blog.php" class="linkbtn">← All posts</a>';
require_once __DIR__ . '/includes/admin-header.php';
?>

<div class="card" style="max-width: 860px;">
    <?php if ($error): ?>
        <div class="alert alert--warn" role="alert">
            <i data-lucide="alert-circle"></i>
            <span><?php echo htmlspecialchars($error); ?></span>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="field">
            <label for="f-title">Post title</label>
            <input type="text" id="f-title" name="title" required value="<?php echo htmlspecialchars($post['title']); ?>">
            <p class="hint">The web address is generated from the title automatically.</p>
        </div>

        <div class="field">
            <label for="f-cat">Category</label>
            <select id="f-cat" name="category">
                <?php foreach ($categories as $c): ?>
                    <option value="<?php echo $c; ?>" <?php echo ($post['category'] ?? '') === $c ? 'selected' : ''; ?>><?php echo $c; ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="field">
            <label for="f-excerpt">Short excerpt</label>
            <textarea id="f-excerpt" name="excerpt" rows="3"><?php echo htmlspecialchars($post['excerpt'] ?? ''); ?></textarea>
            <p class="hint">Shown beneath the title in the journal list.</p>
        </div>

        <div class="field">
            <label for="f-content">Post content</label>
            <textarea id="f-content" name="content" rows="20" style="min-height:380px;"><?php echo htmlspecialchars($post['content'] ?? ''); ?></textarea>
            <p class="hint">Plain text. Blank lines become paragraph breaks on the site.</p>
        </div>

        <button type="submit" class="btn"><?php echo $id ? 'Save changes' : 'Publish post'; ?></button>
    </form>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
