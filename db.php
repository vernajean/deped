<?php
/**
 * db.php – MySQL connection
 * Update the constants below to match your server credentials.
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');         // ← your MySQL username
define('DB_PASS', '');             // ← your MySQL password
define('DB_NAME', 'deped_orders'); // ← your database name

function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $pdo;
}

/**
 * Run once to create the table.
 * Call setup.php in your browser, or paste this SQL into phpMyAdmin.
 *
 * CREATE TABLE IF NOT EXISTS assignment_orders (
 *   id            INT AUTO_INCREMENT PRIMARY KEY,
 *   order_date    DATE          NOT NULL,
 *   order_number  VARCHAR(20)   NOT NULL,
 *   order_year    YEAR          NOT NULL,
 *   district      VARCHAR(150)  NOT NULL,
 *   teacher       VARCHAR(200)  NOT NULL,
 *   school        VARCHAR(200)  NOT NULL,
 *   conforme_name VARCHAR(200)  NOT NULL,
 *   created_at    TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
 * );
 */