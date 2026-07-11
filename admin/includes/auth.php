<?php
require_once 'config.php';

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function is_admin() {
    return is_logged_in() && $_SESSION['user_type'] === 'admin';
}

function is_student() {
    return is_logged_in() && $_SESSION['user_type'] === 'student';
}

function is_applicant() {
    return is_logged_in() && $_SESSION['user_type'] === 'applicant';
}

function redirect($url) {
    $base_path = dirname($_SERVER['SCRIPT_NAME']);
    if ($base_path !== '/') {
        $url = $base_path.'/'.ltrim($url, '/');
    }
    header("Location: $url");
    exit();
}
?>