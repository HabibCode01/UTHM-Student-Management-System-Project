<?php
require_once '../includes/config.php';
require_once '../includes/header.php';

if (!is_admin()) {
    redirect('/UTHM/index.php');
}

// Get application statistics
$applicants = $pdo->query("SELECT COUNT(*) FROM users WHERE user_type = 'applicant'")->fetchColumn();
$students = $pdo->query("SELECT COUNT(*) FROM users WHERE user_type = 'student'")->fetchColumn();
$pending = $pdo->query("SELECT COUNT(*) FROM applications WHERE status = 'pending'")->fetchColumn();
$approved = $pdo->query("SELECT COUNT(*) FROM applications WHERE status = 'approved'")->fetchColumn();

// Get recent applicants
$recent_applicants = $pdo->query("
    SELECT u.id, u.first_name, u.last_name, u.email, u.created_at, p.name AS program
    FROM users u
    LEFT JOIN applications a ON u.id = a.user_id
    LEFT JOIN programs p ON a.program_id = p.id
    WHERE u.user_type = 'applicant'
    ORDER BY u.created_at DESC
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

// Get recent students
$recent_students = $pdo->query("
    SELECT u.id, u.first_name, u.last_name, u.email, u.student_id, u.current_semester
    FROM users u
    WHERE u.user_type = 'student'
    ORDER BY u.created_at DESC
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="section-title">Admin Dashboard</h2>
            <a href="students.php" class="btn btn-primary">
                <i class="fas fa-users me-2"></i> Manage Applications
            </a>
        </div>
        
        <!-- Stats Overview -->
        <div class="row mb-4">
            <div class="col-md-3 col-6 mb-4">
                <div class="card text-center border-primary shadow-sm">
                    <div class="card-body py-4">
                        <div class="display-5 fw-bold text-primary"><?= $applicants ?></div>
                        <div class="text-muted">Total Applicants</div>
                    </div>
                    <div class="card-footer bg-light py-2">
                        <small><a href="students.php">View Details</a></small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-6 mb-4">
                <div class="card text-center border-success shadow-sm">
                    <div class="card-body py-4">
                        <div class="display-5 fw-bold text-success"><?= $students ?></div>
                        <div class="text-muted">Active Students</div>
                    </div>
                    <div class="card-footer bg-light py-2">
                        <small><a href="students.php?filter=active">View Details</a></small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-6 mb-4">
                <div class="card text-center border-warning shadow-sm">
                    <div class="card-body py-4">
                        <div class="display-5 fw-bold text-warning"><?= $pending ?></div>
                        <div class="text-muted">Pending Applications</div>
                    </div>
                    <div class="card-footer bg-light py-2">
                        <small><a href="students.php?status=pending">View Details</a></small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-6 mb-4">
                <div class="card text-center border-info shadow-sm">
                    <div class="card-body py-4">
                        <div class="display-5 fw-bold text-info"><?= $approved ?></div>
                        <div class="text-muted">Approved Applications</div>
                    </div>
                    <div class="card-footer bg-light py-2">
                        <small><a href="students.php?status=approved">View Details</a></small>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <!-- Recent Applicants -->
            <div class="col-lg-6 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Recent Applicants</h4>
                        <a href="students.php" class="btn btn-sm btn-light">
                            <i class="fas fa-list me-1"></i> View All
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Program</th>
                                        <th>Applied</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (count($recent_applicants) > 0): ?>
                                        <?php foreach ($recent_applicants as $applicant): ?>
                                        <tr>
                                            <td>
                                                <a href="view_application.php?id=<?= $applicant['id'] ?>" class="text-decoration-none">
                                                    <?= $applicant['first_name'] ?> <?= $applicant['last_name'] ?>
                                                </a>
                                            </td>
                                            <td><?= $applicant['email'] ?></td>
                                            <td><?= $applicant['program'] ?? 'N/A' ?></td>
                                            <td><?= date('M d, Y', strtotime($applicant['created_at'])) ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4" class="text-center py-4">No recent applicants found</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Recent Students -->
            <div class="col-lg-6 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Recently Enrolled Students</h4>
                        <a href="students.php?filter=active" class="btn btn-sm btn-light">
                            <i class="fas fa-list me-1"></i> View All
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Name</th>
                                        <th>Student ID</th>
                                        <th>Email</th>
                                        <th>Semester</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (count($recent_students) > 0): ?>
                                        <?php foreach ($recent_students as $student): ?>
                                        <tr>
                                            <td>
                                                <a href="student_details.php?id=<?= $student['id'] ?>" class="text-decoration-none">
                                                    <?= $student['first_name'] ?> <?= $student['last_name'] ?>
                                                </a>
                                            </td>
                                            <td><?= $student['student_id'] ?></td>
                                            <td><?= $student['email'] ?></td>
                                            <td>Sem <?= $student['current_semester'] ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4" class="text-center py-4">No recent students found</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white">
                        <h4 class="mb-0">Quick Actions</h4>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-3 col-6">
                                <a href="students.php" class="card action-card h-100 text-decoration-none">
                                    <div class="card-body text-center p-4">
                                        <div class="icon-circle bg-primary mb-3 mx-auto">
                                            <i class="fas fa-users fa-2x text-white"></i>
                                        </div>
                                        <h5 class="mb-0">Manage Applications</h5>
                                    </div>
                                </a>
                            </div>
                            
                            <div class="col-md-3 col-6">
                                <a href="create_student.php" class="card action-card h-100 text-decoration-none">
                                    <div class="card-body text-center p-4">
                                        <div class="icon-circle bg-success mb-3 mx-auto">
                                            <i class="fas fa-user-plus fa-2x text-white"></i>
                                        </div>
                                        <h5 class="mb-0">Create Student</h5>
                                    </div>
                                </a>
                            </div>
                            
                            <div class="col-md-3 col-6">
                                <a href="programs.php" class="card action-card h-100 text-decoration-none">
                                    <div class="card-body text-center p-4">
                                        <div class="icon-circle bg-info mb-3 mx-auto">
                                            <i class="fas fa-book fa-2x text-white"></i>
                                        </div>
                                        <h5 class="mb-0">Manage Programs</h5>
                                    </div>
                                </a>
                            </div>
                            
                            <div class="col-md-3 col-6">
                                <a href="reports.php" class="card action-card h-100 text-decoration-none">
                                    <div class="card-body text-center p-4">
                                        <div class="icon-circle bg-warning mb-3 mx-auto">
                                            <i class="fas fa-chart-bar fa-2x text-white"></i>
                                        </div>
                                        <h5 class="mb-0">Generate Reports</h5>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- System Status -->
        <div class="row mt-4">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white">
                        <h4 class="mb-0">System Status</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="d-flex align-items-center">
                                    <div class="icon-circle bg-success me-3">
                                        <i class="fas fa-database fa-lg text-white"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-0">Database</h5>
                                        <p class="mb-0 text-success">Operational</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="d-flex align-items-center">
                                    <div class="icon-circle bg-success me-3">
                                        <i class="fas fa-server fa-lg text-white"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-0">Application Server</h5>
                                        <p class="mb-0 text-success">Operational</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center">
                                    <div class="icon-circle bg-success me-3">
                                        <i class="fas fa-envelope fa-lg text-white"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-0">Email System</h5>
                                        <p class="mb-0 text-success">Operational</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center">
                                    <div class="icon-circle bg-success me-3">
                                        <i class="fas fa-lock fa-lg text-white"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-0">Security</h5>
                                        <p class="mb-0 text-success">All Systems Secure</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-dark text-white">
                        <h4 class="mb-0">Recent Activity</h4>
                    </div>
                    <div class="card-body">
                        <div class="activity-timeline">
                            <div class="activity-item">
                                <div class="activity-badge bg-primary">
                                    <i class="fas fa-user-plus"></i>
                                </div>
                                <div class="activity-content">
                                    <h6>New Student Created</h6>
                                    <p>James Wilson enrolled in Computer Science</p>
                                    <small>10 minutes ago</small>
                                </div>
                            </div>
                            <div class="activity-item">
                                <div class="activity-badge bg-success">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div class="activity-content">
                                    <h6>Application Approved</h6>
                                    <p>Siti Abdullah's application approved</p>
                                    <small>1 hour ago</small>
                                </div>
                            </div>
                            <div class="activity-item">
                                <div class="activity-badge bg-info">
                                    <i class="fas fa-book"></i>
                                </div>
                                <div class="activity-content">
                                    <h6>New Program Added</h6>
                                    <p>Bachelor of Artificial Intelligence added</p>
                                    <small>3 hours ago</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .section-title {
        color: #0d6efd;
        border-bottom: 2px solid #0d6efd;
        padding-bottom: 10px;
        margin-bottom: 20px;
    }
    
    .icon-circle {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .action-card {
        transition: transform 0.3s, box-shadow 0.3s;
        border: none;
    }
    
    .action-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    
    .activity-timeline {
        position: relative;
        padding-left: 30px;
    }
    
    .activity-timeline::before {
        content: '';
        position: absolute;
        left: 11px;
        top: 5px;
        height: 95%;
        width: 2px;
        background: #e9ecef;
    }
    
    .activity-item {
        position: relative;
        margin-bottom: 20px;
    }
    
    .activity-badge {
        position: absolute;
        left: -30px;
        top: 0;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .activity-content {
        background: #f8f9fa;
        padding: 10px 15px;
        border-radius: 5px;
    }
    
    .activity-content h6 {
        margin-bottom: 5px;
    }
    
    .activity-content p {
        margin-bottom: 5px;
        font-size: 0.9rem;
    }
    
    .activity-content small {
        color: #6c757d;
        font-size: 0.8rem;
    }
</style>

<?php require_once '../includes/footer.php'; ?>