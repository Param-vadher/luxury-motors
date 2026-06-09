<?php
// Check if db.php is already included
if (!isset($conn)) {
    require_once __DIR__ . '/../../includes/db.php';
}

// Check if admin is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Get current page for active menu highlighting
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Admin Panel - Luxury Motors</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="/Luxury_Motors/assets/images/favicon.png">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="../assets/css/style.css" rel="stylesheet">
    
    <style>
        body {
            background-color: var(--light-grey);
            font-family: 'Inter', sans-serif;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Playfair Display', serif;
        }
        
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 250px;
            background: var(--pure-black);
            padding-top: 20px;
            z-index: 1000;
            overflow-y: auto;
            border-right: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar .brand {
            padding: 1rem 1.5rem;
            color: var(--pure-white);
            font-size: 1.3rem;
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 3px;
            text-decoration: none;
            display: block;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar .nav-link {
            color: rgba(255,255,255,0.7);
            padding: 1rem 1.5rem;
            transition: all var(--animation-speed, 0.4s) var(--transition-curve, ease);
            border-left: 3px solid transparent;
            font-size: 0.85rem;
            letter-spacing: 2px;
            text-transform: uppercase;
        }
        
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(0, 91, 187, 0.1);
            color: var(--pure-white);
            border-left-color: var(--bugatti-blue);
        }
        
        .sidebar .nav-link i {
            width: 25px;
            margin-right: 10px;
            color: var(--bugatti-blue);
        }
        
        .main-content {
            margin-left: 250px;
            padding: 20px;
            min-height: 100vh;
        }
        
        .top-navbar {
            background: var(--pure-white);
            padding: 1rem 2rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            border-radius: 0;
            margin-bottom: 20px;
        }
        
        .stat-card {
            background: var(--pure-white);
            border-radius: 0;
            padding: 1.5rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            transition: all var(--animation-speed, 0.4s) var(--transition-curve, ease);
            border-bottom: 3px solid transparent;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.12);
            border-bottom-color: var(--bugatti-blue);
        }
        
        .stat-card .icon {
            width: 60px;
            height: 60px;
            border-radius: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--pure-white);
            background: var(--pure-black);
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 0;
                overflow: hidden;
            }
            
            .sidebar.show {
                width: 250px;
            }
            
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <a href="index.php" class="brand d-flex align-items-center">
            <img src="../assets/images/logo.png" alt="Logo" style="height: 25px; margin-right: 10px; mix-blend-mode: screen;">
            <span class="text-luxury-gold">Luxury Motors</span> Admin
        </a>
        <nav class="nav flex-column mt-3">
            <a href="index.php" class="nav-link <?php echo $current_page == 'index.php' ? 'active' : ''; ?>">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="cars.php" class="nav-link <?php echo $current_page == 'cars.php' ? 'active' : ''; ?>">
                <i class="bi bi-car-front-fill"></i> Manage Cars
            </a>
            <a href="bookings.php" class="nav-link <?php echo $current_page == 'bookings.php' ? 'active' : ''; ?>">
                <i class="bi bi-calendar-check"></i> Manage Bookings
            </a>
            <a href="users.php" class="nav-link <?php echo $current_page == 'users.php' ? 'active' : ''; ?>">
                <i class="bi bi-people-fill"></i> Manage Users
            </a>
            <a href="contacts.php" class="nav-link <?php echo $current_page == 'contacts.php' ? 'active' : ''; ?>">
                <i class="bi bi-envelope-fill"></i> Contact Messages
            </a>
            <hr class="border-secondary">
            <a href="../index.php" class="nav-link" target="_blank">
                <i class="bi bi-box-arrow-up-right"></i> View Website
            </a>
            <a href="logout.php" class="nav-link text-luxury-gold">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </nav>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <button class="btn btn-link d-md-none" onclick="toggleSidebar()">
                        <i class="bi bi-list fs-3"></i>
                    </button>
                    <h4 class="mb-0 d-inline"><?php echo isset($page_title) ? $page_title : 'Dashboard'; ?></h4>
                </div>
                <div>
                    <span class="me-3">Welcome, <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong></span>
                    <a href="logout.php" class="btn btn-danger btn-sm">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </div>
            </div>
        </div>
        
        <script>
            function toggleSidebar() {
                document.getElementById('sidebar').classList.toggle('show');
            }
        </script>
