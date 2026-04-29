<?php
// config/db.php

$host = 'localhost';
$db   = 'cis1';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

// If you are using a different port (e.g., 3307), change it here:
$dsn = "mysql:host=$host;port=3307;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // In production, you would log this and show a generic message
    die("Database connection failed: " . $e->getMessage());
}
?>
