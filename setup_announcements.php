<?php
// Simple setup script for announcements table
$host = 'localhost';
$dbname = 'midtermexam';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create announcements table
    $sql = "CREATE TABLE IF NOT EXISTS announcements (
        id INT(5) UNSIGNED NOT NULL AUTO_INCREMENT,
        title VARCHAR(255) NOT NULL,
        content TEXT NOT NULL,
        created_at DATETIME NULL,
        PRIMARY KEY (id)
    ) DEFAULT CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci";
    
    $pdo->exec($sql);
    echo "Announcements table created successfully!<br>";
    
    // Insert sample data
    $stmt = $pdo->prepare("INSERT INTO announcements (title, content, created_at) VALUES (?, ?, ?)");
    
    $announcements = [
        [
            'Welcome to the New Academic Year',
            'We are excited to welcome all students to the new academic year. Please check your course schedules and make sure to attend orientation sessions.',
            date('Y-m-d H:i:s', strtotime('-2 days'))
        ],
        [
            'Library Hours Extended',
            'The university library will now be open 24/7 during exam periods. Students can access study rooms and resources at any time.',
            date('Y-m-d H:i:s', strtotime('-1 day'))
        ]
    ];
    
    foreach ($announcements as $announcement) {
        $stmt->execute($announcement);
    }
    
    echo "Sample announcements inserted successfully!<br>";
    echo "<a href='public/announcements'>View Announcements</a>";
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>