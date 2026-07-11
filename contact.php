<?php
require_once 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];
    
    // In a real application, you would send an email or save to database here
    $_SESSION['message'] = "Thank you for contacting us! We'll get back to you soon.";
    $_SESSION['msg_type'] = "success";
    
    // Redirect to prevent form resubmission
    redirect('contact.php');
}

require_once 'includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-7">
                <h2 class="section-title">Contact Us</h2>
                <p>Have questions or need assistance? Reach out to us using the form below or through our contact information.</p>
                
                <div class="card">
                    <div class="card-body">
                        <form action="contact.php" method="POST">
                            <div class="mb-3">
                                <label for="name" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="subject" class="form-label">Subject</label>
                                <input type="text" class="form-control" id="subject" name="subject" required>
                            </div>
                            <div class="mb-3">
                                <label for="message" class="form-label">Message</label>
                                <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Send Message</button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-md-5">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h4>Contact Information</h4>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled">
                            <li class="mb-3">
                                <i class="fas fa-map-marker-alt fa-2x me-2 text-primary"></i>
                                <div>
                                    <h5>Address</h5>
                                    <p>Universiti Tun Hussein Onn Malaysia, 86400 Parit Raja, Batu Pahat, Johor, Malaysia</p>
                                </div>
                            </li>
                            <li class="mb-3">
                                <i class="fas fa-phone-alt fa-2x me-2 text-primary"></i>
                                <div>
                                    <h5>Phone</h5>
                                    <p>+607-453 7000</p>
                                </div>
                            </li>
                            <li class="mb-3">
                                <i class="fas fa-envelope fa-2x me-2 text-primary"></i>
                                <div>
                                    <h5>Email</h5>
                                    <p>info@uthm.edu.my</p>
                                </div>
                            </li>
                            <li>
                                <i class="fas fa-clock fa-2x me-2 text-primary"></i>
                                <div>
                                    <h5>Office Hours</h5>
                                    <p>Monday - Friday: 8:00 AM - 5:00 PM</p>
                                    <p>Saturday: 9:00 AM - 1:00 PM</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4>Campus Map</h4>
                    </div>
                    <div class="card-body">
                        <div id="map" style="height: 300px; border-radius: 5px;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    // Initialize map
    function initMap() {
        // UTHM coordinates
        const uthm = { lat: 1.8545, lng: 103.0858 };
        const map = new google.maps.Map(document.getElementById("map"), {
            zoom: 15,
            center: uthm,
        });
        new google.maps.Marker({
            position: uthm,
            map,
            title: "Universiti Tun Hussein Onn Malaysia",
        });
    }
</script>
<script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCht0NMEtB-0eJYk-BJptq1SHBCgF5kKdU&callback=initMap"></script>

<?php
require_once 'includes/footer.php';
?>