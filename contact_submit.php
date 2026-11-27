<?php
/**
 * contact_submit.php
 * Server-side handler for the homepage contact form.
 * Validates input, blocks bots (CSRF token + honeypot), stores the message,
 * then redirects back to index.php#contact (Post/Redirect/Get) with a flash message.
 */
require_once 'includes/config.php';
session_start();

/** Redirect back to the contact section with a flash payload. */
function back_with(string $status, array $errors = [], array $old = []): void
{
    $_SESSION['contact_flash'] = [
        'status' => $status,      // 'ok' | 'error'
        'errors' => $errors,
        'old'    => $old,
    ];
    header('Location: contact.php#contact-form');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.php');
    exit;
}

// 1. CSRF check
$token = $_POST['csrf_token'] ?? '';
if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
    back_with('error', ['general' => 'Your session expired. Please try again.']);
}

// 2. Honeypot: a hidden field real users never fill in
if (!empty($_POST['website'])) {
    // Silently pretend success so bots get no signal
    back_with('ok');
}

// 3. Collect + validate
$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$intent  = trim($_POST['intent'] ?? '');
$message = trim($_POST['message'] ?? '');
$old     = ['name' => $name, 'email' => $email, 'intent' => $intent, 'message' => $message];

$allowedIntents = ['Consulting', 'Speaking', 'Partnership', 'Other'];
$errors = [];

if ($name === '' || mb_strlen($name) > 120) {
    $errors['name'] = 'Please enter your name.';
}
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 180) {
    $errors['email'] = 'Please enter a valid email address.';
}
if (!in_array($intent, $allowedIntents, true)) {
    $errors['intent'] = 'Please choose what this is about.';
}
if (mb_strlen($message) < 10) {
    $errors['message'] = 'Please include a short message (at least 10 characters).';
} elseif (mb_strlen($message) > 5000) {
    $errors['message'] = 'That message is a bit too long.';
}

if ($errors) {
    back_with('error', $errors, $old);
}

// 4. Persist
try {
    $stmt = $pdo->prepare(
        "INSERT INTO contact_messages (name, email, intent, message, ip)
         VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->execute([$name, $email, $intent, $message, $_SERVER['REMOTE_ADDR'] ?? null]);
} catch (PDOException $e) {
    back_with('error', ['general' => 'Something went wrong saving your message. Please email directly.'], $old);
}

// 5. Email notification — fail-soft: the message is already stored, so a mail
//    failure (e.g. local XAMPP with no mail server) must not break the submission.
$to = getSetting('contact_email', '');
if ($to !== '') {
    // Strip CR/LF to prevent mail-header injection via crafted input
    $safeName  = str_replace(["\r", "\n"], ' ', $name);
    $safeEmail = str_replace(["\r", "\n"], '', $email);
    $subject   = "New contact message ($intent) — $safeName";
    $body      = "New message from the portfolio contact form.\n\n"
               . "Name:   $safeName\n"
               . "Email:  $safeEmail\n"
               . "Intent: $intent\n\n"
               . "Message:\n$message\n";
    $headers   = "From: no-reply@" . ($_SERVER['SERVER_NAME'] ?? 'sowiseafrica.org') . "\r\n"
               . "Reply-To: $safeEmail\r\n"
               . "Content-Type: text/plain; charset=UTF-8";
    @mail($to, $subject, $body, $headers);
}

// 6. One-time token rotation + success
unset($_SESSION['csrf_token']);
back_with('ok');
