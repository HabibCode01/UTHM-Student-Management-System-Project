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
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASSWORD);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Base path for redirects
define('BASE_PATH', '/UTHM/');

// ✅ Check if user is logged in
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

// ✅ Check if user is admin
function is_admin() {
    return isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'admin';
}

// ✅ Check if user is student
function is_student() {
    return isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'student';
}

// ✅ Check if user is applicant
function is_applicant() {
    return isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'applicant';
}

// ✅ Redirect function
function redirect($url) {
    $base_path = dirname($_SERVER['SCRIPT_NAME']);
    if ($base_path !== '/') {
        $url = $base_path . '/' . ltrim($url, '/');
    }

    header("Location: $url");
    exit();
}
?>
