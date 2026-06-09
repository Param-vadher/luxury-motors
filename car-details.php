<?php
require_once 'includes/db.php';

// Get car ID from URL
$car_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch car details
$car_sql = "SELECT * FROM cars WHERE id = $car_id";
$car_result = mysqli_query($conn, $car_sql);

if (mysqli_num_rows($car_result) == 0) {
    header("Location: showroom.php");
    exit();
}

$car = mysqli_fetch_assoc($car_result);
$page_title = $car['name'];

require_once 'includes/header.php';
?>

<!-- Car Hero Section -->
<section class="bg-dark text-white py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-3"><?php echo htmlspecialchars($car['name']); ?></h1>
                <p class="lead mb-4"><?php echo htmlspecialchars($car['description']); ?></p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="shopping-tools.php?car=<?php echo $car['id']; ?>#testdrive" class="btn btn-primary-custom">
                        <i class="bi bi-calendar-check"></i> Book Test Drive
                    </a>
                    <a href="shopping-tools.php#dealers" class="btn btn-outline-light">
                        <i class="bi bi-pin-map"></i> Find Dealer
                    </a>
                </div>
            </div>
            <div class="col-lg-6 mt-4 mt-lg-0">
                <img src="<?php echo htmlspecialchars($car['image']); ?>" 
                     class="img-fluid rounded shadow"
                     alt="<?php echo htmlspecialchars($car['name']);?>">
            </div>
        </div>
    </div>
</section>

<!-- Key Specs -->
<section class="py-4 bg-light">
    <div class="container">
        <div class="row text-center g-3">
            <div class="col-6 col-md-3">
                <div class="bg-white p-3 rounded shadow-sm">
                    <i class="bi bi-currency-rupee fs-3 text-luxury-gold"></i>
                    <h6 class="mt-2 mb-0">Starting Price</h6>
                    <p class="mb-0 fw-bold">₹<?php echo number_format($car['price_min'] / 100000, 2); ?> Lakh</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="bg-white p-3 rounded shadow-sm">
                    <i class="bi bi-fuel-pump fs-3 text-luxury-gold"></i>
                    <h6 class="mt-2 mb-0">Fuel Type</h6>
                    <p class="mb-0 fw-bold"><?php echo htmlspecialchars($car['fuel_type']); ?></p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="bg-white p-3 rounded shadow-sm">
                    <i class="bi bi-speedometer2 fs-3 text-luxury-gold"></i>
                    <h6 class="mt-2 mb-0">Mileage</h6>
                    <p class="mb-0 fw-bold"><?php echo htmlspecialchars($car['mileage']); ?></p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="bg-white p-3 rounded shadow-sm">
                    <i class="bi bi-people fs-3 text-luxury-gold"></i>
                    <h6 class="mt-2 mb-0">Seating</h6>
                    <p class="mb-0 fw-bold"><?php echo $car['seating_capacity']; ?> Seater</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Detailed Specs -->
<section class="py-5">
    <div class="container">
        <ul class="nav nav-tabs mb-4" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" data-bs-toggle="tab" href="#overview">Overview</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#specifications">Specifications</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#features">Features</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#safety">Safety</a>
            </li>
        </ul>
        
        <div class="tab-content">
            <!-- Overview Tab -->
            <div class="tab-pane fade show active" id="overview">
                <div class="row">
                    <div class="col-lg-8">
                        <h3 class="mb-4">About <?php echo htmlspecialchars($car['name']); ?></h3>
                        <p><?php echo nl2br(htmlspecialchars($car['description'])); ?></p>
                        
                        <h4 class="mt-4 mb-3">Why Choose <?php echo htmlspecialchars($car['name']); ?>?</h4>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success"></i> Superior build quality and reliability</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success"></i> Excellent fuel efficiency</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success"></i> Advanced safety features</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success"></i> Comfortable and spacious interiors</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success"></i> Low maintenance costs</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success"></i> High resale value</li>
                        </ul>
                    </div>
                    <div class="col-lg-4">
                        <div class="card bg-light border-0">
                            <div class="card-body">
                                <h5 class="card-title">Price Range</h5>
                                <h3 class="text-luxury-gold">₹<?php echo number_format($car['price_min'] / 100000, 2); ?> - <?php echo number_format($car['price_max'] / 100000, 2); ?> Lakh</h3>
                                <p class="small text-muted">*Ex-showroom price</p>
                                <hr>
                                <a href="shopping-tools.php?car=<?php echo $car['id']; ?>#testdrive" class="btn btn-primary-custom w-100 mb-2">
                                    <i class="bi bi-calendar"></i> Book Test Drive
                                </a>
                                <a href="contact.php" class="btn btn-outline-dark w-100 mb-2">
                                    <i class="bi bi-chat-dots"></i> Get Quote
                                </a>
                                <a href="showroom.php" class="btn btn-outline-secondary w-100">
                                    <i class="bi bi-arrow-left"></i> Back to Showroom
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Specifications Tab -->
            <div class="tab-pane fade" id="specifications">
                <h3 class="mb-4">Technical Specifications</h3>
                <div class="table-responsive specs-table">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Specification</th>
                                <th>Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Body Type</strong></td>
                                <td><?php echo htmlspecialchars($car['body_type']); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Fuel Type</strong></td>
                                <td><?php echo htmlspecialchars($car['fuel_type']); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Transmission</strong></td>
                                <td><?php echo htmlspecialchars($car['transmission']); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Seating Capacity</strong></td>
                                <td><?php echo $car['seating_capacity']; ?> Persons</td>
                            </tr>
                            <tr>
                                <td><strong>Mileage</strong></td>
                                <td><?php echo htmlspecialchars($car['mileage']); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Engine Type</strong></td>
                                <td>4-Cylinder In-line</td>
                            </tr>
                            <tr>
                                <td><strong>Displacement</strong></td>
                                <td>1462 - 2755 cc</td>
                            </tr>
                            <tr>
                                <td><strong>Drive Type</strong></td>
                                <td>FWD / AWD</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Features Tab -->
            <div class="tab-pane fade" id="features">
                <h3 class="mb-4">Key Features</h3>
                <div class="row g-4">
                    <div class="col-md-6">
                        <h5><i class="bi bi-display text-luxury-gold"></i> Comfort & Convenience</h5>
                        <ul>
                            <li>Premium upholstery with leather seats</li>
                            <li>Automatic climate control</li>
                            <li>Touchscreen infotainment system</li>
                            <li>Apple CarPlay & Android Auto</li>
                            <li>Wireless charging</li>
                            <li>Cruise control</li>
                            <li>Keyless entry & start</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h5><i class="bi bi-soundwave text-luxury-gold"></i> Entertainment</h5>
                        <ul>
                            <li>Premium audio system</li>
                            <li>Bluetooth connectivity</li>
                            <li>USB & AUX ports</li>
                            <li>Voice command system</li>
                            <li>Rear seat entertainment</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h5><i class="bi bi-gear text-luxury-gold"></i> Performance</h5>
                        <ul>
                            <li>Advanced engine technology</li>
                            <li>Eco driving mode</li>
                            <li>Hill start assist</li>
                            <li>Traction control</li>
                            <li>Sport mode</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h5><i class="bi bi-lightbulb text-luxury-gold"></i> Lighting</h5>
                        <ul>
                            <li>LED headlamps with DRLs</li>
                            <li>LED tail lamps</li>
                            <li>Fog lamps</li>
                            <li>Ambient lighting</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Safety Tab -->
            <div class="tab-pane fade" id="safety">
                <h3 class="mb-4">Safety Features</h3>
                <div class="alert alert-info">
                    <i class="bi bi-shield-check"></i> This vehicle meets all Indian safety standards and has earned a high safety rating.
                </div>
                <div class="row g-4">
                    <div class="col-md-6">
                        <h5><i class="bi bi-shield-fill-check text-luxury-gold"></i> Active Safety</h5>
                        <ul>
                            <li>Multiple airbags (driver, passenger, side, curtain)</li>
                            <li>ABS with EBD</li>
                            <li>Brake assist</li>
                            <li>Vehicle stability control</li>
                            <li>Traction control system</li>
                            <li>Parking sensors (front & rear)</li>
                            <li>Reverse camera</li>
                            <li>Blind spot monitoring</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h5><i class="bi bi-shield-check text-luxury-gold"></i> Passive Safety</h5>
                        <ul>
                            <li>High-strength body structure</li>
                            <li>Crumple zones</li>
                            <li>Seatbelt pre-tensioners</li>
                            <li>ISOFIX child seat mounts</li>
                            <li>Impact-absorbing bumpers</li>
                            <li>Anti-theft alarm system</li>
                            <li>Immobilizer</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
