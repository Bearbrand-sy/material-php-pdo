<?php
session_start();

// Email configuration (for verification)
define('MAIL_FROM', 'noreply@yourdomain.com');
define('BASE_URL', 'http://localhost/material-php-pdo');

$host = 'localhost';
$dbname = 'sample_php_pdo';
$username = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}
?>