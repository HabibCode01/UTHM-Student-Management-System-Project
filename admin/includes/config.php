<?php
// Start session
session_start();

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'uthm_db');
define('DB_USER', 'root');
define('DB_PASSWORD', '');

// Create database connection
try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASSWORD);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: ".$e->getMessage());
}

// Base path for redirects
define('BASE_PATH', '/UTHM/');
?>