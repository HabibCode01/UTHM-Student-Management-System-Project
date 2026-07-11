<?php
require_once 'includes/config.php';
require_once 'includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <h2 class="section-title">Our Faculties</h2>
        
        <div class="row">
            <?php
            $faculties = [
                [
                    'name' => 'Faculty of Engineering',
                    'programs' => ['Civil Engineering', 'Mechanical Engineering', 'Electrical Engineering'],
                    'dean' => 'Prof. Dr. Ahmad bin Ismail'
                ],
                [
                    'name' => 'Faculty of Technology',
                    'programs' => ['Information Technology', 'Multimedia', 'Industrial Computing'],
                    'dean' => 'Prof. Dr. Siti Norul Huda Sheikh Abdullah'
                ],
                [
                    'name' => 'Faculty of Science',
                    'programs' => ['Applied Science', 'Industrial Mathematics', 'Statistics'],
                    'dean' => 'Prof. Dr. Mohd Rizal bin Mamat'
                ],
                [
                    'name' => 'Faculty of Management',
                    'programs' => ['Business Administration', 'Accounting', 'Human Resource Management'],
                    'dean' => 'Prof. Dr. Rosli bin Mahmood'
                ]
            ];
            
            foreach ($faculties as $faculty): ?>
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header bg-primary text-white">
                        <h4><?= $faculty['name'] ?></h4>
                    </div>
                    <div class="card-body">
                        <h5>Programmes:</h5>
                        <ul>
                            <?php foreach ($faculty['programs'] as $program): ?>
                            <li><?= $program ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <p><strong>Dean:</strong> <?= $faculty['dean'] ?></p>
                    </div>
                    <div class="card-footer">
                        <a href="courses.php?faculty=<?= urlencode($faculty['name']) ?>" class="btn btn-primary">View Programmes</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>