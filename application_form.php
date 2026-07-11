<?php
require_once 'includes/config.php';
require_once 'includes/header.php';

// Redirect if not logged in or not an applicant
if (!is_logged_in() || $_SESSION['user_type'] !== 'applicant') {
    redirect('index.php');
}

// Get applicant data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$applicant = $stmt->fetch(PDO::FETCH_ASSOC);

// Get available programs
$programs = $pdo->query("SELECT * FROM programs")->fetchAll();

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();
        
        $program_id = $_POST['program_id'];
        $application_type = $_POST['application_type'];
        $spm_results = $_POST['spm_results'];
        $stpm_results = $_POST['stpm_results'];
        $other_qualifications = $_POST['other_qualifications'];
        
        // Validate program
        $valid_program_ids = array_column($programs, 'id');
        if (!in_array($program_id, $valid_program_ids)) {
            throw new Exception("Invalid program selected");
        }
        
        // Check if already applied
        $stmt = $pdo->prepare("
            SELECT id FROM applications 
            WHERE user_id = ? AND program_id = ? AND status != 'rejected'
        ");
        $stmt->execute([$_SESSION['user_id'], $program_id]);
        
        if ($stmt->rowCount() > 0) {
            throw new Exception("You have already applied to this program");
        }
        
        // Create application
        $stmt = $pdo->prepare("
            INSERT INTO applications 
            (user_id, program_id, status, application_type, applied_at, notes)
            VALUES (?, ?, 'pending', ?, NOW(), ?)
        ");
        $stmt->execute([
            $_SESSION['user_id'],
            $program_id,
            $application_type,
            "SPM: $spm_results\nSTPM: $stpm_results\nOther: $other_qualifications"
        ]);
        
        // Handle document uploads
        $application_id = $pdo->lastInsertId();
        $upload_dir = "uploads/applications/{$application_id}/";
        
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        $uploaded_files = [];
        foreach ($_FILES as $field => $file) {
            if ($file['error'] === UPLOAD_ERR_OK) {
                $file_ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $filename = "{$field}.{$file_ext}";
                $filepath = $upload_dir . $filename;
                
                if (move_uploaded_file($file['tmp_name'], $filepath)) {
                    $uploaded_files[$field] = $filepath;
                }
            }
        }
        
        $pdo->commit();
        $_SESSION['success'] = "Application submitted successfully!";
        redirect('application_status.php');
        
    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['error'] = "Application failed: " . $e->getMessage();
        redirect('application_form.php');
    }
}
?>

<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="section-title">New Application</h2>
            <a href="application_status.php" class="btn btn-outline-primary">
                <i class="fas fa-list me-2"></i> View My Applications
            </a>
        </div>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?= $_SESSION['error'] ?></div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4>Application Form</h4>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5 class="mb-3">Personal Information</h5>
                            <div class="mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" class="form-control" 
                                       value="<?= htmlspecialchars($applicant['first_name'] . ' ' . $applicant['last_name']) ?>" 
                                       readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" 
                                       value="<?= htmlspecialchars($applicant['email']) ?>" 
                                       readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" 
                                       value="<?= htmlspecialchars($applicant['phone'] ?? '') ?>" 
                                       readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h5 class="mb-3">Program Selection</h5>
                            <div class="mb-3">
                                <label class="form-label">Program *</label>
                                <select class="form-select" name="program_id" required>
                                    <option value="">Select a program</option>
                                    <?php foreach ($programs as $program): ?>
                                    <option value="<?= $program['id'] ?>">
                                        <?= htmlspecialchars($program['name']) ?> (<?= $program['faculty'] ?>)
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Application Type *</label>
                                <select class="form-select" name="application_type" required>
                                    <option value="">Select type</option>
                                    <option value="undergraduate">Undergraduate</option>
                                    <option value="postgraduate">Postgraduate</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <h5 class="mb-3">Academic Qualifications</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">SPM Results *</label>
                                <input type="text" class="form-control" name="spm_results" required
                                       placeholder="e.g. 5A, 3B, 1C">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">STPM/Equivalent Results *</label>
                                <input type="text" class="form-control" name="stpm_results" required
                                       placeholder="e.g. CGPA 3.42">
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Other Qualifications</label>
                                <textarea class="form-control" name="other_qualifications" rows="3"
                                          placeholder="Diplomas, certificates, etc."></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <h5 class="mb-3">Supporting Documents</h5>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">SPM Certificate *</label>
                                <input type="file" class="form-control" name="spm_cert" accept=".pdf,.jpg,.jpeg,.png" required>
                                <small class="text-muted">PDF, JPG, or PNG (max 2MB)</small>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">STPM/Diploma Certificate *</label>
                                <input type="file" class="form-control" name="stpm_cert" accept=".pdf,.jpg,.jpeg,.png" required>
                                <small class="text-muted">PDF, JPG, or PNG (max 2MB)</small>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Identification Document *</label>
                                <input type="file" class="form-control" name="id_document" accept=".pdf,.jpg,.jpeg,.png" required>
                                <small class="text-muted">IC/Passport (max 2MB)</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Other Relevant Documents</label>
                                <input type="file" class="form-control" name="other_docs" accept=".pdf,.jpg,.jpeg,.png">
                                <small class="text-muted">Optional supporting documents</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Passport Photo *</label>
                                <input type="file" class="form-control" name="photo" accept=".jpg,.jpeg,.png" required>
                                <small class="text-muted">JPG or PNG (max 1MB)</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" id="declaration" required>
                        <label class="form-check-label" for="declaration">
                            I declare that all information provided is true and accurate. I understand that providing false information may result in the rejection of my application.
                        </label>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="reset" class="btn btn-outline-secondary me-md-2">
                            <i class="fas fa-undo me-2"></i> Reset Form
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane me-2"></i> Submit Application
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>