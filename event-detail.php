<?php
require_once 'includes/config.php';
require_once 'includes/header.php';

if (!isset($_GET['id'])) {
    redirect('events.php');
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
$stmt->execute([$id]);
$event = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$event) {
    redirect('events.php');
}
?>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h1><?= $event['title'] ?></h1>
                    </div>
                    <div class="card-body">
                        <div class="mb-4">
                            <p><i class="far fa-calendar me-2"></i> <?= date('d M Y', strtotime($event['event_date'])) ?></p>
                            <p><i class="far fa-clock me-2"></i> <?= date('h:i A', strtotime($event['start_time'])) ?> - <?= date('h:i A', strtotime($event['end_time'])) ?></p>
                            <p><i class="fas fa-map-marker-alt me-2"></i> <?= $event['location'] ?></p>
                        </div>
                        
                        <div class="event-description mb-4">
                            <h4>Event Details</h4>
                            <?= nl2br($event['description']) ?>
                        </div>
                        
                        <div class="d-flex justify-content-between mt-4">
                            <a href="events.php" class="btn btn-outline-primary">&larr; Back to Events</a>
                            <?php if (is_logged_in()): ?>
                                <a href="#" class="btn btn-primary">Register for Event</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h4>Upcoming Events</h4>
                    </div>
                    <div class="card-body">
                        <?php
                        $stmt = $pdo->query("SELECT * FROM events WHERE id != $id AND event_date >= CURDATE() ORDER BY event_date ASC LIMIT 3");
                        while ($upcoming = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                        <div class="mb-3">
                            <h5><a href="event-detail.php?id=<?= $upcoming['id'] ?>"><?= $upcoming['title'] ?></a></h5>
                            <small><?= date('d M Y', strtotime($upcoming['event_date'])) ?></small>
                        </div>
                        <hr>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>