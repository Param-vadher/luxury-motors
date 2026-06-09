<?php
$page_title = "Contact Us";
require_once 'includes/header.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $subject = mysqli_real_escape_string($conn, trim($_POST['subject']));
    $message = mysqli_real_escape_string($conn, trim($_POST['message']));
    
    // Validation
    if (empty($name) || empty($email) || empty($phone) || empty($subject) || empty($message)) {
        $error = "All fields are required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format";
    } elseif (!preg_match("/^[6-9]\d{9}$/", $phone)) {
        $error = "Invalid phone number";
    } else {
        $sql = "INSERT INTO contacts (name, email, phone, subject, message, is_read) 
                VALUES ('$name', '$email', '$phone', '$subject', '$message', 0)";
        
        if (mysqli_query($conn, $sql)) {
            $success = "Thank you for contacting us! We'll get back to you soon.";
            $name = $email = $phone = $subject = $message = '';
        } else {
            $error = "Failed to send message. Please try again.";
        }
    }
}
?>

<!-- Page Header -->
<section class="bg-dark text-white py-5">
    <div class="container">
        <div class="text-center">
            <h1 class="display-4 fw-bold mb-3">Contact <span class="text-luxury-gold">Us</span></h1>
            <p class="lead">We'd love to hear from you. Get in touch with us today!</p>
        </div>
    </div>
</section>

<!-- Contact Information -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="info-card">
                    <div class="icon"><i class="bi bi-telephone"></i></div>
                    <h5>Call Us</h5>
                    <p class="mb-0">Toll-Free: <strong>1800-123-4567</strong></p>
                    <p class="mb-0">Mon-Sat: 9:00 AM - 7:00 PM</p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="info-card">
                    <div class="icon"><i class="bi bi-envelope"></i></div>
                    <h5>Email Us</h5>
                    <p class="mb-0">General: <strong>info@Luxury Motorsbharat.com</strong></p>
                    <p class="mb-0">Sales: <strong>sales@Luxury Motorsbharat.com</strong></p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="info-card">
                    <div class="icon"><i class="bi bi-pin-map"></i></div>
                    <h5>Visit Us</h5>
                    <p class="mb-0"><strong>Head Office</strong></p>
                    <p class="mb-0">Mumbai, Maharashtra, India</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 mb-4">
                <h2 class="section-title">Send Us a Message</h2>
                <p class="lead">Have a question or need assistance? Fill out the form and our team will respond promptly.</p>
                
                <div class="mt-4">
                    <h5>Why Contact Us?</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success"></i> Get detailed product information</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success"></i> Request a customized quote</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success"></i> Schedule a test drive</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success"></i> After-sales support</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success"></i> General inquiries</li>
                    </ul>
                </div>
                
                <div class="alert alert-info mt-4">
                    <i class="bi bi-info-circle"></i> <strong>Quick Response:</strong> We typically respond within 24 hours during business days.
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="card shadow border-0">
                    <div class="card-body p-4">
                        <?php if ($success): ?>
                            <div class="alert alert-success alert-custom">
                                <i class="bi bi-check-circle"></i> <?php echo $success; ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($error): ?>
                            <div class="alert alert-danger alert-custom">
                                <i class="bi bi-exclamation-circle"></i> <?php echo $error; ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="" id="contactForm">
                            <div class="mb-3">
                                <label class="form-label">Full Name *</label>
                                <input type="text" class="form-control form-control-custom" name="name" 
                                       value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>" required>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email Address *</label>
                                    <input type="email" class="form-control form-control-custom" name="email" 
                                           value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Phone Number *</label>
                                    <input type="tel" class="form-control form-control-custom" name="phone" 
                                           maxlength="10" placeholder="10-digit number"
                                           value="<?php echo isset($phone) ? htmlspecialchars($phone) : ''; ?>" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Subject *</label>
                                <select class="form-select form-control-custom" name="subject" required>
                                    <option value="">Select a subject...</option>
                                    <option value="Product Inquiry" <?php echo (isset($subject) && $subject == 'Product Inquiry') ? 'selected' : ''; ?>>Product Inquiry</option>
                                    <option value="Test Drive Request" <?php echo (isset($subject) && $subject == 'Test Drive Request') ? 'selected' : ''; ?>>Test Drive Request</option>
                                    <option value="Service & Maintenance" <?php echo (isset($subject) && $subject == 'Service & Maintenance') ? 'selected' : ''; ?>>Service & Maintenance</option>
                                    <option value="Feedback" <?php echo (isset($subject) && $subject == 'Feedback') ? 'selected' : ''; ?>>Feedback</option>
                                    <option value="Complaint" <?php echo (isset($subject) && $subject == 'Complaint') ? 'selected' : ''; ?>>Complaint</option>
                                    <option value="Other" <?php echo (isset($subject) && $subject == 'Other') ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Message *</label>
                                <textarea class="form-control form-control-custom" name="message" rows="5" 
                                          placeholder="Please provide detailed information about your inquiry..." 
                                          required><?php echo isset($message) ? htmlspecialchars($message) : ''; ?></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-primary-custom w-100">
                                <i class="bi bi-send"></i> Send Message
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-4">
            <h3 class="section-title">Find Us on Map</h3>
            <p class="text-muted">Visit any of our dealerships across India</p>
        </div>
        
        <div class="ratio ratio-16x9 shadow rounded overflow-hidden">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d241316.64283890344!2d72.74109953686835!3d19.08219783959425!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7c6306644edc1%3A0x5da4ed8f8d648c69!2sMumbai%2C%20Maharashtra!5e0!3m2!1sen!2sin!4v1234567890123!5m2!1sen!2sin" 
                    style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
        
        <div class="text-center mt-4">
            <a href="shopping-tools.php#dealers" class="btn btn-primary-custom">
                <i class="bi bi-pin-map"></i> View All Dealers
            </a>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Frequently Asked Questions</h2>
            <p class="section-subtitle">Quick answers to common questions</p>
        </div>
        
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="accordion" id="faqAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                How can I book a test drive?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                You can book a test drive through our website by visiting the Shopping Tools page or by calling our customer care at 1800-123-4567.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                What is the warranty coverage on Luxury Motors vehicles?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                All Luxury Motors vehicles come with a comprehensive warranty. Please contact your nearest dealer for specific warranty details for your chosen model.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                Do you offer financing options?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes, we offer flexible financing options through our financial partners. Visit any Luxury Motors dealership to discuss customized financing solutions.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                Where can I find service centers?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Luxury Motors has an extensive network of authorized service centers across India. Use our dealer locator on the Shopping Tools page to find the nearest service center.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
