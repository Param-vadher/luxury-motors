<?php
// Check if db.php is already included
if (!isset($conn)) {
    require_once __DIR__ . '/db.php';
}

// Get current page for active menu highlighting
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Luxury Motors</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="/Luxury_Motors/assets/images/favicon.png">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
    
    <!-- AOS Animation CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark py-3 fixed-top" style="background-color: #000; border-bottom: 1px solid rgba(255,255,255,0.05); transition: background-color 0.3s ease;">
        <div class="container-fluid px-4 px-lg-5 position-relative">
            
            <!-- Left Navigation -->
            <ul class="navbar-nav flex-row d-none d-lg-flex gap-4 align-items-center" style="font-family: 'Inter', sans-serif;">
                <li class="nav-item">
                    <a class="nav-link text-white <?php echo $current_page == 'index.php' ? 'fw-bold' : ''; ?>" href="index.php" style="font-size: 14px; font-weight: 400; text-transform: none; letter-spacing: 0.5px; padding: 0.5rem 0;">
                        <i class="bi bi-house-door me-1"></i> Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white <?php echo $current_page == 'showroom.php' ? 'fw-bold' : ''; ?>" href="showroom.php" style="font-size: 14px; font-weight: 400; text-transform: none; letter-spacing: 0.5px; padding: 0.5rem 0;">
                        <i class="bi bi-car-front me-1"></i> Showroom
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white <?php echo $current_page == 'shopping-tools.php' ? 'fw-bold' : ''; ?>" href="shopping-tools.php" style="font-size: 14px; font-weight: 400; text-transform: none; letter-spacing: 0.5px; padding: 0.5rem 0;">
                        <i class="bi bi-tools me-1"></i> Shopping Tools
                    </a>
                </li>
            </ul>

            <!-- Mobile Toggle (Left) -->
            <button class="navbar-toggler border-0 d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#mobileNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Center Logo -->
            <a class="navbar-brand m-0 p-0 d-flex justify-content-center align-items-center" href="/Luxury_Motors/index.php" style="position: absolute; left: 50%; transform: translateX(-50%);">
                <img src="/Luxury_Motors/assets/images/logo.png" alt="Luxury Motors Logo" style="height: 40px; mix-blend-mode: screen;">
            </a>

            <!-- Right Icons/Navigation -->
            <ul class="navbar-nav flex-row align-items-center ms-auto gap-4 d-none d-lg-flex" style="font-family: 'Inter', sans-serif;">
                <li class="nav-item">
                    <a class="nav-link text-white <?php echo $current_page == 'about.php' ? 'fw-bold' : ''; ?>" href="about.php" style="font-size: 14px; font-weight: 400; text-transform: none; letter-spacing: 0.5px; padding: 0.5rem 0;">
                        <i class="bi bi-info-circle me-1"></i> About
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white <?php echo $current_page == 'contact.php' ? 'fw-bold' : ''; ?>" href="contact.php" style="font-size: 14px; font-weight: 400; text-transform: none; letter-spacing: 0.5px; padding: 0.5rem 0;">
                        <i class="bi bi-envelope me-1"></i> Contact
                    </a>
                </li>
                
                <div class="vr bg-white opacity-25 mx-1" style="height: 20px; align-self: center;"></div>

                <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] == 'user'): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link text-white dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" style="font-size: 14px; font-weight: 400; text-transform: none; letter-spacing: 0.5px; padding: 0.5rem 0;">
                        <i class="bi bi-person-circle fs-5 me-2"></i> <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark shadow" style="background-color: #111; border: 1px solid #333; margin-top: 15px;">
                        <li><a class="dropdown-item py-2" href="profile.php"><i class="bi bi-person-badge me-2"></i>My Profile</a></li>
                        <li><a class="dropdown-item py-2" href="my-bookings.php"><i class="bi bi-calendar-check me-2"></i>My Bookings</a></li>
                        <li><hr class="dropdown-divider border-secondary"></li>
                        <li><a class="dropdown-item py-2 text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                    </ul>
                </li>
                <?php else: ?>
                <li class="nav-item">
                    <a class="nav-link text-white btn-login" href="login.php" style="font-size: 14px; font-weight: 400; text-transform: none; letter-spacing: 0.5px; padding: 0.5rem 0;">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white btn-register" href="register.php" style="font-size: 14px; font-weight: 400; text-transform: none; letter-spacing: 0.5px; padding: 0.5rem 0;">
                        <i class="bi bi-person-plus me-1"></i> Register
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
        
        <!-- Mobile Nav Collapse -->
        <div class="collapse d-lg-none bg-black position-absolute w-100" id="mobileNav" style="top: 100%; left: 0; z-index: 1020; border-top: 1px solid rgba(255,255,255,0.1);">
            <ul class="navbar-nav px-4 py-3" style="font-family: 'Inter', sans-serif;">
                <li class="nav-item"><a class="nav-link text-white py-2 <?php echo $current_page == 'index.php' ? 'fw-bold' : ''; ?>" href="index.php" style="text-transform: none;"><i class="bi bi-house-door me-2"></i> Home</a></li>
                <li class="nav-item"><a class="nav-link text-white py-2 <?php echo $current_page == 'showroom.php' ? 'fw-bold' : ''; ?>" href="showroom.php" style="text-transform: none;"><i class="bi bi-car-front me-2"></i> Showroom</a></li>
                <li class="nav-item"><a class="nav-link text-white py-2 <?php echo $current_page == 'shopping-tools.php' ? 'fw-bold' : ''; ?>" href="shopping-tools.php" style="text-transform: none;"><i class="bi bi-tools me-2"></i> Shopping Tools</a></li>
                <li class="nav-item"><a class="nav-link text-white py-2 <?php echo $current_page == 'about.php' ? 'fw-bold' : ''; ?>" href="about.php" style="text-transform: none;"><i class="bi bi-info-circle me-2"></i> About</a></li>
                <li class="nav-item"><a class="nav-link text-white py-2 <?php echo $current_page == 'contact.php' ? 'fw-bold' : ''; ?>" href="contact.php" style="text-transform: none;"><i class="bi bi-envelope me-2"></i> Contact</a></li>
                
                <hr class="border-secondary my-2">
                
                <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] == 'user'): ?>
                    <li class="nav-item"><a class="nav-link text-white py-2" href="profile.php" style="text-transform: none;"><i class="bi bi-person-badge me-2"></i> My Profile</a></li>
                    <li class="nav-item"><a class="nav-link text-white py-2" href="my-bookings.php" style="text-transform: none;"><i class="bi bi-calendar-check me-2"></i> My Bookings</a></li>
                    <li class="nav-item"><a class="nav-link text-danger py-2" href="logout.php" style="text-transform: none;"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link text-white py-2" href="login.php" style="text-transform: none;"><i class="bi bi-box-arrow-in-right me-2"></i> Login</a></li>
                    <li class="nav-item"><a class="nav-link text-white py-2" href="register.php" style="text-transform: none;"><i class="bi bi-person-plus me-2"></i> Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
    
    <!-- Add spacing for fixed navbar -->
    <div style="margin-top: 70px;"></div>
