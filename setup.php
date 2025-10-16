<?php

// Database configuration
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'midtermexam';

try {
    // Connect to MySQL
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS $database");
    $pdo->exec("USE $database");
    
    // Create users table
    $sql = "
    CREATE TABLE IF NOT EXISTS users (
        id INT(5) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(100) NOT NULL UNIQUE,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin', 'teacher', 'student') DEFAULT 'student',
        created_at DATETIME NULL,
        updated_at DATETIME NULL
    )";
    
    $pdo->exec($sql);
    
    // Sample users
    $users = [
        ['admin', 'admin@example.com', password_hash('admin123', PASSWORD_DEFAULT), 'admin'],
        ['teacher1', 'teacher1@example.com', password_hash('teacher123', PASSWORD_DEFAULT), 'teacher'],
        ['student1', 'student1@example.com', password_hash('student123', PASSWORD_DEFAULT), 'student'],
        ['student2', 'student2@example.com', password_hash('student123', PASSWORD_DEFAULT), 'student']
    ];
    
    $stmt = $pdo->prepare("INSERT IGNORE INTO users (username, email, password, role, created_at, updated_at) VALUES (?, ?, ?, ?, NOW(), NOW())");
    
    foreach ($users as $user) {
        $stmt->execute($user);
    }
    
    echo "<h2>Database Setup Completed!</h2>";
    echo "<p>Database '$database' created successfully.</p>";
    echo "<h3>Sample Users:</h3>";
    echo "<ul>";
    echo "<li><strong>admin</strong> / admin123 (Admin)</li>";
    echo "<li><strong>teacher1</strong> / teacher123 (Teacher)</li>";
    echo "<li><strong>student1</strong> / student123 (Student)</li>";
    echo "<li><strong>student2</strong> / student123 (Student)</li>";
    echo "</ul>";
    echo "<p><a href='public/'>Go to Application</a></p>";
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>