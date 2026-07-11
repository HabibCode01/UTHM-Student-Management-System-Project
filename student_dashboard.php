<?php
require_once 'includes/config.php';
require_once 'includes/header.php';

if (!is_student()) {
    redirect('index.php');
}

// Get student data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

// Get current enrollments
$current_semester = $student['current_semester'];
$enrollments = $pdo->prepare("
    SELECT c.title, e.credits, e.grade 
    FROM enrollments e
    JOIN courses c ON e.course_id = c.id
    WHERE e.user_id = ? AND e.semester = ?
");
$enrollments->execute([$_SESSION['user_id'], $current_semester]);

// Get academic history
$history = $pdo->prepare("
    SELECT semester, SUM(credits) AS total_credits, 
           ROUND(SUM(grade * credits) / SUM(credits), 2) AS semester_gpa
    FROM enrollments 
    WHERE user_id = ? 
    GROUP BY semester
    ORDER BY semester
");
$history->execute([$_SESSION['user_id']]);
?>

<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="section-title">Student Dashboard</h2>
            <div class="badge bg-primary p-2">
                Semester <?= $current_semester ?>
            </div>
        </div>
        
        <!-- Stats Overview -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card text-center bg-light">
                    <div class="card-body">
                        <div class="display-5 fw-bold text-primary"><?= $student['cgpa'] ?></div>
                        <div class="text-muted">CGPA</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card text-center bg-light">
                    <div class="card-body">
                        <div class="display-5 fw-bold text-primary"><?= $student['total_credits'] ?></div>
                        <div class="text-muted">Credits Earned</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card text-center bg-light">
                    <div class="card-body">
                        <div class="display-5 fw-bold text-primary"><?= $current_semester ?></div>
                        <div class="text-muted">Current Semester</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card text-center bg-light">
                    <div class="card-body">
                        <div class="display-5 fw-bold text-primary"><?= $student['student_id'] ?></div>
                        <div class="text-muted">Student ID</div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <!-- Current Semester Courses -->
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white d-flex justify-content-between">
                        <h4>Current Semester Courses</h4>
                        <span>Semester <?= $current_semester ?></span>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Course Code</th>
                                        <th>Course Name</th>
                                        <th>Credits</th>
                                        <th>Status</th>
                                        <th>Grade</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($course = $enrollments->fetch()): ?>
                                    <tr>
                                        <td>CSC101</td>
                                        <td><?= $course['title'] ?></td>
                                        <td><?= $course['credits'] ?></td>
                                        <td>
                                            <span class="badge bg-success">Active</span>
                                        </td>
                                        <td class="fw-bold"><?= $course['grade'] ?? '-' ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- Academic Progress -->
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4>Academic Progress</h4>
                    </div>
                    <div class="card-body">
                        <canvas id="gpaChart" height="150"></canvas>
                    </div>
                </div>
            </div>
            
            <!-- Quick Links & Info -->
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h4>Student Information</h4>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-light rounded-circle p-3 me-3">
                                <i class="fas fa-user fa-2x text-primary"></i>
                            </div>
                            <div>
                                <h5 class="mb-0"><?= $student['first_name'] ?> <?= $student['last_name'] ?></h5>
                                <p class="text-muted mb-0"><?= $student['student_id'] ?></p>
                            </div>
                        </div>
                        
                        <ul class="list-group">
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Program</span>
                                <span>Computer Science</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Faculty</span>
                                <span>Faculty of Technology</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Current Semester</span>
                                <span><?= $current_semester ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Total Credits</span>
                                <span><?= $student['total_credits'] ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>CGPA</span>
                                <span class="fw-bold"><?= $student['cgpa'] ?></span>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <!-- ... existing code above ... -->
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4>Quick Actions</h4>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="course_registration.php" class="btn btn-outline-primary">
                                <i class="fas fa-book me-2"></i> Course Registration
                            </a>
                            <a href="exam_results.php" class="btn btn-outline-primary">
                                <i class="fas fa-file-invoice me-2"></i> Exam Results
                            </a>
                            <a href="fee_payment.php" class="btn btn-outline-primary">
                                <i class="fas fa-money-bill me-2"></i> Fee Payment
                            </a>
                            <a href="academic_calendar.php" class="btn btn-outline-primary">
                                <i class="fas fa-calendar me-2"></i> Academic Calendar
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // GPA Progress Chart
    const ctx = document.getElementById('gpaChart').getContext('2d');
    const chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Sem 1', 'Sem 2', 'Sem 3', 'Sem 4', 'Current'],
            datasets: [{
                label: 'GPA Progress',
                data: [3.2, 3.5, 3.4, 3.7, 3.6],
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                tension: 0.3,
                fill: true
            }]
        },
        options: {
            scales: {
                y: {
                    min: 0,
                    max: 4.0,
                    title: {
                        display: true,
                        text: 'GPA'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Semester'
                    }
                }
            }
        }
    });
</script>

<?php require_once 'includes/footer.php'; ?>