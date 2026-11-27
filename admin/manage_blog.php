<?php
require_once __DIR__ . '/includes/admin-auth.php';

// Handle Delete
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM blog_posts WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: manage_blog.php?msg=Deleted");
    exit;
}

$posts = $pdo->query("SELECT * FROM blog_posts ORDER BY created_at DESC")->fetchAll();

$adminPage  = 'blog';
$adminTitle = 'Journal';
$adminSub   = 'Essays and articles published on the site';
$adminActions = '<a href="edit_blog.php" class="btn"><i data-lucide="plus"></i> New post</a>';
require_once __DIR__ . '/includes/admin-header.php';
?>

<?php if (isset($_GET['saved'])): ?>
    <div class="alert alert--ok" role="status">
        <i data-lucide="check-circle"></i>
        <span>Post saved and published.</span>
    </div>
<?php elseif (isset($_GET['msg'])): ?>
    <div class="alert alert--ok" role="status">
        <i data-lucide="check-circle"></i>
        <span>Post deleted.</span>
    </div>
<?php endif; ?>

<div class="card">
    <?php if (empty($posts)): ?>
        <div class="empty" style="border:0;">
            <i data-lucide="file-text"></i>
            <h3>No posts yet</h3>
            <p>The Journal page shows a “new essays in progress” message until the first post is published.</p>
            <p style="margin-top:20px;"><a href="edit_blog.php" class="btn"><i data-lucide="plus"></i> Write the first post</a></p>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Published</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($posts as $post): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($post['title']); ?></strong>
                                <?php if (!empty($post['excerpt'])): ?>
                                    <div class="td-muted" style="white-space:normal;max-width:46ch;margin-top:3px;">
                                        <?php echo htmlspecialchars(mb_strimwidth($post['excerpt'], 0, 92, '…')); ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td><span class="tag"><?php echo htmlspecialchars($post['category']); ?></span></td>
                            <td class="td-muted"><?php echo date('M j, Y', strtotime($post['created_at'])); ?></td>
                            <td>
                                <div class="item__actions" style="justify-content:flex-end;">
                                    <a href="../post.php?slug=<?php echo urlencode($post['slug']); ?>" target="_blank" rel="noopener" class="linkbtn" title="View on site"><i data-lucide="external-link"></i></a>
                                    <a href="edit_blog.php?id=<?php echo $post['id']; ?>" class="linkbtn"><i data-lucide="pencil"></i></a>
                                    <a href="manage_blog.php?delete=<?php echo $post['id']; ?>" class="linkbtn linkbtn--danger"
                                       onclick="return confirm('Delete this post? This cannot be undone.')"><i data-lucide="trash-2"></i></a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
