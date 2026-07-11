<?php
require_once 'includes/config.php';
require_once 'includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <h2 class="section-title">On-Campus Accommodation</h2>
        
        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h4>Residential Colleges</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <div class="card h-100">
                                    <img src="https://kolejkediaman.uthm.edu.my/templates/yootheme/cache/5b/FRONT%20TF-5beb1a6d.jpeg" class="card-img-top" alt="KK1">
                                    <div class="card-body">
                                        <h5>Kolej Kediaman Tun Fatimah</h5>
                                        <ul>
                                            <li>Single and shared rooms</li>
                                            <li>24/7 security</li>
                                            <li>Study rooms</li>
                                            <li>Laundry facilities</li>
                                        </ul>
                                        <a href="#" class="btn btn-primary w-100">View Details</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="card h-100">
                                    <img src="https://kolejkediaman.uthm.edu.my/templates/yootheme/cache/f4/FRONT%20TDI-f4155457.jpeg" class="card-img-top" alt="KK2">
                                    <div class="card-body">
                                        <h5>Kolej Kediaman Tun Dr Ismail</h5>
                                        <ul>
                                            <li>Single occupancy rooms</li>
                                            <li>Common kitchen area</li>
                                            <li>Recreation rooms</li>
                                            <li>WiFi throughout</li>
                                        </ul>
                                        <a href="#" class="btn btn-primary w-100">View Details</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card h-100">
                                    <img src="https://news.uthm.edu.my/wp-content/uploads/2015/12/3-e1492655526303.png" class="card-img-top" alt="KK3">
                                    <div class="card-body">
                                        <h5>Kolej Kediaman Tun Syed Nasir</h5>
                                        <ul>
                                            <li>Newest residential college</li>
                                            <li>Air-conditioned rooms</li>
                                            <li>Private bathrooms</li>
                                            <li>Study lounges</li>
                                        </ul>
                                        <a href="#" class="btn btn-primary w-100">View Details</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card h-100">
                                    <img src="https://lh3.googleusercontent.com/gps-cs-s/AC9h4npDMkqkfRsyWvOwmROb7nh_41WtS5SaP0Lhy7wuQhniF5BTX4XWC3_AAEkbOBujUnmGam30yxsiQab4WG96VymzhSqFMzKnYjX2VhI5GoUaBWq6B1hsNRWT3N7Q7KuS-NuxX7PbuA=w408-h270-k-no" class="card-img-top" alt="KK4">
                                    <div class="card-body">
                                        <h5>Kolej Kediaman Luar Kampus</h5>
                                        <ul>
                                            <li>Graduate student housing</li>
                                            <li>Quiet study areas</li>
                                            <li>Conference rooms</li>
                                            <li>On-site cafeteria</li>
                                        </ul>
                                        <a href="#" class="btn btn-primary w-100">View Details</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h4>Accommodation Fees</h4>
                    </div>
                    <div class="card-body">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>College</th>
                                    <th>Per Semester (RM)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Kolej Kediaman Tun Fatimah</td>
                                    <td>450</td>
                                </tr>
                                <tr>
                                    <td>Kolej Kediaman Tun Dr Ismail</td>
                                    <td>550</td>
                                </tr>
                                <tr>
                                    <td>Kolej Kediaman Tun Syed Nasir</td>
                                    <td>650</td>
                                </tr>
                                <tr>
                                    <td>Kolej Kediaman Luar Kampus</td>
                                    <td>750</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h4>Apply Now</h4>
                    </div>
                    <div class="card-body">
                        <p>Submit your accommodation application online</p>
                        <a href="accommodation_apply.php" class="btn btn-primary w-100">Apply for Accommodation</a>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4>Contact Accommodation Office</h4>
                    </div>
                    <div class="card-body">
                        <p><i class="fas fa-envelope me-2"></i> accommodation@uthm.edu.my</p>
                        <p><i class="fas fa-phone me-2"></i> +607-453 7030</p>
                        <p><i class="fas fa-clock me-2"></i> Monday-Friday: 9:00 AM - 4:00 PM</p>
                        <p><i class="fas fa-map-marker-alt me-2"></i> Student Affairs Building</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>