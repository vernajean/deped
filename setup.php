<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $pdo->exec('CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    $pdo->exec('USE `' . DB_NAME . '`');

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS assignment_orders (
            id INT AUTO_INCREMENT PRIMARY KEY,
            order_date DATE NOT NULL,
            order_number VARCHAR(20) NOT NULL,
            order_year YEAR NOT NULL,
            district VARCHAR(150) NOT NULL,
            teacher VARCHAR(200) NOT NULL,
            school VARCHAR(200) NOT NULL,
            conforme_name VARCHAR(200) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
    );

    echo '<p style="font-family:sans-serif;color:green;padding:30px">';
    echo 'Database <strong>' . htmlspecialchars(DB_NAME, ENT_QUOTES, 'UTF-8') . '</strong> and table <strong>assignment_orders</strong> created successfully!<br><br>';
    echo '<a href="index.php">Go to the system</a>';
    echo '</p>';
} catch (PDOException $exception) {
    echo '<p style="font-family:sans-serif;color:red;padding:30px">';
    echo 'Error: ' . htmlspecialchars($exception->getMessage(), ENT_QUOTES, 'UTF-8');
    echo '</p>';
}
