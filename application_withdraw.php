<?php
require_once 'includes/config.php';

if (!is_logged_in() || $_SESSION['user_type'] !== 'applicant') {
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $application_id = $_POST['application_id'] ?? 0;
    
    try {
        $stmt = $pdo->prepare("
            UPDATE applications 
            SET status = 'withdrawn', decided_at = NOW(), notes = CONCAT(notes, '\n\nWithdrawn by applicant on ', NOW())
            WHERE id = ? AND user_id = ? AND status = 'pending'
        ");
        $stmt->execute([$application_id, $_SESSION['user_id']]);
        
        if ($stmt->rowCount() > 0) {
            $_SESSION['success'] = "Application has been withdrawn successfully.";
        } else {
            $_SESSION['error'] = "Unable to withdraw application. It may have already been processed.";
        }
    } catch (PDOException $e) {
        $_SESSION['error'] = "Error withdrawing application: " . $e->getMessage();
    }
}

redirect('application_status.php');