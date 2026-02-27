<?php
/**
 * setup.php
 * Run this ONCE in your browser: http://localhost/deped_system/setup.php
 * It creates the database and table automatically.
 */
require_once __DIR__ . '/db.php';

try {
    // Create DB if it doesn't exist
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';charset=utf8mb4',
        DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `" . DB_NAME . "`");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS assignment_orders (
            id            INT AUTO_INCREMENT PRIMARY KEY,
            order_date    DATE          NOT NULL,
            order_number  VARCHAR(20)   NOT NULL,
            order_year    YEAR          NOT NULL,
            district      VARCHAR(150)  NOT NULL,
            teacher       VARCHAR(200)  NOT NULL,
            school        VARCHAR(200)  NOT NULL,
            conforme_name VARCHAR(200)  NOT NULL,
            created_at    TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    echo '<p style="font-family:sans-serif;color:green;padding:30px">
        ✅ Database <strong>' . DB_NAME . '</strong> and table <strong>assignment_orders</strong>
        created successfully!<br><br>
        <a href="index.php">→ Go to the system</a>
    </p>';
} catch (PDOException $e) {
    echo '<p style="font-family:sans-serif;color:red;padding:30px">
        ❌ Error: ' . htmlspecialchars($e->getMessage()) . '
    </p>';
}