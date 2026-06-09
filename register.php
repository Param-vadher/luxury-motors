<?php
$page_title = "Register";
require_once 'includes/db.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and validate inputs
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $phone_input = trim($_POST['phone']);
    $phone_digits = preg_replace('/\D+/', '', $phone_input);

    // Normalize common Indian prefixes such as +91, 91, or leading 0.
    if (strlen($phone_digits) === 12 && substr($phone_digits, 0, 2) === '91') {
        $phone_digits = substr($phone_digits, 2);
    } elseif (strlen($phone_digits) === 11 && substr($phone_digits, 0, 1) === '0') {
        $phone_digits = substr($phone_digits, 1);
    }

    $phone = mysqli_real_escape_string($conn, $phone_digits);
    $city = mysqli_real_escape_string($conn, trim($_POST['city']));
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    if (empty($name)) {
        $errors[] = "Name is required";
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required";
    }
    
    if (empty($phone) || !preg_match("/^[6-9]\d{9}$/", $phone)) {
        $errors[] = "Valid Indian mobile number is required (10 digits starting with 6-9)";
    }
    
    if (empty($city)) {
        $errors[] = "City is required";
    }
    
    if (empty($password) || strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters";
    }
    
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match";
    }
    
    // Check if email already exists
    if (empty($errors)) {
        $check_email = "SELECT id FROM users WHERE email = '$email'";
        $result = mysqli_query($conn, $check_email);
        if (mysqli_num_rows($result) > 0) {
            $errors[] = "Email already registered";
        }
    }
    
    // Insert into database
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (name, email, phone, password, city, role, status) 
                VALUES ('$name', '$email', '$phone', '$hashed_password', '$city', 'user', 'active')";
        
        if (mysqli_query($conn, $sql)) {
            $success = "Registration successful! You can now login.";
            // Clear form
            $name = $email = $phone = $city = '';
        } else {
            $errors[] = "Registration failed. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Luxury Motors</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h2 class="mb-0"><span class="text-luxury-gold">Luxury Motors</span> Bharat Cars</h2>
                <p class="mb-0 mt-2">Create Your Account</p>
            </div>
            <div class="auth-body">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger alert-custom">
                        <?php foreach ($errors as $error): ?>
                            <div><i class="bi bi-exclamation-circle"></i> <?php echo $error; ?></div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success alert-custom">
                        <i class="bi bi-check-circle"></i> <?php echo $success; ?>
                        <div class="mt-2">
                            <a href="login.php" class="btn btn-primary-custom btn-sm">Login Now</a>
                        </div>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="" id="registerForm">
                    <div class="mb-3">
                        <label class="form-label">Full Name *</label>
                        <input type="text" class="form-control form-control-custom" name="name" 
                               value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Email Address *</label>
                        <input type="email" class="form-control form-control-custom" name="email" 
                               value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Phone Number *</label>
                        <input type="tel" class="form-control form-control-custom" name="phone" 
                               placeholder="10-digit mobile number" maxlength="14" inputmode="numeric"
                               value="<?php echo isset($phone) ? htmlspecialchars($phone) : ''; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">City *</label>
                        <input type="text" class="form-control form-control-custom" name="city" 
                               value="<?php echo isset($city) ? htmlspecialchars($city) : ''; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Password *</label>
                        <input type="password" class="form-control form-control-custom" name="password" 
                               id="password" minlength="6" required 
                               onkeyup="displayPasswordStrength(this.value, 'passwordStrength')">
                        <div id="passwordStrength" class="mt-1"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Confirm Password *</label>
                        <input type="password" class="form-control form-control-custom" name="confirm_password" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary-custom w-100 mb-3">
                        <i class="bi bi-person-plus"></i> Register
                    </button>
                    
                    <div class="text-center">
                        <p class="mb-2">Already have an account? <a href="login.php" class="text-luxury-gold fw-bold">Login</a></p>
                        <a href="index.php" class="text-muted"><i class="bi bi-arrow-left"></i> Back to Home</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
