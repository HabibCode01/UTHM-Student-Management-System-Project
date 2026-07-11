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

// Fetch student details
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student || $student['user_type'] !== 'student') {
    redirect('students.php');
}

// Update student details
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $program = $_POST['program'];
    $semester = $_POST['semester'];
    $credits = $_POST['credits'];
    $cgpa = $_POST['cgpa'];
    
    try {
        $stmt = $pdo->prepare("
            UPDATE users SET 
                first_name = ?,
                last_name = ?,
                email = ?,
                phone = ?,
                address = ?,
                program = ?,
                current_semester = ?,
                total_credits = ?,
                cgpa = ?
            WHERE id = ?
        ");
        $stmt->execute([
            $first_name, $last_name, $email, $phone, $address,
            $program, $semester, $credits, $cgpa, $id
        ]);
        
        $_SESSION['message'] = "Student details updated successfully!";
        $_SESSION['msg_type'] = "success";
        redirect("student_details.php?id=$id");
    } catch (PDOException $e) {
        $_SESSION['message'] = "Error: " . $e->getMessage();
        $_SESSION['msg_type'] = "danger";
    }
}
?>

<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="section-title">Edit Student Details</h2>
            <a href="student_details.php?id=<?= $id ?>" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-2"></i> Back to Student
            </a>
        </div>
        
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4><?= $student['first_name'] ?> <?= $student['last_name'] ?> (<?= $student['student_id'] ?>)</h4>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="mb-4">Personal Information</h5>
                            
                            <div class="mb-3">
                                <label class="form-label">First Name</label>
                                <input type="text" class="form-control" name="first_name" 
                                       value="<?= $student['first_name'] ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Last Name</label>
                                <input type="text" class="form-control" name="last_name" 
                                       value="<?= $student['last_name'] ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" class="form-control" name="email" 
                                       value="<?= $student['email'] ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" name="phone" 
                                       value="<?= $student['phone'] ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Address</label>
                                <textarea class="form-control" name="address" rows="3"><?= $student['address'] ?></textarea>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <h5 class="mb-4">Academic Information</h5>
                            
                            <div class="mb-3">
                                <label class="form-label">Student ID</label>
                                <input type="text" class="form-control" 
                                       value="<?= $student['student_id'] ?>" readonly>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Program</label>
                                <select class="form-select" name="program" required>
                                    <option value="Computer Science" <?= $student['program'] === 'Computer Science' ? 'selected' : '' ?>>Computer Science</option>
                                    <option value="Electrical Engineering" <?= $student['program'] === 'Electrical Engineering' ? 'selected' : '' ?>>Electrical Engineering</option>
                                    <option value="Mechanical Engineering" <?= $student['program'] === 'Mechanical Engineering' ? 'selected' : '' ?>>Mechanical Engineering</option>
                                    <option value="Business Administration" <?= $student['program'] === 'Business Administration' ? 'selected' : '' ?>>Business Administration</option>
                                    <option value="Industrial Mathematics" <?= $student['program'] === 'Industrial Mathematics' ? 'selected' : '' ?>>Industrial Mathematics</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Current Semester</label>
                                <select class="form-select" name="semester" required>
                                    <?php for ($i = 1; $i <= 8; $i++): ?>
                                    <option value="<?= $i ?>" <?= $student['current_semester'] == $i ? 'selected' : '' ?>>
                                        Semester <?= $i ?>
                                    </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Total Credits Earned</label>
                                <input type="number" class="form-control" name="credits" 
                                       value="<?= $student['total_credits'] ?>" min="0" max="200" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">CGPA</label>
                                <input type="number" step="0.01" class="form-control" name="cgpa" 
                                       value="<?= $student['cgpa'] ?>" min="0" max="4.0" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">Update Student Details</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>