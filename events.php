<?php
require_once 'includes/config.php';
require_once 'includes/header.php';

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 6;
$start = ($page > 1) ? ($page * $per_page) - $per_page : 0;

// Get total events count
$total = $pdo->query("SELECT COUNT(*) FROM events")->fetchColumn();
$pages = ceil($total / $per_page);

// Fetch events with pagination
$stmt = $pdo->prepare("SELECT * FROM events ORDER BY event_date ASC LIMIT {$start}, {$per_page}");
$stmt->execute();
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <h2 class="section-title">Upcoming Events</h2>
                
                <?php foreach ($events as $event): ?>
                <div class="card mb-4">
                    <div class="row g-0">
                        <div class="col-md-4">
                            <div class="bg-primary text-white p-4 h-100 d-flex flex-column justify-content-center">
                                <div class="text-center">
                                    <div class="display-5 fw-bold"><?php echo date('d', strtotime($event['event_date'])); ?></div>
                                    <div class="fs-5"><?php echo date('M', strtotime($event['event_date'])); ?></div>
                                    <div class="fs-6"><?php echo date('Y', strtotime($event['event_date'])); ?></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $event['title']; ?></h5>
                                <p><i class="fas fa-clock me-2"></i> <?php echo date('h:i A', strtotime('10:00:00')); ?></p>
                                <p><i class="fas fa-map-marker-alt me-2"></i> <?php echo $event['location']; ?></p>
                                <p class="card-text"><?php echo substr($event['description'], 0, 100); ?>...</p>
                                <a href="event-detail.php?id=<?php echo $event['id']; ?>" class="btn btn-primary">View Details</a>
                                <?php if (is_logged_in()): ?>
                                    <a href="#" class="btn btn-outline-primary">Register</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <!-- Pagination -->
                <?php if ($pages > 1): ?>
                <nav>
                    <ul class="pagination justify-content-center">
                        <?php if ($page > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?php echo $page - 1; ?>">Previous</a>
                        </li>
                        <?php endif; ?>
                        
                        <?php for ($i = 1; $i <= $pages; $i++): ?>
                        <li class="page-item <?php echo ($page == $i) ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                        </li>
                        <?php endfor; ?>
                        
                        <?php if ($page < $pages): ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?php echo $page + 1; ?>">Next</a>
                        </li>
                        <?php endif; ?>
                    </ul>
                </nav>
                <?php endif; ?>
            </div>
            
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h4>Event Categories</h4>
                    </div>
                    <div class="card-body">
                        <ul class="list-group">
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Academic Events
                                <span class="badge bg-primary rounded-pill">12</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Sports Events
                                <span class="badge bg-primary rounded-pill">8</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Cultural Events
                                <span class="badge bg-primary rounded-pill">15</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Workshops & Seminars
                                <span class="badge bg-primary rounded-pill">20</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Career Fairs
                                <span class="badge bg-primary rounded-pill">5</span>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h4>Submit Your Event</h4>
                    </div>
                    <div class="card-body">
                        <p>Want to organize an event on campus? Submit your event proposal for approval.</p>
                        <a href="#" class="btn btn-primary w-100">Submit Event Proposal</a>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4>Past Events</h4>
                    </div>
                    <div class="card-body">
                        <ul class="list-group">
                            <?php
                            // Fetch past events
                            $stmt = $pdo->query("SELECT * FROM events WHERE event_date < CURDATE() ORDER BY event_date DESC LIMIT 5");
                            while ($event = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                            <li class="list-group-item">
                                <h6><?php echo $event['title']; ?></h6>
                                <small><?php echo date('d M Y', strtotime($event['event_date'])); ?></small>
                            </li>
                            <?php endwhile; ?>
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