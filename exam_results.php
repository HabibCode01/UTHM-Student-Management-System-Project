<?php
require_once 'includes/config.php';
require_once 'includes/header.php';

if (!is_student()) {
    redirect('index.php');
}

// Get exam results
$results = $pdo->prepare("
    SELECT e.semester, c.code, c.title, e.grade, e.credits
    FROM enrollments e
    JOIN courses c ON e.course_id = c.id
    WHERE e.user_id = ?
    ORDER BY e.semester DESC
");
$results->execute([$_SESSION['user_id']]);
?>

<section class="py-5">
    <div class="container">
        <h2 class="section-title mb-4">Exam Results</h2>
        
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4>Academic History</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Semester</th>
                                <th>Course Code</th>
                                <th>Course Title</th>
                                <th>Credits</th>
                                <th>Grade</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($result = $results->fetch()): ?>
                            <tr>
                                <td><?= $result['semester'] ?></td>
                                <td><?= $result['code'] ?></td>
                                <td><?= $result['title'] ?></td>
                                <td><?= $result['credits'] ?></td>
                                <td class="fw-bold"><?= $result['grade'] ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>