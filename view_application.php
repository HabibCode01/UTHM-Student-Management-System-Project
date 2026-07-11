<?php
require_once 'includes/config.php';
require_once 'includes/header.php';
require_once 'includes/auth.php';

if (!is_logged_in() || !is_admin()) {
    redirect('index.php');
}

$id = $_GET['id'] ?? null;

if (!$id) {
    redirect('students.php');
}

// Fetch application details
$stmt = $pdo->prepare("
    SELECT a.*, u.first_name, u.last_name, u.email, u.phone, 
           u.address, u.created_at, p.name AS program_name
    FROM applications a
    JOIN users u ON a.user_id = u.id
    JOIN programs p ON a.program_id = p.id
    WHERE a.id = ?
");
$stmt->execute([$id]);
$application = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$application) {
    redirect('students.php');
}
?>

<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="section-title">Application Details</h2>
            <a href="students.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-2"></i> Back to Applications
            </a>
        </div>
        
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h4>Application #APP-<?= str_pad($application['id'], 5, '0', STR_PAD_LEFT) ?></h4>
                    <span class="badge bg-<?= 
                        $application['status'] === 'approved' ? 'success' : 
                        ($application['status'] === 'rejected' ? 'danger' : 'warning') 
                    ?> p-2">
                        <?= ucfirst($application['status']) ?>
                    </span>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5>Applicant Information</h5>
                        <ul class="list-group">
                            <li class="list-group-item d-flex justify-content-between">
                                <span class="fw-bold">Name:</span>
                                <span><?= $application['first_name'] ?> <?= $application['last_name'] ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span class="fw-bold">Email:</span>
                                <span><?= $application['email'] ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span class="fw-bold">Phone:</span>
                                <span><?= $application['phone'] ?></span>
                            </li>
                            <li class="list-group-item">
                                <span class="fw-bold">Address:</span>
                                <p><?= $application['address'] ?></p>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="col-md-6">
                        <h5>Application Details</h5>
                        <ul class="list-group">
                            <li class="list-group-item d-flex justify-content-between">
                                <span class="fw-bold">Applied Program:</span>
                                <span><?= $application['program_name'] ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span class="fw-bold">Application Date:</span>
                                <span><?= date('M d, Y', strtotime($application['applied_at'])) ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span class="fw-bold">Application Type:</span>
                                <span><?= ucfirst($application['application_type']) ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span class="fw-bold">Status:</span>
                                <span class="badge bg-<?= 
                                    $application['status'] === 'approved' ? 'success' : 
                                    ($application['status'] === 'rejected' ? 'danger' : 'warning') 
                                ?>">
                                    <?= ucfirst($application['status']) ?>
                                </span>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <h5 class="mt-4">Documents</h5>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="card">
                            <div class="card-body text-center">
                                <i class="fas fa-file-pdf fa-3x text-danger mb-3"></i>
                                <h6>Academic Transcript</h6>
                                <a href="#" class="btn btn-sm btn-outline-danger">Download</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card">
                            <div class="card-body text-center">
                                <i class="fas fa-file-pdf fa-3x text-danger mb-3"></i>
                                <h6>Identification Document</h6>
                                <a href="#" class="btn btn-sm btn-outline-danger">Download</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body text-center">
                                <i class="fas fa-file-pdf fa-3x text-danger mb-3"></i>
                                <h6>Personal Statement</h6>
                                <a href="#" class="btn btn-sm btn-outline-danger">Download</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4">
                    <h5>Application Notes</h5>
                    <div class="card">
                        <div class="card-body">
                            <p><?= $application['notes'] ? nl2br($application['notes']) : 'No additional notes' ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <div class="d-flex justify-content-between">
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#approveModal">
                        <i class="fas fa-check me-2"></i> Approve Application
                    </button>
                    <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal">
                        <i class="fas fa-times me-2"></i> Reject Application
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Approve Modal -->
<div class="modal fade" id="approveModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Approve Application</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="update_application.php" method="POST">
                <input type="hidden" name="id" value="<?= $application['id'] ?>">
                <input type="hidden" name="status" value="approved">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Notes (Optional)</label>
                        <textarea class="form-control" name="notes" rows="3"></textarea>
                    </div>
                    <p>Are you sure you want to approve this application?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Approve Application</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Reject Application</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="update_application.php" method="POST">
                <input type="hidden" name="id" value="<?= $application['id'] ?>">
                <input type="hidden" name="status" value="rejected">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Reason for Rejection</label>
                        <textarea class="form-control" name="notes" rows="3" required></textarea>
                    </div>
                    <p>Are you sure you want to reject this application?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Reject Application</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>