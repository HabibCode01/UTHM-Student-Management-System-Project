<?php
require_once 'includes/config.php';
require_once 'includes/header.php';

if (!is_student()) {
    redirect('index.php');
}

// Get available courses for current semester
$current_semester = $_SESSION['current_semester'] ?? 1;
$courses = $pdo->prepare("
    SELECT c.id, c.code, c.title, c.credits, d.name AS department 
    FROM courses c
    JOIN departments d ON c.department_id = d.id
    WHERE c.semester = ? AND c.status = 'active'
    AND c.id NOT IN (
        SELECT course_id FROM enrollments 
        WHERE user_id = ? AND semester = ?
    )
");
$courses->execute([$current_semester, $_SESSION['user_id'], $current_semester]);

// Get already registered courses
$registered = $pdo->prepare("
    SELECT c.id, c.code, c.title, c.credits
    FROM enrollments e
    JOIN courses c ON e.course_id = c.id
    WHERE e.user_id = ? AND e.semester = ?
");
$registered->execute([$_SESSION['user_id'], $current_semester]);
?>

<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="section-title">Course Registration</h2>
            <div class="badge bg-primary p-2">
                Semester <?= $current_semester ?>
            </div>
        </div>
        
        <div class="row">
            <!-- Available Courses -->
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h4>Available Courses</h4>
                    </div>
                    <div class="card-body">
                        <form action="process_registration.php" method="POST">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Select</th>
                                            <th>Course Code</th>
                                            <th>Course Title</th>
                                            <th>Department</th>
                                            <th>Credits</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($course = $courses->fetch()): ?>
                                        <tr>
                                            <td>
                                                <input type="checkbox" name="courses[]" value="<?= $course['id'] ?>">
                                            </td>
                                            <td><?= $course['code'] ?></td>
                                            <td><?= $course['title'] ?></td>
                                            <td><?= $course['department'] ?></td>
                                            <td><?= $course['credits'] ?></td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                            <button type="submit" class="btn btn-primary mt-3">
                                <i class="fas fa-save me-2"></i> Register Selected Courses
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Already Registered Courses -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4>Your Registered Courses</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($registered->rowCount() > 0): ?>
                            <ul class="list-group">
                                <?php while ($reg = $registered->fetch()): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <?= $reg['code'] ?> - <?= $reg['title'] ?>
                                    <span class="badge bg-primary rounded-pill"><?= $reg['credits'] ?> cr</span>
                                </li>
                                <?php endwhile; ?>
                            </ul>
                        <?php else: ?>
                            <div class="alert alert-info">
                                You haven't registered for any courses this semester yet.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="card mt-4">
                    <div class="card-header bg-primary text-white">
                        <h4>Registration Info</h4>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <strong>Current Semester:</strong> <?= $current_semester ?>
                            </li>
                            <li class="list-group-item">
                                <strong>Max Credits:</strong> 18
                            </li>
                            <li class="list-group-item">
                                <strong>Registration Deadline:</strong> <?= date('M d, Y', strtotime('+2 weeks')) ?>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>