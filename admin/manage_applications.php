<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

// Only allow admin access
if (!is_admin()) {
    $_SESSION['message'] = "You don't have permission to access this page";
    $_SESSION['msg_type'] = "danger";
    redirect('/UTHM/index.php');
}

// Update application status
if (isset($_POST['update_status'])) {
    $id = $_POST['id'];
    $status = $_POST['status'];
    
    try {
        $stmt = $pdo->prepare("UPDATE applications SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
        
        $_SESSION['message'] = "Application status updated!";
        $_SESSION['msg_type'] = "success";
    } catch (PDOException $e) {
        $_SESSION['message'] = "Error: " . $e->getMessage();
        $_SESSION['msg_type'] = "danger";
    }
    
    redirect('manage_applications.php');
}

// Fetch all applications with user and course details
$stmt = $pdo->query("SELECT a.*, u.first_name, u.last_name, u.email, c.title AS course_title 
                     FROM applications a
                     JOIN users u ON a.user_id = u.id
                     JOIN courses c ON a.course_id = c.id");
$applications = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once '../includes/header.php';
?>

<div class="admin-panel">
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                <?php include 'sidebar.php'; ?>
            </div>
            <div class="col-lg-9">
                <div class="admin-content">
                    <h3 class="mb-4">Manage Applications</h3>
                    
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h4>All Applications</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Applicant</th>
                                            <th>Course</th>
                                            <th>Applied Date</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($applications as $app): ?>
                                        <tr>
                                            <td>#A<?php echo $app['id']; ?></td>
                                            <td>
                                                <?php echo $app['first_name'] . ' ' . $app['last_name']; ?><br>
                                                <small><?php echo $app['email']; ?></small>
                                            </td>
                                            <td><?php echo $app['course_title']; ?></td>
                                            <td><?php echo date('d M Y', strtotime($app['applied_at'])); ?></td>
                                            <td>
                                                <span class="badge bg-<?php 
                                                    switch($app['status']) {
                                                        case 'approved': echo 'success'; break;
                                                        case 'rejected': echo 'danger'; break;
                                                        default: echo 'warning';
                                                    }
                                                ?>">
                                                    <?php echo ucfirst($app['status']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#statusModal<?php echo $app['id']; ?>">
                                                    Update Status
                                                </button>
                                                <a href="view_application.php?id=<?php echo $app['id']; ?>" class="btn btn-sm btn-info">View</a>
                                            </td>
                                        </tr>
                                        
                                        <!-- Status Update Modal -->
                                        <div class="modal fade" id="statusModal<?php echo $app['id']; ?>" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Update Application Status</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <form method="POST">
                                                        <div class="modal-body">
                                                            <input type="hidden" name="id" value="<?php echo $app['id']; ?>">
                                                            <div class="mb-3">
                                                                <label class="form-label">Status</label>
                                                                <select class="form-select" name="status" required>
                                                                    <option value="pending" <?php echo ($app['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                                                                    <option value="approved" <?php echo ($app['status'] == 'approved') ? 'selected' : ''; ?>>Approved</option>
                                                                    <option value="rejected" <?php echo ($app['status'] == 'rejected') ? 'selected' : ''; ?>>Rejected</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                            <button type="submit" name="update_status" class="btn btn-primary">Update</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once '../includes/footer.php';
?>