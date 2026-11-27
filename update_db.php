<?php
require_once 'includes/config.php';
try {
    $pdo->exec("ALTER TABLE blog_posts ADD COLUMN image_url VARCHAR(500) AFTER slug");
    echo "Database updated successfully!";
} catch (PDOException $e) {
    echo "Error or already updated: " . $e->getMessage();
}
?>
