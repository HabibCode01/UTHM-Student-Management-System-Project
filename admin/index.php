<?php
require_once 'includes/config.php';
require_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <div class="row">
            <div class="col-md-8">
                <h1 class="display-3 fw-bold">Excellence Through Heritage</h1>
                <p class="lead mb-4">Universiti Tun Hussein Onn Malaysia (UTHM) is a premier technical university in Malaysia offering world-class education and research opportunities.</p>
                <div class="d-flex gap-2">
                    <a href="/UTHM/admissions.php" class="btn btn-uthm btn-lg">Apply Now</a>
                    <a href="/UTHM/campus-life.php" class="btn btn-outline-light btn-lg">Virtual Tour</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="py-5">
    <div class="container">
        <div class="stats-container">
            <div class="row text-center">
                <div class="col-md-3 col-6 mb-4 mb-md-0">
                    <div class="stat-number">25,000+</div>
                    <div class="stat-label">Students</div>
                </div>
                <div class="col-md-3 col-6 mb-4 mb-md-0">
                    <div class="stat-number">1,200+</div>
                    <div class="stat-label">Faculty Members</div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-number">50+</div>
                    <div class="stat-label">Programmes</div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-number">120+</div>
                    <div class="stat-label">Research Labs</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Programmes Section -->
<section class="py-5 bg-white">
    <div class="container">
        <h2 class="section-title">Our Programmes</h2>
        <div class="row">
            <?php
            // Fetch courses from database
            $stmt = $pdo->query("SELECT * FROM courses LIMIT 4");
            while ($course = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
            <div class="col-lg-3 col-md-6">
                <div class="card faculty-card">
                    <div class="card-header"><?php echo $course['faculty']; ?></div>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $course['title']; ?></h5>
                        <p class="card-text"><?php echo substr($course['description'], 0, 100); ?>...</p>
                        <a href="/UTHM/courses.php" class="btn btn-uthm-outline btn-sm">Explore Programmes</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- Campus Life Section -->
<section class="campus-life">
    <div class="campus-overlay"></div>
    <div class="container position-relative">
        <div class="row">
            <div class="col-md-6">
                <h2 class="text-white mb-4">Campus Life at UTHM</h2>
                <p class="text-white mb-4">Experience vibrant campus life with modern facilities, diverse student activities, and a supportive community environment.</p>
                
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="feature-box">
                            <div class="feature-icon">
                                <i class="fas fa-home"></i>
                            </div>
                            <h4>Accommodation</h4>
                            <p>Modern residential colleges with complete facilities for comfortable living.</p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="feature-box">
                            <div class="feature-icon">
                                <i class="fas fa-utensils"></i>
                            </div>
                            <h4>Food & Dining</h4>
                            <p>Various dining options with diverse cuisines at affordable prices.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="feature-box">
                            <div class="feature-icon">
                                <i class="fas fa-futbol"></i>
                            </div>
                            <h4>Sports & Recreation</h4>
                            <p>Olympic-sized swimming pool, gymnasium, and various sports facilities.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="feature-box">
                            <div class="feature-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <h4>Clubs & Societies</h4>
                            <p>Over 50 student clubs and organizations to develop your interests.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- News & Events Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <h2 class="section-title">Latest News</h2>
                <div class="row">
                    <?php
                    // Fetch news from database
                    $stmt = $pdo->query("SELECT * FROM news ORDER BY created_at DESC LIMIT 2");
                    while ($news = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                    <div class="col-md-6 mb-4">
                        <div class="card news-card">
                            <div class="card-body">
                                <span class="news-date"><?php echo date('d M Y', strtotime($news['created_at'])); ?></span>
                                <h5 class="card-title"><?php echo $news['title']; ?></h5>
                                <p class="card-text"><?php echo substr($news['content'], 0, 150); ?>...</p>
                                <a href="/UTHM/news.php" class="btn btn-uthm btn-sm">Read More</a>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
            <div class="col-md-4">
                <h2 class="section-title">Upcoming Events</h2>
                <?php
                // Fetch events from database
                $stmt = $pdo->query("SELECT * FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC LIMIT 3");
                while ($event = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                <div class="card event-card mb-4">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $event['title']; ?></h5>
                        <p><i class="far fa-calendar me-2"></i><?php echo date('d M Y', strtotime($event['event_date'])); ?></p>
                        <p><i class="fas fa-map-marker-alt me-2"></i><?php echo $event['location']; ?></p>
                        <a href="/UTHM/events.php" class="btn btn-uthm btn-sm w-100">Learn More</a>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</section>

<?php
require_once 'includes/footer.php';
?>