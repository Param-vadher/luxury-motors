<?php
$page_title = "Shopping Tools";
require_once 'includes/header.php';

// Handle test drive booking
$booking_success = '';
$booking_error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['book_test_drive'])) {
    $car_id = intval($_POST['car_id']);
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $city = mysqli_real_escape_string($conn, trim($_POST['city']));
    $preferred_date = mysqli_real_escape_string($conn, $_POST['preferred_date']);
    $preferred_time = mysqli_real_escape_string($conn, $_POST['preferred_time']);
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : NULL;
    
    // Validation
    if (empty($name) || empty($email) || empty($phone) || empty($city) || empty($preferred_date) || empty($preferred_time) || $car_id == 0) {
        $booking_error = "All fields are required";
    } else {
        $sql = "INSERT INTO test_drive_bookings (user_id, car_id, name, email, phone, city, preferred_date, preferred_time, status) 
                VALUES (" . ($user_id ? $user_id : "NULL") . ", $car_id, '$name', '$email', '$phone', '$city', '$preferred_date', '$preferred_time', 'Pending')";
        
        if (mysqli_query($conn, $sql)) {
            $booking_success = "Test drive booking submitted successfully! We'll contact you soon.";
        } else {
            $booking_error = "Booking failed. Please try again.";
        }
    }
}

// Fetch dealers
$dealers_sql = "SELECT * FROM dealers ORDER BY city ASC";
$dealers_result = mysqli_query($conn, $dealers_sql);

// Fetch cars for test drive dropdown
$cars_sql = "SELECT id, name FROM cars ORDER BY name ASC";
$cars_result = mysqli_query($conn, $cars_sql);

// Pre-select car if coming from car details page
$preselected_car = isset($_GET['car']) ? intval($_GET['car']) : 0;
?>

<!-- Page Header -->
<section class="bg-dark text-white py-5">
    <div class="container">
        <div class="text-center">
            <h1 class="display-4 fw-bold mb-3">Shopping <span class="text-luxury-gold">Tools</span></h1>
            <p class="lead">Everything you need to make an informed decision</p>
        </div>
    </div>
</section>

<!-- Tools Overview -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3 col-6">
                <a href="#testdrive" class="text-decoration-none">
                    <div class="info-card">
                        <div class="icon"><i class="bi bi-calendar-check"></i></div>
                        <h5>Book Test Drive</h5>
                    </div>
                </a>
            </div>
            <div class="col-md-3 col-6">
                <a href="#dealers" class="text-decoration-none">
                    <div class="info-card">
                        <div class="icon"><i class="bi bi-pin-map"></i></div>
                        <h5>Find a Dealer</h5>
                    </div>
                </a>
            </div>
            <div class="col-md-3 col-6">
                <a href="showroom.php" class="text-decoration-none">
                    <div class="info-card">
                        <div class="icon"><i class="bi bi-currency-rupee"></i></div>
                        <h5>Price List</h5>
                    </div>
                </a>
            </div>
            <div class="col-md-3 col-6">
                <a href="contact.php" class="text-decoration-none">
                    <div class="info-card">
                        <div class="icon"><i class="bi bi-chat-dots"></i></div>
                        <h5>Get Quote</h5>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Test Drive Booking Section -->
<section class="py-5" id="testdrive">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 mb-4">
                <h2 class="section-title">Book a Test Drive</h2>
                <p class="lead">Experience the Luxury Motors difference firsthand. Schedule your test drive today and discover why Luxury Motors is the choice of millions.</p>
                
                <div class="mt-4">
                    <h5>Why Book a Test Drive?</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success"></i> Feel the superior driving experience</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success"></i> Explore advanced features</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success"></i> Get expert guidance</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success"></i> No obligation to purchase</li>
                    </ul>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="card shadow border-0">
                    <div class="card-body p-4">
                        <h4 class="mb-4"><i class="bi bi-calendar-check text-luxury-gold"></i> Schedule Your Test Drive</h4>
                        
                        <?php if ($booking_success): ?>
                            <div class="alert alert-success alert-custom">
                                <i class="bi bi-check-circle"></i> <?php echo $booking_success; ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($booking_error): ?>
                            <div class="alert alert-danger alert-custom">
                                <i class="bi bi-exclamation-circle"></i> <?php echo $booking_error; ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="#testdrive">
                            <div class="mb-3">
                                <label class="form-label">Select Car *</label>
                                <select class="form-select form-control-custom" name="car_id" required>
                                    <option value="">Choose a model...</option>
                                    <?php while ($car = mysqli_fetch_assoc($cars_result)): ?>
                                        <option value="<?php echo $car['id']; ?>" <?php echo ($car['id'] == $preselected_car) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($car['name']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Full Name *</label>
                                    <input type="text" class="form-control form-control-custom" name="name" 
                                           value="<?php echo isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : ''; ?>" required>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email *</label>
                                    <input type="email" class="form-control form-control-custom" name="email" 
                                           value="<?php echo isset($_SESSION['user_email']) ? htmlspecialchars($_SESSION['user_email']) : ''; ?>" required>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Phone *</label>
                                    <input type="tel" class="form-control form-control-custom" name="phone" maxlength="10" required>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">City *</label>
                                    <input type="text" class="form-control form-control-custom" name="city" required>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Preferred Date *</label>
                                    <input type="date" class="form-control form-control-custom" name="preferred_date" 
                                           min="<?php echo date('Y-m-d'); ?>" required>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Preferred Time *</label>
                                    <select class="form-select form-control-custom" name="preferred_time" required>
                                        <option value="">Select time...</option>
                                        <option value="09:00:00">09:00 AM</option>
                                        <option value="10:00:00">10:00 AM</option>
                                        <option value="11:00:00">11:00 AM</option>
                                        <option value="12:00:00">12:00 PM</option>
                                        <option value="14:00:00">02:00 PM</option>
                                        <option value="15:00:00">03:00 PM</option>
                                        <option value="16:00:00">04:00 PM</option>
                                        <option value="17:00:00">05:00 PM</option>
                                    </select>
                                </div>
                            </div>
                            
                            <button type="submit" name="book_test_drive" class="btn btn-primary-custom w-100">
                                <i class="bi bi-calendar-check"></i> Book Test Drive
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Find a Dealer Section -->
<section class="py-5 bg-light" id="dealers">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Find a Dealer Near You</h2>
            <p class="section-subtitle">Visit our authorized dealers for expert assistance and service</p>
        </div>
        
        <div class="row g-4">
            <?php while ($dealer = mysqli_fetch_assoc($dealers_result)): ?>
                <div class="col-lg-6">
                    <div class="card dealer-card h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h5 class="card-title mb-1"><?php echo htmlspecialchars($dealer['name']); ?></h5>
                                    <span class="badge bg-danger"><?php echo htmlspecialchars($dealer['city']); ?></span>
                                </div>
                                <i class="bi bi-geo-alt-fill fs-3 text-luxury-gold"></i>
                            </div>
                            
                            <p class="mb-2">
                                <i class="bi bi-pin-map text-muted"></i>
                                <strong>Address:</strong><br>
                                <?php echo htmlspecialchars($dealer['address']); ?>
                            </p>
                            
                            <p class="mb-3">
                                <i class="bi bi-telephone text-muted"></i>
                                <strong>Phone:</strong> <a href="tel:<?php echo $dealer['phone']; ?>"><?php echo htmlspecialchars($dealer['phone']); ?></a>
                            </p>
                            
                            <div class="d-flex gap-2">
                                <a href="tel:<?php echo $dealer['phone']; ?>" class="btn btn-outline-dark btn-sm">
                                    <i class="bi bi-telephone"></i> Call Now
                                </a>
                                <a href="https://maps.google.com" target="_blank" class="btn btn-primary-custom btn-sm">
                                    <i class="bi bi-map"></i> Get Directions
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- Brochure Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Download Brochures</h2>
            <p class="section-subtitle">Get detailed information about our vehicles</p>
        </div>
        
        <div class="row g-4">
            <?php 
            mysqli_data_seek($cars_result, 0);
            while ($car = mysqli_fetch_assoc($cars_result)): 
            ?>
                <div class="col-lg-3 col-md-4 col-6">
                    <div class="card text-center h-100">
                        <div class="card-body">
                            <i class="bi bi-file-pdf fs-1 text-luxury-gold mb-3"></i>
                            <h6><?php echo htmlspecialchars($car['name']); ?></h6>
                            <a href="#" class="btn btn-outline-dark btn-sm mt-2">
                                <i class="bi bi-download"></i> Download
                            </a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
