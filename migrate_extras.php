<?php
/**
 * migrate_extras.php
 * One-time setup: creates the `testimonials` and `contact_messages` tables and
 * seeds a few sample testimonials. Safe to run multiple times (idempotent).
 * Visit this file once in the browser, then delete it.
 */
require_once 'includes/config.php';

header('Content-Type: text/plain; charset=utf-8');

try {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS testimonials (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(120) NOT NULL,
            role VARCHAR(180),
            quote TEXT NOT NULL,
            avatar VARCHAR(500),
            sort_order INT DEFAULT 0,
            is_published TINYINT(1) DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    echo "OK  testimonials table ready\n";

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS contact_messages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(120) NOT NULL,
            email VARCHAR(180) NOT NULL,
            intent VARCHAR(60),
            message TEXT NOT NULL,
            ip VARCHAR(45),
            is_read TINYINT(1) DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    echo "OK  contact_messages table ready\n";

    // Seed sample testimonials only if the table is empty (so re-runs don't duplicate)
    $count = (int) $pdo->query("SELECT COUNT(*) AS c FROM testimonials")->fetch()['c'];
    if ($count === 0) {
        $samples = [
            ['Dr. Amara Okeke', 'Director, East Africa Leadership Forum',
             'Ibrahim has an extraordinary ability to turn abstract values into practical leadership habits. The LTD-U program reshaped how our young professionals approach responsibility.', 1],
            ['Jean-Paul Habimana', 'Founder, Kigali Youth Collective',
             'Working with SoW!SE Africa changed our trajectory. Ibrahim does not just teach leadership — he builds the conviction that nobody is born a failure, and our members live it.', 2],
            ['Sarah Wanjiru', 'HR Lead, Pan-African Finance Group',
             'We brought Ibrahim in to speak to 200 graduates. Months later, managers were still quoting his framework on values-based professionalism. Rare, lasting impact.', 3],
        ];
        $stmt = $pdo->prepare("INSERT INTO testimonials (name, role, quote, sort_order) VALUES (?, ?, ?, ?)");
        foreach ($samples as $s) {
            $stmt->execute($s);
        }
        echo "OK  seeded " . count($samples) . " sample testimonials (edit/replace with real ones)\n";
    } else {
        echo "SKIP testimonials already has $count row(s); not seeding\n";
    }

    echo "\nDone. Delete this file (migrate_extras.php) now.\n";
} catch (PDOException $e) {
    http_response_code(500);
    echo "ERROR: " . $e->getMessage() . "\n";
}
