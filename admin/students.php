<?php
// admin/students.php
require_once '../includes/config.php';
require_once '../includes/header.php';

if (!is_admin()) {
    redirect('index.php');
}

// Promote applicant to student
if (isset($_POST['promote'])) {
    $user_id = $_POST['user_id'];
    $student_id = 'STD' . date('Y') . str_pad($user_id, 5, '0', STR_PAD_LEFT);
    
    $stmt = $pdo->prepare("UPDATE users 
                          SET user_type = 'student', 
                              student_id = ?,
                              current_semester = 1
                          WHERE id = ?");
    $stmt->execute([$student_id, $user_id]);
    
    $_SESSION['message'] = "User promoted to student successfully!";
    $_SESSION['msg_type'] = "success";
}

// Get all applicants
$stmt = $pdo->query("SELECT * FROM users WHERE user_type = 'applicant'");
$applicants = $stmt->fetchAll();
?>
<section class="py-5">
    <div class="container">
        <h2 class="section-title">Student Management</h2>
        
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h4>Applicant List</h4>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Applied Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($applicants as $applicant): ?>
                        <tr>
                            <td><?= $applicant['id'] ?></td>
                            <td><?= $applicant['first_name'] ?> <?= $applicant['last_name'] ?></td>
                            <td><?= $applicant['email'] ?></td>
                            <td><?= date('M d, Y', strtotime($applicant['created_at'])) ?></td>
                            <td>
                                <form method="POST" style="display:inline">
                                    <input type="hidden" name="user_id" value="<?= $applicant['id'] ?>">
                                    <button type="submit" name="promote" class="btn btn-success btn-sm">
                                        Promote to Student
                                    </button>
                                </form>
                                <a href="view_application.php?id=<?= $applicant['id'] ?>" class="btn btn-primary btn-sm">
                                    View Application
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Existing Students -->
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4>Current Students</h4>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Name</th>
                            <th>Semester</th>
                            <th>Credits</th>
                            <th>CGPA</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $stmt = $pdo->query("SELECT * FROM users WHERE user_type = 'student'");
                        while ($student = $stmt->fetch()): ?>
                        <tr>
                            <td><?= $student['student_id'] ?></td>
                            <td><?= $student['first_name'] ?> <?= $student['last_name'] ?></td>
                            <td>Semester <?= $student['current_semester'] ?></td>
                            <td><?= $student['total_credits'] ?></td>
                            <td><?= $student['cgpa'] ?></td>
                            <td>
                                <a href="edit_student.php?id=<?= $student['id'] ?>" class="btn btn-sm btn-warning">
                                    Edit
                                </a>
                                <a href="student_details.php?id=<?= $student['id'] ?>" class="btn btn-sm btn-info">
                                    Details
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>