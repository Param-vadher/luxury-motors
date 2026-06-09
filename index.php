<?php
$page_title = "Home";
require_once 'includes/header.php';

// Fetch featured cars (showing 6 cars)
$featured_cars = [];

try {
    $featured_sql = "SELECT * FROM cars ORDER BY created_at DESC LIMIT 6";
    $featured_result = mysqli_query($conn, $featured_sql);

    if ($featured_result instanceof mysqli_result) {
        while ($car = mysqli_fetch_assoc($featured_result)) {
            $featured_cars[] = $car;
        }

        mysqli_free_result($featured_result);
    }
} catch (mysqli_sql_exception $e) {
    $featured_cars = [];
}
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-bg-img"></div>
    <div class="container">
        <div class="row align-items-center hero-content">
            <div class="col-lg-7" data-aos="fade-right" data-aos-duration="1000">
                <h1>
                    Experience the <span class="text-luxury-gold">Luxury Motors</span> Way
                </h1>
                <p class="tagline">Quality. Durability. Reliability.</p>
                <p class="lead mb-4">Discover a world of innovation, excellence, and trust. Your journey towards automotive perfection begins here.</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="showroom.php" class="btn btn-primary-custom">
                        <i class="bi bi-car-front"></i> Explore Showroom
                    </a>
                    <a href="shopping-tools.php#testdrive" class="btn btn-outline-custom">
                        <i class="bi bi-calendar-check"></i> Book a Test Drive
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Models Section -->
<section class="py-5 bg-light-grey">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="section-title">Featured Models</h2>
            <p class="section-subtitle">Explore our premium collection of vehicles crafted for excellence</p>
        </div>
        
        <div class="row g-4">
            <?php if (!empty($featured_cars)): ?>
                <?php $delay = 100; foreach ($featured_cars as $car): ?>
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                        <div class="card car-card">
                            <img src="<?php echo htmlspecialchars($car['image']); ?>" 
                                 class="card-img-top" 
                                 alt="<?php echo htmlspecialchars($car['name']);?>">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($car['name']); ?></h5>
                                <p class="price">₹<?php echo number_format($car['price_min'] / 100000, 2); ?> - <?php echo number_format($car['price_max'] / 100000, 2); ?> Lakh</p>
                                <div class="mb-3">
                                    <span class="badge badge-body"><?php echo htmlspecialchars($car['body_type']); ?></span>
                                    <span class="badge badge-fuel"><?php echo htmlspecialchars($car['fuel_type']); ?></span>
                                </div>
                                <p class="card-text text-muted small">
                                    <?php echo substr(htmlspecialchars($car['description']), 0, 100); ?>...
                                </p>
                                <div class="d-flex gap-2">
                                    <a href="car-details.php?id=<?php echo $car['id']; ?>" class="btn btn-outline-dark btn-sm flex-fill">
                                        <i class="bi bi-eye"></i> View Details
                                    </a>
                                    <a href="shopping-tools.php?car=<?php echo $car['id']; ?>#testdrive" class="btn btn-primary-custom btn-sm flex-fill">
                                        <i class="bi bi-calendar"></i> Test Drive
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php $delay += 100; endforeach; ?>
            <?php else: ?>
                <div class="col-12" data-aos="fade-in">
                    <div class="alert alert-warning mb-0">
                        Featured models are unavailable until the database is imported.
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-5">
            <a href="showroom.php" class="btn btn-primary-custom btn-lg">
                View All Models <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- Why Luxury Motors Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="section-title">Why Choose Luxury Motors?</h2>
            <p class="section-subtitle">Discover what makes Luxury Motors a leader in automotive excellence</p>
        </div>
        
        <div class="row g-4">
            <!-- Feature 1 -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="feature-block">
                    <img src="https://images.unsplash.com/photo-1568605117036-5fe5e7bab0b7?w=800&q=80" alt="Quality Assurance">
                    <div class="feature-overlay">
                        <div class="icon"><i class="bi bi-shield-check"></i></div>
                        <h4>Quality Assurance</h4>
                        <p>Every vehicle undergoes rigorous quality checks to ensure superior performance and reliability. Unwavering commitment to hypercar excellence.</p>
                    </div>
                </div>
            </div>
            
            <!-- Feature 2 -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="feature-block">
                    <img src="https://images.unsplash.com/photo-1503376760302-8ebf18e21820?w=800&q=80" alt="Durability">
                    <div class="feature-overlay">
                        <div class="icon"><i class="bi bi-gear-wide-connected"></i></div>
                        <h4>Durability</h4>
                        <p>Built to conquer. Engineered with aerospace precision and tested under extreme conditions to deliver unmatched durability for years to come.</p>
                    </div>
                </div>
            </div>
            
            <!-- Feature 3 -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="feature-block">
                    <img src="https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=800&q=80" alt="Reliability">
                    <div class="feature-overlay">
                        <div class="icon"><i class="bi bi-hand-thumbs-up"></i></div>
                        <h4>Reliability</h4>
                        <p>Trust in a brand that delivers consistent, breathtaking performance and absolute peace of mind on every journey.</p>
                    </div>
                </div>
            </div>
            
            <!-- Feature 4 -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="feature-block">
                    <img src="https://images.unsplash.com/photo-1552519507-da3b142c6e3d?w=800&q=80" alt="Eco-Friendly Innovation">
                    <div class="feature-overlay">
                        <div class="icon"><i class="bi bi-lightning-charge"></i></div>
                        <h4>Innovation</h4>
                        <p>Pushing the boundaries of speed and technology. Drive towards the future with our pioneering hybrid hypercar innovations.</p>
                    </div>
                </div>
            </div>
            
            <!-- Feature 5 -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="feature-block">
                    <img src="https://images.unsplash.com/photo-1563720223185-11003d516935?w=800&q=80" alt="Customer-First Philosophy">
                    <div class="feature-overlay">
                        <div class="icon"><i class="bi bi-person-hearts"></i></div>
                        <h4>Exclusive Service</h4>
                        <p>Experience world-class concierge service and support. Every owner is part of our elite, exclusive hypercar family.</p>
                    </div>
                </div>
            </div>
            
            <!-- Feature 6 -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="feature-block">
                    <img src="https://images.unsplash.com/photo-1502877338535-766e1452684a?w=800&q=80" alt="Award-Winning Excellence">
                    <div class="feature-overlay">
                        <div class="icon"><i class="bi bi-trophy"></i></div>
                        <h4>Excellence</h4>
                        <p>Recognized globally for automotive supremacy. We continue to shatter records and set industry standards worldwide.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section class="py-5 bg-dark text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8" data-aos="fade-right">
                <h3 class="mb-3">Ready to Experience Luxury Motors Excellence?</h3>
                <p class="lead mb-0">Visit our showroom, book a test drive, or speak with our expert team today.</p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0" data-aos="fade-left">
                <a href="shopping-tools.php" class="btn btn-primary-custom btn-lg">
                    Get Started <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

