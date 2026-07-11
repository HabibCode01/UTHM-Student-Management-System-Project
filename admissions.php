<?php
require_once 'includes/config.php';
require_once 'includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <h2 class="section-title">Admissions</h2>
                
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h4>Application Process</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 text-center mb-4 mb-md-0">
                                <div class="bg-primary text-white rounded-circle p-3 mb-2 mx-auto" style="width: 70px; height: 70px; line-height: 45px;">
                                    <i class="fas fa-file-alt fa-2x"></i>
                                </div>
                                <h5>1. Apply Online</h5>
                            </div>
                            <div class="col-md-3 text-center mb-4 mb-md-0">
                                <div class="bg-primary text-white rounded-circle p-3 mb-2 mx-auto" style="width: 70px; height: 70px; line-height: 45px;">
                                    <i class="fas fa-check-circle fa-2x"></i>
                                </div>
                                <h5>2. Review</h5>
                            </div>
                            <div class="col-md-3 text-center mb-4 mb-md-0">
                                <div class="bg-primary text-white rounded-circle p-3 mb-2 mx-auto" style="width: 70px; height: 70px; line-height: 45px;">
                                    <i class="fas fa-tasks fa-2x"></i>
                                </div>
                                <h5>3. Interview</h5>
                            </div>
                            <div class="col-md-3 text-center">
                                <div class="bg-primary text-white rounded-circle p-3 mb-2 mx-auto" style="width: 70px; height: 70px; line-height: 45px;">
                                    <i class="fas fa-graduation-cap fa-2x"></i>
                                </div>
                                <h5>4. Enroll</h5>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h4>Admission Requirements</h4>
                    </div>
                    <div class="card-body">
                        <div class="accordion" id="requirementsAccordion">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                        Undergraduate Programmes
                                    </button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse show">
                                    <div class="accordion-body">
                                        <ul>
                                            <li>Completed secondary education</li>
                                            <li>Minimum CGPA of 2.50 in STPM or equivalent</li>
                                            <li>Passed SPM with credits in Bahasa Melayu and English</li>
                                            <li>Passed mathematics and science subjects</li>
                                            <li>Meet specific programme requirements</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                        Postgraduate Programmes
                                    </button>
                                </h2>
                                <div id="collapseTwo" class="accordion-collapse collapse">
                                    <div class="accordion-body">
                                        <ul>
                                            <li>Bachelor's degree with minimum CGPA of 2.75</li>
                                            <li>Relevant field of study</li>
                                            <li>Research proposal (for research-based programmes)</li>
                                            <li>English proficiency (IELTS 6.0 or TOEFL 550)</li>
                                            <li>Two academic references</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4>Important Dates</h4>
                    </div>
                    <div class="card-body">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Intake</th>
                                    <th>Application Opens</th>
                                    <th>Application Deadline</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>January 2024</td>
                                    <td>1 August 2023</td>
                                    <td>30 September 2023</td>
                                </tr>
                                <tr>
                                    <td>June 2024</td>
                                    <td>1 January 2024</td>
                                    <td>31 March 2024</td>
                                </tr>
                                <tr>
                                    <td>September 2024</td>
                                    <td>1 April 2024</td>
                                    <td>30 June 2024</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h4>Apply Now</h4>
                    </div>
                    <div class="card-body">
                        <?php if (is_logged_in()): ?>
                            <?php if ($_SESSION['user_type'] === 'applicant'): ?>
                                <p>Welcome, <?php echo htmlspecialchars($_SESSION['first_name']); ?>! You can now apply to our programmes.</p>
                                <a href="application_form.php" class="btn btn-primary w-100 mb-3">
                                    <i class="fas fa-file-alt me-2"></i> Start Application
                                </a>
                            <?php else: ?>
                                <p>Your account type cannot submit applications. Please contact admissions if you believe this is an error.</p>
                            <?php endif; ?>
                            <a href="courses.php" class="btn btn-outline-primary w-100">
                                <i class="fas fa-search me-2"></i> Explore Programmes
                            </a>
                        <?php else: ?>
                            <p>Create an account to start your application process.</p>
                            <a href="signup.php" class="btn btn-primary w-100 mb-3">
                                <i class="fas fa-user-plus me-2"></i> Create Account
                            </a>
                            <p>Already have an account?</p>
                            <a href="login.php" class="btn btn-outline-primary w-100">
                                <i class="fas fa-sign-in-alt me-2"></i> Login
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h4>Contact Admissions</h4>
                    </div>
                    <div class="card-body">
                        <p><i class="fas fa-envelope me-2"></i> admissions@uthm.edu.my</p>
                        <p><i class="fas fa-phone me-2"></i> +607-453 7001</p>
                        <p><i class="fas fa-clock me-2"></i> Monday-Friday: 8:30 AM - 4:30 PM</p>
                        <p><i class="fas fa-map-marker-alt me-2"></i> Admissions Office, Main Building</p>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4>Download Brochures</h4>
                    </div>
                    <div class="card-body">
                        <ul class="list-group">
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Undergraduate Programmes
                                <a href="#" class="btn btn-sm btn-outline-primary">Download</a>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Postgraduate Programmes
                                <a href="#" class="btn btn-sm btn-outline-primary">Download</a>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                International Students
                                <a href="#" class="btn btn-sm btn-outline-primary">Download</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
require_once 'includes/footer.php';
?>