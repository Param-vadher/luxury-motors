<?php
$page_title = "Dashboard";
require_once 'includes/header.php';

// Fetch statistics
$total_cars = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM cars"))['count'];
$total_bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM test_drive_bookings"))['count'];
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE role='user'"))['count'];
$total_contacts = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM contacts"))['count'];

// Recent bookings
$recent_bookings_sql = "SELECT tb.*, c.name as car_name, u.name as user_name 
                        FROM test_drive_bookings tb 
                        JOIN cars c ON tb.car_id = c.id 
                        LEFT JOIN users u ON tb.user_id = u.id 
                        ORDER BY tb.created_at DESC LIMIT 5";
$recent_bookings = mysqli_query($conn, $recent_bookings_sql);

// Status counts
$pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM test_drive_bookings WHERE status='Pending'"))['count'];
$confirmed = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM test_drive_bookings WHERE status='Confirmed'"))['count'];
?>

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    <div class="col-lg-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 text-uppercase" style="font-size: 0.8rem; letter-spacing: 1px;">Total Cars</p>
                    <h3 class="mb-0 fw-bold"><?php echo $total_cars; ?></h3>
                </div>
                <div class="icon">
                    <i class="bi bi-car-front-fill"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 text-uppercase" style="font-size: 0.8rem; letter-spacing: 1px;">Test Drives</p>
                    <h3 class="mb-0 fw-bold"><?php echo $total_bookings; ?></h3>
                </div>
                <div class="icon">
                    <i class="bi bi-calendar-check"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 text-uppercase" style="font-size: 0.8rem; letter-spacing: 1px;">Users</p>
                    <h3 class="mb-0 fw-bold"><?php echo $total_users; ?></h3>
                </div>
                <div class="icon">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 text-uppercase" style="font-size: 0.8rem; letter-spacing: 1px;">Messages</p>
                    <h3 class="mb-0 fw-bold"><?php echo $total_contacts; ?></h3>
                </div>
                <div class="icon">
                    <i class="bi bi-envelope-fill"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Booking Status -->
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h5 class="card-title mb-4"><i class="bi bi-graph-up text-luxury-gold"></i> Booking Status</h5>
                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <div class="p-3 bg-warning bg-opacity-10 rounded">
                            <h4 class="mb-0 text-warning"><?php echo $pending; ?></h4>
                            <small>Pending</small>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="p-3 bg-success bg-opacity-10 rounded">
                            <h4 class="mb-0 text-success"><?php echo $confirmed; ?></h4>
                            <small>Confirmed</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h5 class="card-title mb-4"><i class="bi bi-speedometer2 text-luxury-gold"></i> Quick Actions</h5>
                <div class="d-grid gap-3">
                    <a href="cars.php?action=add" class="btn btn-primary-custom w-100">
                        <i class="bi bi-plus-circle"></i> Add New Car
                    </a>
                    <a href="bookings.php" class="btn btn-outline-custom w-100" style="color: var(--pure-black) !important; border-color: var(--pure-black);">
                        <i class="bi bi-calendar-check"></i> View All Bookings
                    </a>
                    <a href="contacts.php" class="btn btn-outline-custom w-100" style="color: var(--pure-black) !important; border-color: var(--pure-black);">
                        <i class="bi bi-envelope"></i> Check Messages
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Bookings -->
<div class="card shadow-sm border-0" style="border-radius: 0;">
    <div class="card-body p-4">
        <h5 class="card-title mb-4" style="font-family: 'Playfair Display', serif; letter-spacing: 2px;"><i class="bi bi-clock-history text-luxury-gold"></i> Recent Test Drives</h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark" style="text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px;">
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Car Model</th>
                        <th>Date & Time</th>
                        <th>City</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($recent_bookings) > 0): ?>
                        <?php while ($booking = mysqli_fetch_assoc($recent_bookings)): ?>
                            <tr>
                                <td><strong>#<?php echo str_pad($booking['id'], 5, '0', STR_PAD_LEFT); ?></strong></td>
                                <td><?php echo htmlspecialchars($booking['name']); ?></td>
                                <td><?php echo htmlspecialchars($booking['car_name']); ?></td>
                                <td>
                                    <?php echo date('d M Y', strtotime($booking['preferred_date'])); ?><br>
                                    <small class="text-muted"><?php echo date('h:i A', strtotime($booking['preferred_time'])); ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($booking['city']); ?></td>
                                <td>
                                    <?php
                                    $status_class = [
                                        'Pending' => 'warning',
                                        'Confirmed' => 'success',
                                        'Completed' => 'info',
                                        'Cancelled' => 'danger'
                                    ];
                                    $class = $status_class[$booking['status']] ?? 'secondary';
                                    ?>
                                    <span class="badge bg-<?php echo $class; ?>"><?php echo $booking['status']; ?></span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">No bookings yet</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if (mysqli_num_rows($recent_bookings) > 0): ?>
            <div class="text-center mt-3">
                <a href="bookings.php" class="btn btn-outline-dark">View All Bookings <i class="bi bi-arrow-right"></i></a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
