<?php
// config.php - Database connection and helper functions

// Canonical production origin (no trailing slash) — used for canonical/OG URLs and the sitemap.
const SITE_URL = 'https://ibrahim.sowiseafrica.org';

// Credentials live in db.php, which is gitignored and uploaded to the server by hand.
if (!is_file(__DIR__ . '/db.php')) {
    die('Missing includes/db.php — copy includes/db.example.php to includes/db.php and fill in the database credentials.');
}
require __DIR__ . '/db.php';

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Function to get site settings
function getSetting($key, $default = '') {
    global $pdo;
    $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
    $stmt->execute([$key]);
    $result = $stmt->fetch();
    return $result ? $result['setting_value'] : $default;
}

// Function to set site settings
function setSetting($key, $value) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
    $stmt->execute([$key, $value, $value]);
}

// Auth Check
function isAdmin() {
    session_start();
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function redirectIfnotAdmin() {
    if (!isAdmin()) {
        header("Location: login.php");
        exit;
    }
}
?>
