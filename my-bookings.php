<?php
$page_title = "My Bookings";
require_once 'includes/header.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user bookings
$bookings_sql = "SELECT tb.*, c.name as car_name 
                 FROM test_drive_bookings tb 
                 JOIN cars c ON tb.car_id = c.id 
                 WHERE tb.user_id = $user_id 
                 ORDER BY tb.created_at DESC";
$bookings_result = mysqli_query($conn, $bookings_sql);
?>

<!-- Page Header -->
<section class="bg-dark text-white py-5">
    <div class="container">
        <div class="text-center">
            <h1 class="display-5 fw-bold mb-3">My <span class="text-luxury-gold">Bookings</span></h1>
            <p class="lead">View and manage your test drive bookings</p>
        </div>
    </div>
</section>

<!-- Bookings Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 mb-4">
                <div class="list-group shadow">
                    <a href="profile.php" class="list-group-item list-group-item-action">
                        <i class="bi bi-person"></i> My Profile
                    </a>
                    <a href="my-bookings.php" class="list-group-item list-group-item-action active">
                        <i class="bi bi-calendar-check"></i> My Bookings
                    </a>
                    <a href="logout.php" class="list-group-item list-group-item-action text-luxury-gold">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </div>
            </div>
            
            <div class="col-lg-9">
                <div class="card shadow border-0">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="mb-0"><i class="bi bi-calendar-check text-luxury-gold"></i> Test Drive Bookings</h4>
                            <a href="shopping-tools.php#testdrive" class="btn btn-primary-custom btn-sm">
                                <i class="bi bi-plus-circle"></i> New Booking
                            </a>
                        </div>
                        
                        <?php if (mysqli_num_rows($bookings_result) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Booking ID</th>
                                            <th>Car Model</th>
                                            <th>Date & Time</th>
                                            <th>City</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($booking = mysqli_fetch_assoc($bookings_result)): ?>
                                            <tr>
                                                <td><strong>#<?php echo str_pad($booking['id'], 5, '0', STR_PAD_LEFT); ?></strong></td>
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
                                                    <span class="badge bg-<?php echo $class; ?>">
                                                        <?php echo $booking['status']; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-dark" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#viewBooking<?php echo $booking['id']; ?>">
                                                        <i class="bi bi-eye"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                            
                                            <!-- Booking Details Modal -->
                                            <div class="modal fade" id="viewBooking<?php echo $booking['id']; ?>" tabindex="-1">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header bg-dark text-white">
                                                            <h5 class="modal-title">Booking Details #<?php echo str_pad($booking['id'], 5, '0', STR_PAD_LEFT); ?></h5>
                                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <dl class="row">
                                                                <dt class="col-sm-4">Car Model:</dt>
                                                                <dd class="col-sm-8"><?php echo htmlspecialchars($booking['car_name']); ?></dd>
                                                                
                                                                <dt class="col-sm-4">Name:</dt>
                                                                <dd class="col-sm-8"><?php echo htmlspecialchars($booking['name']); ?></dd>
                                                                
                                                                <dt class="col-sm-4">Email:</dt>
                                                                <dd class="col-sm-8"><?php echo htmlspecialchars($booking['email']); ?></dd>
                                                                
                                                                <dt class="col-sm-4">Phone:</dt>
                                                                <dd class="col-sm-8"><?php echo htmlspecialchars($booking['phone']); ?></dd>
                                                                
                                                                <dt class="col-sm-4">City:</dt>
                                                                <dd class="col-sm-8"><?php echo htmlspecialchars($booking['city']); ?></dd>
                                                                
                                                                <dt class="col-sm-4">Preferred Date:</dt>
                                                                <dd class="col-sm-8"><?php echo date('d F Y', strtotime($booking['preferred_date'])); ?></dd>
                                                                
                                                                <dt class="col-sm-4">Preferred Time:</dt>
                                                                <dd class="col-sm-8"><?php echo date('h:i A', strtotime($booking['preferred_time'])); ?></dd>
                                                                
                                                                <dt class="col-sm-4">Status:</dt>
                                                                <dd class="col-sm-8">
                                                                    <span class="badge bg-<?php echo $status_class[$booking['status']]; ?>">
                                                                        <?php echo $booking['status']; ?>
                                                                    </span>
                                                                </dd>
                                                                
                                                                <dt class="col-sm-4">Booked On:</dt>
                                                                <dd class="col-sm-8"><?php echo date('d F Y, h:i A', strtotime($booking['created_at'])); ?></dd>
                                                            </dl>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <i class="bi bi-calendar-x display-1 text-muted"></i>
                                <h4 class="mt-3">No Bookings Yet</h4>
                                <p class="text-muted mb-4">You haven't booked any test drives. Start exploring our showroom!</p>
                                <a href="showroom.php" class="btn btn-primary-custom">
                                    <i class="bi bi-car-front"></i> Browse Showroom
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <?php if (mysqli_num_rows($bookings_result) > 0): ?>
                    <div class="alert alert-info mt-4">
                        <i class="bi bi-info-circle"></i> <strong>Note:</strong> For any changes or cancellations, please contact our customer care at 1800-123-4567 or visit your nearest dealer.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
