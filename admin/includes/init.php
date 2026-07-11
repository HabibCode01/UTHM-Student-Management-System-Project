<?php
// Load core configurations
require_once __DIR__.'/config.php';

// Load authentication functions
require_once __DIR__.'/auth.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>