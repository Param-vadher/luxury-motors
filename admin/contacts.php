<?php
$page_title = "Contact Messages";
require_once 'includes/header.php';

$success = '';
$error = '';

// Handle mark as read/unread
if (isset($_POST['toggle_read'])) {
    $contact_id = intval($_POST['contact_id']);
    $is_read = intval($_POST['is_read']);
    
    $sql = "UPDATE contacts SET is_read=$is_read WHERE id=$contact_id";
    if (mysqli_query($conn, $sql)) {
        $success = "Status updated successfully!";
    } else {
        $error = "Failed to update status";
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    if (mysqli_query($conn, "DELETE FROM contacts WHERE id=$delete_id")) {
        $success = "Message deleted successfully!";
    } else {
        $error = "Failed to delete message";
    }
}

// Fetch all contacts
$contacts_sql = "SELECT * FROM contacts ORDER BY created_at DESC";
$contacts_result = mysqli_query($conn, $contacts_sql);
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
        <h5 class="mb-4"><i class="bi bi-envelope-fill text-luxury-gold"></i> All Contact Messages</h5>
        
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Contact Info</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($contact = mysqli_fetch_assoc($contacts_result)): ?>
                        <tr class="<?php echo $contact['is_read'] == 0 ? 'table-warning' : ''; ?>">
                            <td><?php echo $contact['id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($contact['name']); ?></strong></td>
                            <td>
                                <?php echo htmlspecialchars($contact['email']); ?><br>
                                <small class="text-muted"><?php echo htmlspecialchars($contact['phone']); ?></small>
                            </td>
                            <td><?php echo htmlspecialchars($contact['subject']); ?></td>
                            <td>
                                <button class="btn btn-sm btn-link" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#viewMessage<?php echo $contact['id']; ?>">
                                    View Message
                                </button>
                            </td>
                            <td><?php echo date('d M Y, h:i A', strtotime($contact['created_at'])); ?></td>
                            <td>
                                <?php if ($contact['is_read'] == 1): ?>
                                    <span class="badge bg-success">Read</span>
                                <?php else: ?>
                                    <span class="badge bg-warning">Unread</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="contact_id" value="<?php echo $contact['id']; ?>">
                                    <input type="hidden" name="is_read" value="<?php echo $contact['is_read'] == 1 ? 0 : 1; ?>">
                                    <button type="submit" name="toggle_read" class="btn btn-sm btn-outline-primary" 
                                            title="<?php echo $contact['is_read'] == 1 ? 'Mark as Unread' : 'Mark as Read'; ?>">
                                        <i class="bi bi-<?php echo $contact['is_read'] == 1 ? 'envelope' : 'envelope-open'; ?>"></i>
                                    </button>
                                </form>
                                <a href="?delete=<?php echo $contact['id']; ?>" 
                                   class="btn btn-sm btn-outline-danger" 
                                   onclick="return confirmDelete('Are you sure you want to delete this message?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        
                        <!-- View Message Modal -->
                        <div class="modal fade" id="viewMessage<?php echo $contact['id']; ?>" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header bg-dark text-white">
                                        <h5 class="modal-title">Contact Message #<?php echo $contact['id']; ?></h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <p><strong>Name:</strong> <?php echo htmlspecialchars($contact['name']); ?></p>
                                                <p><strong>Email:</strong> <?php echo htmlspecialchars($contact['email']); ?></p>
                                            </div>
                                            <div class="col-md-6">
                                                <p><strong>Phone:</strong> <?php echo htmlspecialchars($contact['phone']); ?></p>
                                                <p><strong>Date:</strong> <?php echo date('d F Y, h:i A', strtotime($contact['created_at'])); ?></p>
                                            </div>
                                        </div>
                                        
                                        <hr>
                                        
                                        <div class="mb-3">
                                            <strong>Subject:</strong>
                                            <p class="mb-0"><?php echo htmlspecialchars($contact['subject']); ?></p>
                                        </div>
                                        
                                        <div>
                                            <strong>Message:</strong>
                                            <div class="p-3 bg-light rounded mt-2">
                                                <?php echo nl2br(htmlspecialchars($contact['message'])); ?>
                                            </div>
                                        </div>
                                        
                                        <hr>
                                        
                                        <div class="d-flex gap-2">
                                            <a href="mailto:<?php echo htmlspecialchars($contact['email']); ?>" 
                                               class="btn btn-primary-custom">
                                                <i class="bi bi-reply"></i> Reply via Email
                                            </a>
                                            <a href="tel:<?php echo htmlspecialchars($contact['phone']); ?>" 
                                               class="btn btn-outline-dark">
                                                <i class="bi bi-telephone"></i> Call
                                            </a>
                                        </div>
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
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
