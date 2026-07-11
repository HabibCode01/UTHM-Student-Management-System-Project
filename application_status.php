<?php
require_once 'includes/config.php';
require_once 'includes/header.php';

if (!is_logged_in() || $_SESSION['user_type'] !== 'applicant') {
    redirect('index.php');
}

// Get applicant's applications
$stmt = $pdo->prepare("
    SELECT a.*, p.name AS program_name, p.faculty AS program_faculty
    FROM applications a
    JOIN programs p ON a.program_id = p.id
    WHERE a.user_id = ?
    ORDER BY a.applied_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$applications = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="section-title">My Applications</h2>
            <a href="application_form.php" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i> New Application
            </a>
        </div>
        
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= $_SESSION['success'] ?></div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>
        
        <?php if (empty($applications)): ?>
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="fas fa-file-alt fa-4x text-muted mb-4"></i>
                    <h4>No Applications Found</h4>
                    <p class="text-muted">You haven't submitted any applications yet.</p>
                    <a href="application_form.php" class="btn btn-primary mt-3">
                        <i class="fas fa-plus me-2"></i> Start New Application
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Application ID</th>
                                    <th>Program</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                    <th>Applied Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($applications as $app): ?>
                                <tr>
                                    <td>APP<?= str_pad($app['id'], 5, '0', STR_PAD_LEFT) ?></td>
                                    <td>
                                        <strong><?= htmlspecialchars($app['program_name']) ?></strong><br>
                                        <small class="text-muted"><?= htmlspecialchars($app['program_faculty']) ?></small>
                                    </td>
                                    <td><?= ucfirst($app['application_type']) ?></td>
                                    <td>
                                        <span class="badge bg-<?= 
                                            $app['status'] === 'approved' ? 'success' : 
                                            ($app['status'] === 'rejected' ? 'danger' : 'warning')
                                        ?>">
                                            <?= ucfirst($app['status']) ?>
                                        </span>
                                    </td>
                                    <td><?= date('d M Y', strtotime($app['applied_at'])) ?></td>
                                    <td>
                                        <a href="application_view.php?id=<?= $app['id'] ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>