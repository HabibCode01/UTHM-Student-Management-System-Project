<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

// Only allow admin access
if (!is_admin()) {
    $_SESSION['message'] = "You don't have permission to access this page";
    $_SESSION['msg_type'] = "danger";
    redirect('/UTHM/index.php');
}

// Add new course
if (isset($_POST['add_course'])) {
    $title = $_POST['title'];
    $faculty = $_POST['faculty'];
    $duration = $_POST['duration'];
    $description = $_POST['description'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO courses (title, faculty, duration, description) VALUES (?, ?, ?, ?)");
        $stmt->execute([$title, $faculty, $duration, $description]);
        
        $_SESSION['message'] = "Course added successfully!";
        $_SESSION['msg_type'] = "success";
    } catch (PDOException $e) {
        $_SESSION['message'] = "Error: " . $e->getMessage();
        $_SESSION['msg_type'] = "danger";
    }
}

// Delete course
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    
    try {
        $stmt = $pdo->prepare("DELETE FROM courses WHERE id = ?");
        $stmt->execute([$id]);
        
        $_SESSION['message'] = "Course deleted successfully!";
        $_SESSION['msg_type'] = "success";
    } catch (PDOException $e) {
        $_SESSION['message'] = "Error: " . $e->getMessage();
        $_SESSION['msg_type'] = "danger";
    }
    
    redirect('manage_courses.php');
}

// Fetch all courses
$courses = $pdo->query("SELECT * FROM courses")->fetchAll(PDO::FETCH_ASSOC);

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
                    <h3 class="mb-4">Manage Courses</h3>
                    
                    <!-- Add Course Form -->
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h4>Add New Course</h4>
                        </div>
                        <div class="card-body">
                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label">Course Title</label>
                                    <input type="text" class="form-control" name="title" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Faculty</label>
                                    <select class="form-select" name="faculty" required>
                                        <option value="Faculty of Engineering">Faculty of Engineering</option>
                                        <option value="Faculty of Technology">Faculty of Technology</option>
                                        <option value="Faculty of Science">Faculty of Science</option>
                                        <option value="Faculty of Management">Faculty of Management</option>
                                    </select>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Duration</label>
                                        <input type="text" class="form-control" name="duration" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea class="form-control" name="description" rows="3" required></textarea>
                                </div>
                                <button type="submit" name="add_course" class="btn btn-primary">Add Course</button>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Courses List -->
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h4>All Courses</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Title</th>
                                            <th>Faculty</th>
                                            <th>Duration</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($courses as $course): ?>
                                        <tr>
                                            <td><?php echo $course['id']; ?></td>
                                            <td><?php echo $course['title']; ?></td>
                                            <td><?php echo $course['faculty']; ?></td>
                                            <td><?php echo $course['duration']; ?></td>
                                            <td>
                                                <a href="edit_course.php?id=<?php echo $course['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                                <a href="manage_courses.php?delete=<?php echo $course['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                                            </td>
                                        </tr>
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