<?php
require_once 'includes/config.php';

$items = [
    [
        'title' => 'The 13th Professional',
        'category' => 'Bestselling Book',
        'description' => 'A groundbreaking exploration of professional excellence and ethical leadership in modern Africa.',
        'link' => 'https://www.amazon.com/13TH-PROFESSIONAL-MINDSETS-Professional-Organizational-ebook/dp/B0D2WQCMHJ/ref=sr_1_2?crid=26ESLZWRBYBT2&dib=eyJ2IjoiMSJ9.yXcCCiQvStlmNRLzfZe41Z71xJg1iY7Wi6ZiskPdkXLUai8gfJO77MKvCU35wp1AuATARe41kHM7cw9rRV2zak9xC2cWIrMZmBNuUSkYahp-apfbvynaJja1FmqYGDCs0tJG9xpN5ACh6F7liqiCCltf6hSjGQzU0W6gdzB6vR-q1Tmr7IjJUX9EmPvHPs6G7VwQHmKNpKWodnVZGC4g7cRdL1yUehgLGut3GiL4BWc.vk8jhdgXwbC5GXSwv-yWsA7e2Alum33ckNJrdwz-ZMc&dib_tag=se&keywords=13th+professionals&qid=1777145361&sprefix=13th+profesionals%2Caps%2C397&sr=8-2',
        'icon' => 'book'
    ],
    [
        'title' => 'ZIBRAH CODE™',
        'category' => 'Knowledge Model',
        'description' => 'The Geometry of Truth and Wisdom Model for ethical decision making and professional excellence.',
        'link' => 'https://zibrahcode.sowiseafrica.org/',
        'icon' => 'book-open'
    ],
    [
        'title' => 'SoW!SE AFRICA',
        'category' => 'NGO / Education',
        'description' => 'Empowering the next generation of African leaders through values-based transformation and practical skills.',
        'link' => 'https://www.sowiseafrica.org/',
        'icon' => 'globe'
    ],
    [
        'title' => 'GNI CPA Ltd',
        'category' => 'Consultancy',
        'description' => 'Certified professional services firm providing audit, tax, and institutional governance consulting.',
        'link' => 'gni.php',
        'icon' => 'briefcase'
    ]
];

try {
    // Clear existing to avoid duplicates during this reset
    $pdo->exec("DELETE FROM work_items");
    
    $stmt = $pdo->prepare("INSERT INTO work_items (title, category, description, link, icon) VALUES (?, ?, ?, ?, ?)");
    
    foreach ($items as $item) {
        $stmt->execute([
            $item['title'],
            $item['category'],
            $item['description'],
            $item['link'],
            $item['icon']
        ]);
    }
    
    echo "Portfolio cards restored successfully!<br>";
    echo "<a href='index.php'>Return to Homepage</a>";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
