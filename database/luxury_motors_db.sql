-- Luxury Motors Portal Database
-- Create Database
CREATE DATABASE IF NOT EXISTS luxury_motors_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE luxury_motors_db;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    city VARCHAR(50) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Cars Table
CREATE TABLE IF NOT EXISTS cars (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    body_type VARCHAR(50) NOT NULL,
    fuel_type VARCHAR(50) NOT NULL,
    transmission VARCHAR(50) NOT NULL,
    seating_capacity INT NOT NULL,
    price_min DECIMAL(10,2) NOT NULL,
    price_max DECIMAL(10,2) NOT NULL,
    mileage VARCHAR(20) NOT NULL,
    image VARCHAR(255) NOT NULL,
    description TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Test Drive Bookings Table
CREATE TABLE IF NOT EXISTS test_drive_bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    car_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    city VARCHAR(50) NOT NULL,
    preferred_date DATE NOT NULL,
    preferred_time TIME NOT NULL,
    status ENUM('Pending', 'Confirmed', 'Completed', 'Cancelled') DEFAULT 'Pending',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (car_id) REFERENCES cars(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Contacts Table
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dealers Table
CREATE TABLE IF NOT EXISTS dealers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    city VARCHAR(50) NOT NULL,
    address TEXT NOT NULL,
    phone VARCHAR(20) NOT NULL,
    map_link TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert Default Admin User (password: admin123)
INSERT INTO users (name, email, phone, password, city, role, status) VALUES 
('Admin User', 'admin@luxurymotors.com', '9876543210', '$2y$10$3chhytQMdN0ODUxRy7Rr.u5piWGYSaY4g61NbVt0FBtCDWMy2VOCa', 'Mumbai', 'admin', 'active');

-- Insert Sample Cars
INSERT INTO cars (name, body_type, fuel_type, transmission, seating_capacity, price_min, price_max, mileage, image, description) VALUES
('Auralia', 'Hatchback', 'Petrol', 'Manual/Automatic', 5, 699000, 999000, '22.35 km/l', 'https://images.unsplash.com/photo-1583121274602-3e2820c69888?w=1200&h=800&fit=crop', 'The Luxury Motors Auralia is a premium hatchback that combines style, comfort, and efficiency. Perfect for city drives and long journeys.'),
('Nexus', 'SUV', 'Hybrid/Petrol', 'Manual/Automatic', 5, 1099000, 1999000, '27.97 km/l', 'https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?w=1200&h=800&fit=crop', 'Experience the power of hybrid technology with the Nexus. Exceptional fuel efficiency meets robust performance.'),
('Titan', 'SUV', 'Diesel', 'Automatic', 7, 3298000, 5099000, '10.0 km/l', 'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?w=1200&h=800&fit=crop', 'The legendary Luxury Motors Titan - a symbol of power, prestige, and unmatched capability. Dominate every terrain with confidence.'),
('Voyager', 'MUV', 'Diesel/Petrol', 'Manual/Automatic', 7, 1999000, 2699000, '15.6 km/l', 'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?w=1200&h=800&fit=crop', 'The versatile Luxury Motors Voyager offers premium comfort and reliability. Perfect for families and business travel.'),
('Horizon', 'MUV', 'Hybrid', 'Automatic', 7, 1999000, 3049000, '21.1 km/l', 'https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6?w=1200&h=800&fit=crop', 'The all-new Horizon brings hybrid technology to the MPV segment. Experience refined luxury and exceptional fuel economy.'),
('Elegance', 'Sedan', 'Hybrid', 'Automatic', 5, 4667000, 5149000, '23.24 km/l', 'https://images.unsplash.com/photo-1621007947382-bb3c3994e3fb?w=1200&h=800&fit=crop', 'The Luxury Motors Elegance represents the pinnacle of executive sedans. Sophistication meets sustainability.'),
('Maverick', 'Pickup Truck', 'Diesel', 'Manual/Automatic', 5, 3499000, 3799000, '12.0 km/l', 'https://images.unsplash.com/photo-1533630654885-4787463471a8?w=1200&h=800&fit=crop', 'Built to conquer the toughest challenges. The Luxury Motors Maverick is legendary for its durability and rugged performance.'),
('Prestige', 'Luxury MPV', 'Hybrid', 'Automatic', 7, 9200000, 9200000, '16.35 km/l', 'https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?w=1200&h=800&fit=crop', 'Ultimate luxury and comfort redefined. The Luxury Motors Prestige is the epitome of premium mobility with hybrid efficiency.');

-- Insert Sample Dealers
INSERT INTO dealers (name, city, address, phone, map_link) VALUES
('Luxury Motors Showroom Mumbai Central', 'Mumbai', 'Plot No. 123, Western Express Highway, Andheri East, Mumbai - 400069', '022-12345678', 'https://maps.google.com'),
('Luxury Motors Delhi South', 'New Delhi', 'A-45, Mathura Road, Mohan Cooperative, New Delhi - 110044', '011-23456789', 'https://maps.google.com'),
('Luxury Motors Bangalore Whitefield', 'Bangalore', 'ITPL Main Road, Whitefield, Bangalore - 560066', '080-34567890', 'https://maps.google.com'),
('Luxury Motors Hyderabad Banjara Hills', 'Hyderabad', 'Road No. 12, Banjara Hills, Hyderabad - 500034', '040-45678901', 'https://maps.google.com'),
('Luxury Motors Chennai OMR', 'Chennai', 'Old Mahabalipuram Road, Thoraipakkam, Chennai - 600097', '044-56789012', 'https://maps.google.com'),
('Luxury Motors Pune Kothrud', 'Pune', 'Mumbai-Bangalore Highway, Kothrud, Pune - 411038', '020-67890123', 'https://maps.google.com');
