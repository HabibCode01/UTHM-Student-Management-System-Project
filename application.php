<?php
require_once 'includes/config.php';
require_once 'includes/header.php';

if (!is_logged_in() || !is_applicant()) {
    redirect('index.php');
}

// Get application data
$stmt = $pdo->prepare("
    SELECT a.*, p.name AS program_name 
    FROM applications a
    JOIN programs p ON a.program_id = p.id
    WHERE a.user_id = ?
");
$stmt->execute([$_SESSION['user_id']]);
$application = $stmt->fetch(PDO::FETCH_ASSOC);

// Get application status
$status_class = [
    'pending' => 'bg-warning',
    'approved' => 'bg-success',
    'rejected' => 'bg-danger'
][$application['status']] ?? 'bg-secondary';
?>

<section class="py-5">
    <div class="container">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="mb-0">My Application</h2>
                    <span class="badge <?= $status_class ?> p-2 text-uppercase">
                        <?= $application['status'] ?>
                    </span>
                </div>
            </div>
            <div class="card-body">
                <?php if ($application): ?>
                <div class="alert alert-info">
                    <h4>Application Status: <?= ucfirst($application['status']) ?></h4>
                    <p><?= application_status_message($application['status']) ?></p>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h4>Application Details</h4>
                            </div>
                            <div class="card-body">
                                <ul class="list-group">
                                    <li class="list-group-item d-flex justify-content-between">
                                        <strong>Application ID:</strong>
                                        <span>APP-<?= str_pad($application['id'], 5, '0', STR_PAD_LEFT) ?></span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <strong>Program:</strong>
                                        <span><?= $application['program_name'] ?></span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <strong>Applied Date:</strong>
                                        <span><?= date('M d, Y', strtotime($application['applied_at'])) ?></span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <strong>Application Type:</strong>
                                        <span><?= ucfirst($application['application_type']) ?></span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h4>Next Steps</h4>
                            </div>
                            <div class="card-body">
                                <ol>
                                    <?= application_next_steps($application['status']) ?>
                                </ol>
                                
                                <?php if ($application['status'] === 'pending'): ?>
                                <a href="#" class="btn btn-primary mt-3">Upload Additional Documents</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Application Timeline -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h4>Application Timeline</h4>
                    </div>
                    <div class="card-body">
                        <div class="timeline">
                            <div class="timeline-item active">
                                <div class="timeline-icon bg-primary">
                                    <i class="fas fa-file-alt"></i>
                                </div>
                                <div class="timeline-content">
                                    <h5>Application Submitted</h5>
                                    <p>Your application has been received</p>
                                    <small><?= date('M d, Y', strtotime($application['applied_at'])) ?></small>
                                </div>
                            </div>
                            
                            <div class="timeline-item <?= $application['status'] !== 'pending' ? 'active' : '' ?>">
                                <div class="timeline-icon bg-<?= $application['status'] !== 'pending' ? 'primary' : 'secondary' ?>">
                                    <i class="fas fa-search"></i>
                                </div>
                                <div class="timeline-content">
                                    <h5>Under Review</h5>
                                    <p>Your application is being reviewed by the admissions team</p>
                                    <small>
                                        <?= $application['status'] !== 'pending' ? 
                                            date('M d, Y', strtotime($application['reviewed_at'])) : 'Pending' ?>
                                    </small>
                                </div>
                            </div>
                            
                            <div class="timeline-item <?= $application['status'] === 'approved' || $application['status'] === 'rejected' ? 'active' : '' ?>">
                                <div class="timeline-icon bg-<?= $application['status'] === 'approved' ? 'success' : ($application['status'] === 'rejected' ? 'danger' : 'secondary') ?>">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div class="timeline-content">
                                    <h5>Decision Made</h5>
                                    <p>Your application has been <?= $application['status'] ?></p>
                                    <small>
                                        <?= $application['status'] === 'approved' || $application['status'] === 'rejected' ? 
                                            date('M d, Y', strtotime($application['decided_at'])) : 'Pending' ?>
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                <div class="alert alert-warning">
                    <h4>No Application Found</h4>
                    <p>You haven't submitted an application yet. Please complete your application to proceed.</p>
                    <a href="admissions.php" class="btn btn-primary">Start Application</a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<style>
    .timeline {
        position: relative;
        padding-left: 30px;
    }
    .timeline-item {
        position: relative;
        padding-bottom: 30px;
    }
    .timeline-item:last-child {
        padding-bottom: 0;
    }
    .timeline-icon {
        position: absolute;
        left: -50px;
        top: 0;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
    }
    .timeline-content {
        padding: 15px;
        border-radius: 5px;
        background: #f8f9fa;
    }
    .timeline-item.active .timeline-content {
        background: #e9f7fe;
        border-left: 3px solid #0d6efd;
    }
</style>

<?php 
// Helper functions
function application_status_message($status) {
    switch ($status) {
        case 'pending':
            return 'Your application is currently under review. Our admissions team will evaluate your documents and make a decision within 5-7 business days.';
        case 'approved':
            return 'Congratulations! Your application has been approved. Please complete the enrollment process to become an official UTHM student.';
        case 'rejected':
            return 'After careful review, we regret to inform you that your application has not been approved at this time.';
        default:
            return 'Your application is being processed.';
    }
}

function application_next_steps($status) {
    switch ($status) {
        case 'pending':
            return '
                <li>Application under review (5-7 business days)</li>
                <li>Receive admission decision via email</li>
                <li>Accept offer and pay registration fee</li>
                <li>Complete student onboarding</li>
            ';
        case 'approved':
            return '
                <li>Accept admission offer</li>
                <li>Pay registration fee</li>
                <li>Complete student profile</li>
                <li>Register for courses</li>
            ';
        case 'rejected':
            return '
                <li>Review decision details</li>
                <li>Consider alternative programs</li>
                <li>Contact admissions office for feedback</li>
                <li>Reapply in next intake period</li>
            ';
        default:
            return '
                <li>Complete your application</li>
                <li>Submit required documents</li>
                <li>Wait for application review</li>
            ';
    }
}

require_once 'includes/footer.php'; 
?>