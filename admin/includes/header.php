<?php
// MUST be at the very top - load dependencies first
require_once __DIR__.'/init.php';  // or require_once 'includes/init.php' depending on your structure
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UTHM - Universiti Tun Hussein Onn Malaysia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Notification Area -->
    <?php if (isset($_SESSION['message'])): ?>
        <div class="floating-notification">
            <div class="alert alert-<?php echo $_SESSION['msg_type']; ?> alert-dismissible fade show" role="alert">
                <?php 
                    echo $_SESSION['message']; 
                    unset($_SESSION['message']);
                    unset($_SESSION['msg_type']);
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    <?php endif; ?>

 <!-- Replace the entire navbar section in header.php -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand" href="/UTHM/index.php">
            <img src="assets/images/logo-uthm-web.png" alt="Logo">
            Universiti Tun Hussein Onn Malaysia
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>" href="/UTHM/index.php">Home</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="academicsDropdown" role="button" data-bs-toggle="dropdown">
                        Academics
                    </a>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="/UTHM/courses.php">Programmes</a>
                        <a class="dropdown-item" href="/UTHM/research.php">Research</a>
                        <a class="dropdown-item" href="/UTHM/faculties.php">Faculties</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="/UTHM/postgraduate.php">Postgraduate Studies</a>
                    </div>
                </li>
                
                <!-- Dynamic Admissions Link -->
                <?php if (is_logged_in()): ?>
                    <?php if (is_admin()): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'admin_dashboard.php' ? 'active' : '' ?>" href="/UTHM/admin/dashboard.php">Manage Applications</a>
                        </li>
                    <?php elseif (is_student()): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'student_dashboard.php' ? 'active' : '' ?>" href="/UTHM/student_dashboard.php">Student Portal</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'application.php' ? 'active' : '' ?>" href="/UTHM/application.php">My Application</a>
                        </li>
                    <?php endif; ?>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'admissions.php' ? 'active' : '' ?>" href="/UTHM/admissions.php">Admissions</a>
                    </li>
                <?php endif; ?>
                
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'campus-life.php' ? 'active' : '' ?>" href="/UTHM/campus-life.php">Campus Life</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : '' ?>" href="/UTHM/about.php">About UTHM</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : '' ?>" href="/UTHM/contact.php">Contact</a>
                </li>
                
                <?php if (is_logged_in()): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user me-1"></i> <?= $_SESSION['first_name'] ?>
                        </a>
                        <div class="dropdown-menu">
                            <?php if (is_admin()): ?>
                                <a class="dropdown-item" href="/UTHM/admin/dashboard.php"><i class="fas fa-tachometer-alt me-2"></i> Admin Dashboard</a>
                            <?php elseif (is_student()): ?>
                                <a class="dropdown-item" href="/UTHM/student_dashboard.php"><i class="fas fa-graduation-cap me-2"></i> Student Portal</a>
                            <?php else: ?>
                                <a class="dropdown-item" href="/UTHM/application.php"><i class="fas fa-file-alt me-2"></i> My Application</a>
                            <?php endif; ?>
                            
                            <a class="dropdown-item" href="/UTHM/profile.php"><i class="fas fa-user me-2"></i> Profile</a>
                            <a class="dropdown-item" href="/UTHM/settings.php"><i class="fas fa-cog me-2"></i> Settings</a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
                        </div>
                    </li>
                <?php else: ?>
                    <li class="nav-item ms-2">
                        <a class="btn btn-uthm-outline" href="/UTHM/login.php">Login</a>
                    </li>
                    <li class="nav-item ms-2 d-none d-lg-block">
                        <a class="btn btn-uthm" href="/UTHM/signup.php">Sign Up</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>