<?php
require_once 'includes/config.php';
require_once 'includes/header.php';

if (!is_student() || !isset($_POST['courses'])) {
    redirect('index.php');
}

try {
    $pdo->beginTransaction();
    
    $current_semester = $_SESSION['current_semester'] ?? 1;
    $user_id = $_SESSION['user_id'];
    
    foreach ($_POST['courses'] as $course_id) {
        // Get course credits
        $stmt = $pdo->prepare("SELECT credits FROM courses WHERE id = ?");
        $stmt->execute([$course_id]);
        $credits = $stmt->fetchColumn();
        
        // Insert enrollment
        $stmt = $pdo->prepare("
            INSERT INTO enrollments (user_id, course_id, semester, credits)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$user_id, $course_id, $current_semester, $credits]);
    }
    
    $pdo->commit();
    $_SESSION['success'] = "Course registration successful!";
} catch (PDOException $e) {
    $pdo->rollBack();
    $_SESSION['error'] = "Registration failed: " . $e->getMessage();
}

redirect('course_registration.php');