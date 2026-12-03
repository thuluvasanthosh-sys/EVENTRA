<?php
// =====================================================
//  Eventra — MySQL database connection
// =====================================================
//  Step 1: open phpMyAdmin and import "database.sql"
//          (this creates the "eventra" database + tables + seed data)
//  Step 2: edit the four constants below if your MySQL
//          credentials are different (XAMPP default is shown)
// =====================================================

define('DB_HOST', 'localhost');
define('DB_NAME', 'eventra');
define('DB_USER', 'root');
define('DB_PASS', '');           // XAMPP default = empty password

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die(
        '<h2 style="font-family:sans-serif;color:#c00">Database connection failed</h2>' .
        '<p style="font-family:sans-serif">' . htmlspecialchars($e->getMessage()) . '</p>' .
        '<p style="font-family:sans-serif">Make sure MySQL is running and that you have imported ' .
        '<code>event-management/database.sql</code> in phpMyAdmin.</p>'
    );
}
