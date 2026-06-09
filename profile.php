<?php
$page_title = "My Profile";
require_once 'includes/header.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $city = mysqli_real_escape_string($conn, trim($_POST['city']));
    
    if (empty($name) || empty($phone) || empty($city)) {
        $error = "All fields are required";
    } else {
        $sql = "UPDATE users SET name = '$name', phone = '$phone', city = '$city' WHERE id = $user_id";
        
        if (mysqli_query($conn, $sql)) {
            $_SESSION['user_name'] = $name;
            $success = "Profile updated successfully!";
        } else {
            $error = "Failed to update profile";
        }
    }
}

// Fetch user data
$user_sql = "SELECT * FROM users WHERE id = $user_id";
$user_result = mysqli_query($conn, $user_sql);
$user = mysqli_fetch_assoc($user_result);
?>

<!-- Page Header -->
<section class="bg-dark text-white py-5">
    <div class="container">
        <div class="text-center">
            <h1 class="display-5 fw-bold mb-3">My <span class="text-luxury-gold">Profile</span></h1>
            <p class="lead">Manage your account information</p>
        </div>
    </div>
</section>

<!-- Profile Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 mb-4">
                <div class="card shadow border-0">
                    <div class="card-body text-center p-4">
                        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 100px; height: 100px;">
                            <i class="bi bi-person-circle fs-1 text-luxury-gold"></i>
                        </div>
                        <h4><?php echo htmlspecialchars($user['name']); ?></h4>
                        <p class="text-muted mb-3"><?php echo htmlspecialchars($user['email']); ?></p>
                        <span class="badge bg-success">Active Account</span>
                    </div>
                </div>
                
                <div class="list-group mt-4 shadow">
                    <a href="profile.php" class="list-group-item list-group-item-action active">
                        <i class="bi bi-person"></i> My Profile
                    </a>
                    <a href="my-bookings.php" class="list-group-item list-group-item-action">
                        <i class="bi bi-calendar-check"></i> My Bookings
                    </a>
                    <a href="logout.php" class="list-group-item list-group-item-action text-luxury-gold">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </div>
            </div>
            
            <div class="col-lg-8">
                <div class="card shadow border-0">
                    <div class="card-body p-4">
                        <h4 class="mb-4"><i class="bi bi-pencil-square text-luxury-gold"></i> Edit Profile</h4>
                        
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
                        
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label class="form-label">Full Name *</label>
                                <input type="text" class="form-control form-control-custom" name="name" 
                                       value="<?php echo htmlspecialchars($user['name']); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" class="form-control form-control-custom" 
                                       value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                                <small class="text-muted">Email cannot be changed</small>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Phone Number *</label>
                                    <input type="tel" class="form-control form-control-custom" name="phone" 
                                           maxlength="10" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">City *</label>
                                    <input type="text" class="form-control form-control-custom" name="city" 
                                           value="<?php echo htmlspecialchars($user['city']); ?>" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Member Since</label>
                                <input type="text" class="form-control form-control-custom" 
                                       value="<?php echo date('F d, Y', strtotime($user['created_at'])); ?>" disabled>
                            </div>
                            
                            <button type="submit" class="btn btn-primary-custom">
                                <i class="bi bi-save"></i> Update Profile
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
