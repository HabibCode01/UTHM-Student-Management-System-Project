<div class="sidebar">
    <h4 class="mb-4">Admin Dashboard</h4>
    <div class="sidebar-menu">
        <a href="dashboard.php" <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'class="active"' : ''; ?>>
            <i class="fas fa-tachometer-alt me-2"></i> Dashboard
        </a>
        <a href="manage_users.php" <?php echo basename($_SERVER['PHP_SELF']) == 'manage_users.php' ? 'class="active"' : ''; ?>>
            <i class="fas fa-user-graduate me-2"></i> Students
        </a>
        <a href="manage_courses.php" <?php echo basename($_SERVER['PHP_SELF']) == 'manage_courses.php' ? 'class="active"' : ''; ?>>
            <i class="fas fa-book me-2"></i> Courses
        </a>
        <a href="manage_applications.php" <?php echo basename($_SERVER['PHP_SELF']) == 'manage_applications.php' ? 'class="active"' : ''; ?>>
            <i class="fas fa-file-alt me-2"></i> Applications
        </a>
        <a href="#">
            <i class="fas fa-calendar-alt me-2"></i> Events
        </a>
        <a href="#">
            <i class="fas fa-newspaper me-2"></i> News
        </a>
        <a href="#">
            <i class="fas fa-cog me-2"></i> Settings
        </a>
        <a href="../logout.php">
            <i class="fas fa-sign-out-alt me-2"></i> Logout
        </a>
    </div>
</div>