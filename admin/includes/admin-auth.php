<?php
/**
 * Auth guard + database handle. Emits no output, so pages can safely run
 * POST handlers and issue redirects after including it.
 * Every admin page must require this FIRST, before any processing.
 */
require_once __DIR__ . '/../../includes/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
