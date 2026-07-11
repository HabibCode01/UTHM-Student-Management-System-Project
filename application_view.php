<?php
require_once 'includes/config.php';
require_once 'includes/header.php';

if (!is_logged_in() || $_SESSION['user_type'] !== 'applicant') {
    redirect('index.php');
}

$application_id = $_GET['id'] ?? 0;

// Get application details
$stmt = $pdo->prepare("
    SELECT a.*, p.name AS program_name, p.faculty AS program_faculty, 
           p.duration AS program_duration, p.description AS program_description,
           u.first_name, u.last_name, u.email, u.phone
    FROM applications a
    JOIN programs p ON a.program_id = p.id
    JOIN users u ON a.user_id = u.id
    WHERE a.id = ? AND a.user_id = ?
");
$stmt->execute([$application_id, $_SESSION['user_id']]);
$application = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$application) {
    $_SESSION['error'] = "Application not found";
    redirect('application_status.php');
}

// Get documents directory
$documents_dir = "uploads/applications/{$application_id}/";
$documents = [];
if (is_dir($documents_dir)) {
    $files = scandir($documents_dir);
    foreach ($files as $file) {
        if ($file !== '.' && $file !== '..') {
            $documents[$file] = $documents_dir . $file;
        }
    }
}
?>

<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="section-title">Application Details</h2>
            <a href="application_status.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-2"></i> Back to Applications
            </a>
        </div>
        
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h4>Application Summary</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h5>Application Information</h5>
                        <ul class="list-group list-group-flush mb-4">
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Application ID:</span>
                                <span>APP<?= str_pad($application['id'], 5, '0', STR_PAD_LEFT) ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Status:</span>
                                <span class="badge bg-<?= 
                                    $application['status'] === 'approved' ? 'success' : 
                                    ($application['status'] === 'rejected' ? 'danger' : 'warning')
                                ?>">
                                    <?= ucfirst($application['status']) ?>
                                </span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Applied Date:</span>
                                <span><?= date('d M Y H:i', strtotime($application['applied_at'])) ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Last Updated:</span>
                                <span><?= $application['decided_at'] ? date('d M Y H:i', strtotime($application['decided_at'])) : 'Pending' ?></span>
                            </li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h5>Program Information</h5>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Program:</span>
                                <span><?= htmlspecialchars($application['program_name']) ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Faculty:</span>
                                <span><?= htmlspecialchars($application['program_faculty']) ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Duration:</span>
                                <span><?= htmlspecialchars($application['program_duration']) ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Type:</span>
                                <span><?= ucfirst($application['application_type']) ?></span>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <?php if ($application['notes']): ?>
                    <div class="mt-4">
                        <h5>Review Notes</h5>
                        <div class="card bg-light">
                            <div class="card-body">
                                <?= nl2br(htmlspecialchars($application['notes'])) ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h4>Applicant Information</h4>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Name:</span>
                                <span><?= htmlspecialchars($application['first_name'] . ' ' . $application['last_name']) ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Email:</span>
                                <span><?= htmlspecialchars($application['email']) ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Phone:</span>
                                <span><?= htmlspecialchars($application['phone'] ?? 'Not provided') ?></span>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4>Academic Qualifications</h4>
                    </div>
                    <div class="card-body">
                        <?php
                        $notes = explode("\n", $application['notes']);
                        foreach ($notes as $note):
                            if (strpos($note, ':') !== false):
                                list($label, $value) = explode(':', $note, 2);
                        ?>
                            <div class="mb-3">
                                <h6><?= htmlspecialchars(trim($label)) ?></h6>
                                <p><?= htmlspecialchars(trim($value)) ?></p>
                            </div>
                        <?php
                            endif;
                        endforeach;
                        ?>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4>Supporting Documents</h4>
                    </div>
                    <div class="card-body">
                        <?php if (empty($documents)): ?>
                            <div class="alert alert-info">
                                No documents uploaded with this application.
                            </div>
                        <?php else: ?>
                            <ul class="list-group">
                                <?php foreach ($documents as $filename => $filepath): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <?= htmlspecialchars($filename) ?>
                                    <a href="<?= $filepath ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-download"></i> Download
                                    </a>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>
                
                <?php if ($application['status'] === 'pending'): ?>
                    <div class="card mt-4">
                        <div class="card-header bg-warning text-white">
                            <h4>Application Actions</h4>
                        </div>
                        <div class="card-body">
                            <button class="btn btn-outline-danger w-100" data-bs-toggle="modal" data-bs-target="#withdrawModal">
                                <i class="fas fa-times-circle me-2"></i> Withdraw Application
                            </button>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Withdraw Application Modal -->
<div class="modal fade" id="withdrawModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Withdraw Application</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to withdraw this application?</p>
                <p class="fw-bold">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form method="POST" action="application_withdraw.php" class="d-inline">
                    <input type="hidden" name="application_id" value="<?= $application['id'] ?>">
                    <button type="submit" class="btn btn-danger">Withdraw Application</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>