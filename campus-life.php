<?php
require_once 'includes/config.php';
require_once 'includes/header.php';
?>

<section class="hero-section" style="background-image: url('assets/images/UTHM_01.jpg')">
    <div class="hero-overlay"></div>
    <div class="container hero-content text-center">
        <h1 class="display-3 fw-bold text-white">Campus Life at UTHM</h1>
        <p class="lead text-white mb-4">Experience the vibrant community and facilities that make UTHM a great place to study</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Left Column -->
            <div class="col-md-8">
                <h2 class="section-title">Life at UTHM</h2>

                <!-- Accommodation -->
                <div class="card mb-4">
                    <div class="row g-0">
                        <div class="col-md-5">
                            <img src="assets/images/KKTF.jpeg" class="img-fluid rounded-start h-100" alt="Accommodation">
                        </div>
                        <div class="col-md-7">
                            <div class="card-body">
                                <h4 class="card-title">Accommodation</h4>
                                <p class="card-text">UTHM offers comfortable on-campus accommodation with modern facilities. Our residential colleges provide a supportive environment for students to live and learn together.</p>
                                <ul>
                                    <li>10 residential colleges with 10,000-bed capacity</li>
                                    <li>24/7 security and CCTV surveillance</li>
                                    <li>Common rooms with TV and recreational facilities</li>
                                    <li>Study rooms and computer labs</li>
                                    <li>Laundry facilities</li>
                                </ul>
                                <a href="accommodation.php" class="btn btn-primary">View Accommodation Options</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sports & Recreation -->
                <div class="card mb-4">
                    <div class="row g-0">
                        <div class="col-md-7">
                            <div class="card-body">
                                <h4 class="card-title">Sports & Recreation</h4>
                                <p class="card-text">Stay active and healthy with our extensive sports facilities and recreational programs. UTHM encourages students to participate in sports for physical fitness and team building.</p>
                                <ul>
                                    <li>Olympic-sized swimming pool</li>
                                    <li>Indoor stadium for badminton, basketball, and volleyball</li>
                                    <li>Football fields and running track</li>
                                    <li>Fully-equipped gymnasium</li>
                                    <li>Outdoor adventure activities</li>
                                </ul>
                                <a href="sports.php" class="btn btn-primary">Explore Sports Facilities</a>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <img src="assets/images/Pool.webp" class="img-fluid rounded-start h-100" alt="Sports">
                        </div>
                    </div>
                </div>

                <!-- Clubs & Societies -->
                <div class="card">
                    <div class="row g-0">
                        <div class="col-md-5">
                            <img src="assets/images/kelab.jpeg" class="img-fluid rounded-start h-100" alt="Clubs">
                        </div>
                        <div class="col-md-7">
                            <div class="card-body">
                                <h4 class="card-title">Clubs & Societies</h4>
                                <p class="card-text">Join one of our 50+ student clubs and societies to pursue your interests, develop new skills, and make lifelong friends.</p>
                                <div class="row">
                                    <div class="col-md-6">
                                        <h5>Academic</h5>
                                        <ul>
                                            <li>Engineering Society</li>
                                            <li>Computer Science Club</li>
                                            <li>Business Club</li>
                                            <li>Robotics Club</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <h5>Recreational</h5>
                                        <ul>
                                            <li>Photography Club</li>
                                            <li>Music & Arts Society</li>
                                            <li>Adventure Club</li>
                                            <li>Dance Troupe</li>
                                        </ul>
                                    </div>
                                </div>
                                <a href="clubs.php" class="btn btn-primary">Browse All Clubs</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="col-md-4">
                <!-- Campus Facilities -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h4>Campus Facilities</h4>
                    </div>
                    <div class="card-body">
                        <ul class="list-group">
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Library & Learning Resources
                                <span class="badge bg-primary rounded-pill">24/7 Access</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Medical Center
                                <span class="badge bg-primary rounded-pill">Free for Students</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Prayer Rooms
                                <span class="badge bg-primary rounded-pill">Multi-Faith</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Student Center
                                <span class="badge bg-primary rounded-pill">Food Court</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Banking Services
                                <span class="badge bg-primary rounded-pill">ATMs Available</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Transportation
                                <span class="badge bg-primary rounded-pill">Campus Shuttle</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Virtual Tour -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h4>Virtual Campus Tour</h4>
                    </div>
                    <div class="card-body">
                        <div class="ratio ratio-16x9 mb-3">
                            <iframe src="https://www.youtube.com/embed/pISGyWVee88" title="Campus Tour" allowfullscreen></iframe>
                        </div>
                        <p>Take a virtual tour of our campus and facilities from the comfort of your home.</p>
                        <a href="virtual-tour.php" class="btn btn-primary w-100">Start Virtual Tour</a>
                    </div>
                </div>

                <!-- Upcoming Events -->
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4>Upcoming Events</h4>
                    </div>
                    <div class="card-body">
                        <?php
                        try {
                            $stmt = $pdo->query("SELECT * FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC LIMIT 3");
                            while ($event = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                            <div class="d-flex mb-3">
                                <div class="flex-shrink-0 bg-primary text-white p-2 rounded text-center me-3" style="width: 60px;">
                                    <div class="fw-bold"><?php echo date('d', strtotime($event['event_date'])); ?></div>
                                    <div class="small"><?php echo date('M', strtotime($event['event_date'])); ?></div>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mt-0 mb-1"><?php echo htmlspecialchars($event['title']); ?></h6>
                                    <p class="mb-0 small"><?php echo htmlspecialchars($event['location']); ?></p>
                                </div>
                            </div>
                        <?php endwhile;
                        } catch (PDOException $e) {
                            echo "<p>Error loading events.</p>";
                        }
                        ?>
                        <a href="events.php" class="btn btn-outline-primary w-100 mt-2">View All Events</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
require_once 'includes/footer.php';
?>
