<?php
$page_title = "Manage Bookings";
require_once 'includes/header.php';

$success = '';
$error = '';

// Handle status update
if (isset($_POST['update_status'])) {
    $booking_id = intval($_POST['booking_id']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    $sql = "UPDATE test_drive_bookings SET status='$status' WHERE id=$booking_id";
    if (mysqli_query($conn, $sql)) {
        $success = "Booking status updated successfully!";
    } else {
        $error = "Failed to update status";
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    if (mysqli_query($conn, "DELETE FROM test_drive_bookings WHERE id=$delete_id")) {
        $success = "Booking deleted successfully!";
    } else {
        $error = "Failed to delete booking";
    }
}

// Fetch all bookings
$bookings_sql = "SELECT tb.*, c.name as car_name, u.name as user_name 
                 FROM test_drive_bookings tb 
                 JOIN cars c ON tb.car_id = c.id 
                 LEFT JOIN users u ON tb.user_id = u.id 
                 ORDER BY tb.created_at DESC";
$bookings_result = mysqli_query($conn, $bookings_sql);
?>

<?php if ($success): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle"></i> <?php echo $success; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-circle"></i> <?php echo $error; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <h5 class="mb-4"><i class="bi bi-calendar-check text-luxury-gold"></i> All Test Drive Bookings</h5>
        
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Contact</th>
                        <th>Car Model</th>
                        <th>Date & Time</th>
                        <th>City</th>
                        <th>Status</th>
                        <th>Booked On</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($booking = mysqli_fetch_assoc($bookings_result)): ?>
                        <tr>
                            <td><strong>#<?php echo str_pad($booking['id'], 5, '0', STR_PAD_LEFT); ?></strong></td>
                            <td><?php echo htmlspecialchars($booking['name']); ?></td>
                            <td>
                                <?php echo htmlspecialchars($booking['email']); ?><br>
                                <small class="text-muted"><?php echo htmlspecialchars($booking['phone']); ?></small>
                            </td>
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
                            <td><?php echo date('d M Y, h:i A', strtotime($booking['created_at'])); ?></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editBooking<?php echo $booking['id']; ?>">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <a href="?delete=<?php echo $booking['id']; ?>" 
                                   class="btn btn-sm btn-outline-danger" 
                                   onclick="return confirmDelete('Are you sure you want to delete this booking?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        
                        <!-- Edit Status Modal -->
                        <div class="modal fade" id="editBooking<?php echo $booking['id']; ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header bg-dark text-white">
                                        <h5 class="modal-title">Update Booking Status #<?php echo str_pad($booking['id'], 5, '0', STR_PAD_LEFT); ?></h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form method="POST">
                                        <div class="modal-body">
                                            <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                            
                                            <p><strong>Customer:</strong> <?php echo htmlspecialchars($booking['name']); ?></p>
                                            <p><strong>Car:</strong> <?php echo htmlspecialchars($booking['car_name']); ?></p>
                                            <p><strong>Date:</strong> <?php echo date('d F Y, h:i A', strtotime($booking['preferred_date'] . ' ' . $booking['preferred_time'])); ?></p>
                                            
                                            <hr>
                                            
                                            <div class="mb-3">
                                                <label class="form-label">Update Status</label>
                                                <select class="form-select" name="status" required>
                                                    <option value="Pending" <?php echo $booking['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                                    <option value="Confirmed" <?php echo $booking['status'] == 'Confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                                    <option value="Completed" <?php echo $booking['status'] == 'Completed' ? 'selected' : ''; ?>>Completed</option>
                                                    <option value="Cancelled" <?php echo $booking['status'] == 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" name="update_status" class="btn btn-primary-custom">
                                                <i class="bi bi-save"></i> Update Status
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
