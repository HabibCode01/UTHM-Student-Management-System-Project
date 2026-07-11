<?php
require_once 'includes/config.php';
require_once 'includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <h2 class="section-title">Student Clubs & Societies</h2>
        
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h4>All Clubs</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-header bg-success text-white">
                                <h5>Academic Clubs</h5>
                            </div>
                            <div class="card-body">
                                <ul class="list-group">
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Engineering Society
                                        <a href="#" class="btn btn-sm btn-primary">Details</a>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Computer Science Club
                                        <a href="#" class="btn btn-sm btn-primary">Details</a>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Business Club
                                        <a href="#" class="btn btn-sm btn-primary">Details</a>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Robotics Club
                                        <a href="#" class="btn btn-sm btn-primary">Details</a>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Mathematics Society
                                        <a href="#" class="btn btn-sm btn-primary">Details</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-header bg-info text-white">
                                <h5>Recreational Clubs</h5>
                            </div>
                            <div class="card-body">
                                <ul class="list-group">
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Photography Club
                                        <a href="#" class="btn btn-sm btn-primary">Details</a>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Music & Arts Society
                                        <a href="#" class="btn btn-sm btn-primary">Details</a>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Adventure Club
                                        <a href="#" class="btn btn-sm btn-primary">Details</a>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Dance Troupe
                                        <a href="#" class="btn btn-sm btn-primary">Details</a>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Culinary Arts Society
                                        <a href="#" class="btn btn-sm btn-primary">Details</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-header bg-warning text-dark">
                                <h5>Sports Clubs</h5>
                            </div>
                            <div class="card-body">
                                <ul class="list-group">
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Football Club
                                        <a href="#" class="btn btn-sm btn-primary">Details</a>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Basketball Team
                                        <a href="#" class="btn btn-sm btn-primary">Details</a>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Swimming Team
                                        <a href="#" class="btn btn-sm btn-primary">Details</a>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Badminton Club
                                        <a href="#" class="btn btn-sm btn-primary">Details</a>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Martial Arts Society
                                        <a href="#" class="btn btn-sm btn-primary">Details</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-header bg-danger text-white">
                                <h5>Cultural & Religious</h5>
                            </div>
                            <div class="card-body">
                                <ul class="list-group">
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        International Students Society
                                        <a href="#" class="btn btn-sm btn-primary">Details</a>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Islamic Society
                                        <a href="#" class="btn btn-sm btn-primary">Details</a>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Christian Fellowship
                                        <a href="#" class="btn btn-sm btn-primary">Details</a>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Cultural Performance Group
                                        <a href="#" class="btn btn-sm btn-primary">Details</a>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Debate Club
                                        <a href="#" class="btn btn-sm btn-primary">Details</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4>Start Your Own Club</h4>
            </div>
            <div class="card-body">
                <p>Want to start a new club or society? Follow these steps:</p>
                <ol>
                    <li>Find at least 15 interested students</li>
                    <li>Identify a faculty advisor</li>
                    <li>Prepare a club constitution</li>
                    <li>Submit proposal to Student Affairs Office</li>
                </ol>
                <a href="new_club.php" class="btn btn-primary">Submit Club Proposal</a>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>