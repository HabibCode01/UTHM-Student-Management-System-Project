<?php
require_once 'includes/config.php';
require_once 'includes/header.php';

if (!is_student()) {
    redirect('index.php');
}

// Get academic calendar events
$events = $pdo->query("
    SELECT * FROM academic_calendar 
    WHERE start_date >= CURDATE()
    ORDER BY start_date ASC
    LIMIT 10
")->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="py-5">
    <div class="container">
        <h2 class="section-title mb-4">Academic Calendar</h2>
        
        <div class="row">
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h4>Upcoming Events</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Event</th>
                                        <th>Date</th>
                                        <th>Type</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($events as $event): ?>
                                    <tr>
                                        <td><?= $event['title'] ?></td>
                                        <td>
                                            <?= date('M d, Y', strtotime($event['start_date'])) ?>
                                            <?php if ($event['end_date']): ?>
                                                - <?= date('M d, Y', strtotime($event['end_date'])) ?>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?= 
                                                $event['type'] === 'holiday' ? 'success' : 
                                                ($event['type'] === 'exam' ? 'danger' : 'primary')
                                            ?>">
                                                <?= ucfirst($event['type']) ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4>Calendar</h4>
                    </div>
                    <div class="card-body">
                        <div id="mini-calendar"></div>
                    </div>
                </div>
                
                <div class="card mt-4">
                    <div class="card-header bg-primary text-white">
                        <h4>Key Dates</h4>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Semester Start</span>
                                <span>Sep 01, 2025</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Mid-Term Exams</span>
                                <span>Oct 15-20, 2025</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Final Exams</span>
                                <span>Dec 10-20, 2025</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Semester End</span>
                                <span>Dec 22, 2025</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fullcalendar/core/main.min.css">
<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/core/main.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const calendarEl = document.getElementById('mini-calendar');
        const calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev',
                center: 'title',
                right: 'next'
            },
            height: 300
        });
        calendar.render();
    });
</script>

<?php require_once 'includes/footer.php'; ?>