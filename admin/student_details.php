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

// Fetch student enrollments
$enrollments = $pdo->prepare("
    SELECT c.code, c.title, e.credits, e.grade, e.semester
    FROM enrollments e
    JOIN courses c ON e.course_id = c.id
    WHERE e.user_id = ?
    ORDER BY e.semester DESC
");
$enrollments->execute([$id]);
?>

<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="section-title">Student Details</h2>
            <a href="students.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-2"></i> Back to Students
            </a>
        </div>
        
        <div class="card mb-4">
            <div class="card-header bg-primary text-white d-flex justify-content-between">
                <h4><?= $student['first_name'] ?> <?= $student['last_name'] ?></h4>
                <div>
                    <a href="edit_student.php?id=<?= $id ?>" class="btn btn-warning btn-sm me-2">
                        <i class="fas fa-edit me-1"></i> Edit
                    </a>
                    <a href="#" class="btn btn-danger btn-sm">
                        <i class="fas fa-trash me-1"></i> Delete
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 text-center mb-4">
                        <div class="bg-light rounded-circle p-3 mb-3 mx-auto" style="width: 150px; height: 150px;">
                            <i class="fas fa-user fa-5x text-primary"></i>
                        </div>
                        <h5><?= $student['student_id'] ?></h5>
                        <div class="badge bg-success">Active Student</div>
                    </div>
                    
                    <div class="col-md-9">
                        <div class="row">
                            <div class="col-md-6">
                                <h5>Personal Information</h5>
                                <ul class="list-group">
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span class="fw-bold">Name:</span>
                                        <span><?= $student['first_name'] ?> <?= $student['last_name'] ?></span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span class="fw-bold">Email:</span>
                                        <span><?= $student['email'] ?></span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span class="fw-bold">Phone:</span>
                                        <span><?= $student['phone'] ?></span>
                                    </li>
                                    <li class="list-group-item">
                                        <span class="fw-bold">Address:</span>
                                        <p><?= $student['address'] ?></p>
                                    </li>
                                </ul>
                            </div>
                            
                            <div class="col-md-6">
                                <h5>Academic Information</h5>
                                <ul class="list-group">
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span class="fw-bold">Program:</span>
                                        <span><?= $student['program'] ?></span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span class="fw-bold">Semester:</span>
                                        <span>Semester <?= $student['current_semester'] ?></span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span class="fw-bold">Credits Earned:</span>
                                        <span><?= $student['total_credits'] ?></span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span class="fw-bold">CGPA:</span>
                                        <span class="fw-bold"><?= $student['cgpa'] ?></span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span class="fw-bold">Enrollment Date:</span>
                                        <span><?= date('M d, Y', strtotime($student['created_at'])) ?></span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4>Academic Record</h4>
            </div>
            <div class="card-body">
                <ul class="nav nav-tabs" id="semesterTabs" role="tablist">
                    <?php for ($i = 1; $i <= $student['current_semester']; $i++): ?>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link <?= $i === (int)$student['current_semester'] ? 'active' : '' ?>" 
                                id="sem<?= $i ?>-tab" data-bs-toggle="tab" 
                                data-bs-target="#sem<?= $i ?>" type="button" role="tab">
                            Semester <?= $i ?>
                        </button>
                    </li>
                    <?php endfor; ?>
                </ul>
                
                <div class="tab-content mt-4" id="semesterTabsContent">
                    <?php for ($i = 1; $i <= $student['current_semester']; $i++): ?>
                    <div class="tab-pane fade <?= $i === (int)$student['current_semester'] ? 'show active' : '' ?>" 
                         id="sem<?= $i ?>" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Course Code</th>
                                        <th>Course Name</th>
                                        <th>Credits</th>
                                        <th>Grade</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $semester_gpa = 0;
                                    $total_credits = 0;
                                    $has_courses = false;
                                    
                                    foreach ($enrollments as $course) {
                                        if ($course['semester'] == $i) {
                                            $has_courses = true;
                                            $grade_value = grade_to_value($course['grade']);
                                            $semester_gpa += $grade_value * $course['credits'];
                                            $total_credits += $course['credits'];
                                    ?>
                                    <tr>
                                        <td><?= $course['code'] ?></td>
                                        <td><?= $course['title'] ?></td>
                                        <td><?= $course['credits'] ?></td>
                                        <td class="fw-bold"><?= $course['grade'] ?></td>
                                        <td>
                                            <span class="badge bg-success">Completed</span>
                                        </td>
                                    </tr>
                                    <?php 
                                        }
                                    } 
                                    
                                    if (!$has_courses) {
                                        echo '<tr><td colspan="5" class="text-center">No courses found for this semester</td></tr>';
                                    }
                                    ?>
                                </tbody>
                                <tfoot>
                                    <?php if ($has_courses && $total_credits > 0): ?>
                                    <tr>
                                        <td colspan="2" class="fw-bold">Semester GPA</td>
                                        <td colspan="3" class="fw-bold text-end">
                                            <?= number_format($semester_gpa / $total_credits, 2) ?>
                                        </td>
                                    </tr>
                                    <?php endif; ?>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                    <?php endfor; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php 
function grade_to_value($grade) {
    $grades = [
        'A' => 4.0,
        'A-' => 3.7,
        'B+' => 3.3,
        'B' => 3.0,
        'B-' => 2.7,
        'C+' => 2.3,
        'C' => 2.0,
        'C-' => 1.7,
        'D+' => 1.3,
        'D' => 1.0,
        'F' => 0.0
    ];
    return $grades[$grade] ?? 0.0;
}

require_once 'includes/footer.php'; 
?>