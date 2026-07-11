<?php
require_once 'includes/config.php';
require_once 'includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <h2 class="section-title">Research at UTHM</h2>
        
        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h4>Research Centers</h4>
                    </div>
                    <div class="card-body">
                        <ul>
                            <li>Center for Advanced Computing Technology</li>
                            <li>Institute of Integrated Engineering</li>
                            <li>Sustainable Infrastructure Research Center</li>
                            <li>Advanced Manufacturing and Materials Center</li>
                        </ul>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4>Research Opportunities</h4>
                    </div>
                    <div class="card-body">
                        <p>UTHM offers various research opportunities for postgraduate students and faculty members:</p>
                        <div class="row">
                            <div class="col-md-6">
                                <h5>For Students</h5>
                                <ul>
                                    <li>PhD Research Programmes</li>
                                    <li>Master's by Research</li>
                                    <li>Undergraduate Research Projects</li>
                                    <li>Research Assistantships</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h5>For Faculty</h5>
                                <ul>
                                    <li>Internal Research Grants</li>
                                    <li>National Research Funding</li>
                                    <li>International Collaboration Grants</li>
                                    <li>Industry Partnership Programmes</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h4>Research Highlights</h4>
                    </div>
                    <div class="card-body">
                        <?php
                        $stmt = $pdo->query("SELECT * FROM research ORDER BY date DESC LIMIT 3");
                        while ($research = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                        <div class="mb-3">
                            <h5><?= $research['title'] ?></h5>
                            <p><?= substr($research['description'], 0, 100) ?>...</p>
                            <a href="research-detail.php?id=<?= $research['id'] ?>" class="btn btn-sm btn-outline-primary">Read More</a>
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