<?php
require_once 'includes/config.php';

$username = 'admin';
$password = 'admin123';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

try {
    $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?) ON DUPLICATE KEY UPDATE password = ?");
    $stmt->execute([$username, $hashed_password, $hashed_password]);
    echo "Admin account has been reset successfully!<br>";
    echo "Username: <b>admin</b><br>";
    echo "Password: <b>admin123</b><br><br>";
    echo "<a href='admin/login.php'>Go to Login Page</a>";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
