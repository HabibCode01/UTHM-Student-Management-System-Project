<?php
require_once 'includes/config.php';
require_once 'includes/header.php';
?>

<section class="py-5 bg-light">
    <div class="container">
        <h2 class="section-title">Academic Programmes</h2>
        
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h4>Filter Programmes</h4>
                    </div>
                    <div class="card-body">
                        <form>
                            <div class="mb-3">
                                <label class="form-label">Faculty</label>
                                <select class="form-select">
                                    <option>All Faculties</option>
                                    <option>Faculty of Engineering</option>
                                    <option>Faculty of Technology</option>
                                    <option>Faculty of Science</option>
                                    <option>Faculty of Management</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Study Level</label>
                                <select class="form-select">
                                    <option>All Levels</option>
                                    <option>Diploma</option>
                                    <option>Bachelor's Degree</option>
                                    <option>Master's Degree</option>
                                    <option>Doctoral Degree</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Field of Study</label>
                                <input type="text" class="form-control" placeholder="Search fields...">
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Apply Filters</button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4>Programme Information</h4>
                    </div>
                    <div class="card-body">
                        <p>UTHM offers a wide range of programmes across various faculties. Our programmes are designed to meet industry needs and provide students with practical skills.</p>
                        <ul>
                            <li>Industry-relevant curriculum</li>
                            <li>Experienced faculty members</li>
                            <li>State-of-the-art facilities</li>
                            <li>Internship opportunities</li>
                            <li>Research projects</li>
                        </ul>
                        <p>For more information about specific programmes, please contact our academic advisors.</p>
                    </div>
                </div>
            </div>
        </div>
        
        <h3 class="mb-4">All Programmes</h3>
        <div class="row">
            <?php
            // Fetch all courses
            $stmt = $pdo->query("SELECT * FROM courses");
            while ($course = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header bg-primary text-white">
                        <?php echo $course['faculty']; ?>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $course['title']; ?></h5>
                        <p><i class="fas fa-clock me-2"></i> Duration: <?php echo $course['duration']; ?></p>
                        <p class="card-text"><?php echo $course['description']; ?></p>
                    </div>
                    <div class="card-footer">
                        <a href="admissions.php" class="btn btn-primary">Apply Now</a>
                        <a href="#" class="btn btn-outline-primary">Learn More</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<?php
require_once 'includes/footer.php';
?>