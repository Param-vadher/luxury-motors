<?php
$page_title = "Showroom";
require_once 'includes/header.php';

// Fetch all cars
$cars_sql = "SELECT * FROM cars ORDER BY name ASC";
$cars_result = mysqli_query($conn, $cars_sql);

// Get unique body types and fuel types for filters
$body_types_sql = "SELECT DISTINCT body_type FROM cars ORDER BY body_type";
$body_types_result = mysqli_query($conn, $body_types_sql);

$fuel_types_sql = "SELECT DISTINCT fuel_type FROM cars ORDER BY fuel_type";
$fuel_types_result = mysqli_query($conn, $fuel_types_sql);
?>

<!-- Page Header -->
<section class="bg-dark text-white py-5">
    <div class="container">
        <div class="text-center">
            <h1 class="display-4 fw-bold mb-3">Our <span class="text-luxury-gold">Showroom</span></h1>
            <p class="lead">Explore our complete range of vehicles and find your perfect match</p>
        </div>
    </div>
</section>

<!-- Filter Section -->
<section class="py-4 bg-light">
    <div class="container">
        <div class="filter-section">
            <div class="row g-3 align-items-end">
                <div class="col-lg-3 col-md-6">
                    <label class="form-label">Search by Name</label>
                    <input type="text" class="form-control" id="searchInput" 
                           placeholder="e.g., Titan, Horizon..." 
                           onkeyup="filterCars()">
                </div>
                
                <div class="col-lg-2 col-md-6">
                    <label class="form-label">Body Type</label>
                    <select class="form-select" id="bodyTypeFilter" onchange="filterCars()">
                        <option value="">All Types</option>
                        <?php while ($body = mysqli_fetch_assoc($body_types_result)): ?>
                            <option value="<?php echo strtolower($body['body_type']); ?>">
                                <?php echo htmlspecialchars($body['body_type']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="col-lg-2 col-md-6">
                    <label class="form-label">Fuel Type</label>
                    <select class="form-select" id="fuelTypeFilter" onchange="filterCars()">
                        <option value="">All Fuels</option>
                        <?php 
                        mysqli_data_seek($fuel_types_result, 0);
                        while ($fuel = mysqli_fetch_assoc($fuel_types_result)): 
                            $fuel_options = explode('/', $fuel['fuel_type']);
                            foreach ($fuel_options as $f):
                                $f = trim($f);
                        ?>
                            <option value="<?php echo strtolower($f); ?>">
                                <?php echo htmlspecialchars($f); ?>
                            </option>
                        <?php 
                            endforeach;
                        endwhile; 
                        ?>
                    </select>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <label class="form-label">Price Range</label>
                    <select class="form-select" id="priceRangeFilter" onchange="filterCars()">
                        <option value="">All Prices</option>
                        <option value="0-1000000">Under ₹10 Lakh</option>
                        <option value="1000000-2000000">₹10 - 20 Lakh</option>
                        <option value="2000000-3500000">₹20 - 35 Lakh</option>
                        <option value="3500000-10000000">Above ₹35 Lakh</option>
                    </select>
                </div>
                
                <div class="col-lg-2 col-md-6">
                    <button class="btn btn-outline-secondary w-100" onclick="resetFilters()">
                        <i class="bi bi-arrow-clockwise"></i> Reset
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Cars Grid -->
<section class="py-5">
    <div class="container">
        <div class="row g-4" id="carsGrid">
            <?php 
            mysqli_data_seek($cars_result, 0);
            while ($car = mysqli_fetch_assoc($cars_result)): 
            ?>
                <div class="col-lg-4 col-md-6 car-card-item" 
                     data-name="<?php echo strtolower($car['name']); ?>"
                     data-body="<?php echo strtolower($car['body_type']); ?>"
                     data-fuel="<?php echo strtolower($car['fuel_type']); ?>"
                     data-price="<?php echo $car['price_min']; ?>"
                     style="transition: all 0.3s ease;">
                    <div class="card car-card h-100">
                        <img src="<?php echo htmlspecialchars($car['image']); ?>" 
                             class="card-img-top" 
                             alt="<?php echo htmlspecialchars($car['name']);?>">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?php echo htmlspecialchars($car['name']); ?></h5>
                            <p class="price">₹<?php echo number_format($car['price_min'] / 100000, 2); ?> - <?php echo number_format($car['price_max'] / 100000, 2); ?> Lakh</p>
                            
                            <div class="mb-3">
                                <span class="badge badge-body">
                                    <i class="bi bi-car-front-fill"></i> <?php echo htmlspecialchars($car['body_type']); ?>
                                </span>
                                <span class="badge badge-fuel">
                                    <i class="bi bi-fuel-pump"></i> <?php echo htmlspecialchars($car['fuel_type']); ?>
                                </span>
                            </div>
                            
                            <div class="mb-3">
                                <small class="text-muted">
                                    <i class="bi bi-speedometer2"></i> <?php echo htmlspecialchars($car['mileage']); ?> | 
                                    <i class="bi bi-people"></i> <?php echo $car['seating_capacity']; ?> Seater | 
                                    <i class="bi bi-gear"></i> <?php echo htmlspecialchars($car['transmission']); ?>
                                </small>
                            </div>
                            
                            <p class="card-text text-muted small flex-grow-1">
                                <?php echo substr(htmlspecialchars($car['description']), 0, 120); ?>...
                            </p>
                            
                            <div class="d-flex gap-2 mt-auto">
                                <a href="car-details.php?id=<?php echo $car['id']; ?>" 
                                   class="btn btn-outline-dark btn-sm flex-fill">
                                    <i class="bi bi-eye"></i> Details
                                </a>
                                <a href="shopping-tools.php?car=<?php echo $car['id']; ?>#testdrive" 
                                   class="btn btn-primary-custom btn-sm flex-fill">
                                    <i class="bi bi-calendar"></i> Book Test Drive
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
        
        <!-- No Results Message -->
        <div id="noResults" class="text-center py-5" style="display: none;">
            <i class="bi bi-search display-1 text-muted"></i>
            <h4 class="mt-3">No vehicles found</h4>
            <p class="text-muted">Try adjusting your filters or search criteria</p>
            <button class="btn btn-primary-custom" onclick="resetFilters()">
                <i class="bi bi-arrow-clockwise"></i> Reset Filters
            </button>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5 bg-dark text-white">
    <div class="container text-center">
        <h3 class="mb-3">Can't Find What You're Looking For?</h3>
        <p class="lead mb-4">Our team is here to help you find the perfect Luxury Motors vehicle</p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="contact.php" class="btn btn-primary-custom">
                <i class="bi bi-telephone"></i> Contact Us
            </a>
            <a href="shopping-tools.php#dealers" class="btn btn-outline-light">
                <i class="bi bi-pin-map"></i> Find a Dealer
            </a>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
