-- Create database
CREATE DATABASE IF NOT EXISTS ke_autohire;
USE ke_autohire;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    user_type ENUM('admin', 'driver') DEFAULT 'driver',
    approved BOOLEAN DEFAULT FALSE,
    is_super_admin BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    status ENUM('active', 'inactive', 'pending') DEFAULT 'pending'
);

-- Vehicles table
CREATE TABLE IF NOT EXISTS vehicles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    make VARCHAR(100) NOT NULL,
    model VARCHAR(100) NOT NULL,
    year YEAR NOT NULL,
    license_plate VARCHAR(20) UNIQUE NOT NULL,
    vehicle_type ENUM('sedan', 'suv', 'minivan', 'truck', 'bus') NOT NULL,
    transmission ENUM('manual', 'automatic') NOT NULL,
    fuel_type ENUM('petrol', 'diesel', 'electric', 'hybrid') NOT NULL,
    seats INT NOT NULL,
    daily_rate DECIMAL(10,2) NOT NULL,
    status ENUM('available', 'rented', 'maintenance') DEFAULT 'available',
    image_url VARCHAR(255),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bookings table
CREATE TABLE IF NOT EXISTS bookings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    vehicle_id INT,
    pickup_date DATE NOT NULL,
    return_date DATE NOT NULL,
    pickup_location VARCHAR(255) NOT NULL,
    return_location VARCHAR(255) NOT NULL,
    total_days INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    booking_status ENUM('pending', 'confirmed', 'active', 'completed', 'cancelled') DEFAULT 'pending',
    payment_status ENUM('pending', 'paid', 'refunded') DEFAULT 'pending',
    special_requests TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (vehicle_id) REFERENCES vehicles(id)
);

-- Payments table
CREATE TABLE IF NOT EXISTS payments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    booking_id INT,
    amount DECIMAL(10,2) NOT NULL,
    payment_method ENUM('credit_card', 'mobile_money', 'bank_transfer', 'cash') NOT NULL,
    transaction_id VARCHAR(100),
    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'completed', 'failed') DEFAULT 'pending',
    FOREIGN KEY (booking_id) REFERENCES bookings(id)
);

-- Driver applications table
CREATE TABLE IF NOT EXISTS driver_applications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    nrc_number VARCHAR(50) NOT NULL,
    date_of_birth DATE NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    license_number VARCHAR(100) NOT NULL,
    license_class VARCHAR(10) NOT NULL,
    license_expiry DATE NOT NULL,
    experience VARCHAR(20) NOT NULL,
    vehicle_types VARCHAR(255),
    availability VARCHAR(50),
    additional_info TEXT,
    application_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    admin_notes TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Rental history table
CREATE TABLE IF NOT EXISTS rental_history (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    vehicle_id INT,
    booking_id INT,
    rental_date DATE NOT NULL,
    return_date DATE NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('active', 'completed', 'cancelled', 'pending') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (vehicle_id) REFERENCES vehicles(id),
    FOREIGN KEY (booking_id) REFERENCES bookings(id)
);

-- Insert sample data
INSERT IGNORE INTO users (email, password, first_name, last_name, phone, user_type, approved, is_super_admin, status) VALUES 
('elijahmwange55@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Super', 'Admin', '260000000001', 'admin', TRUE, TRUE, 'active'),
('kalengamuma316@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System', 'Admin', '260000000002', 'admin', TRUE, FALSE, 'active'),
('driver@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Kalenga', 'Muma', '260123456789', 'driver', TRUE, FALSE, 'active'),
('elijah@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Elijah', 'Mwange', '260987654321', 'driver', TRUE, FALSE, 'active');

INSERT IGNORE INTO vehicles (make, model, year, license_plate, vehicle_type, transmission, fuel_type, seats, daily_rate, status, description) VALUES
('Toyota', 'Corolla', 2022, 'ABC1234', 'sedan', 'automatic', 'petrol', 5, 350.00, 'available', 'Reliable and fuel-efficient sedan with modern features'),
('Honda', 'CR-V', 2023, 'DEF5678', 'suv', 'automatic', 'petrol', 5, 500.00, 'available', 'Spacious SUV with excellent safety features'),
('Toyota', 'Hiace', 2022, 'GHI9012', 'minivan', 'manual', 'diesel', 15, 800.00, 'rented', 'Perfect for group travel with ample space'),
('Ford', 'Ranger', 2023, 'JKL3456', 'truck', 'manual', 'diesel', 5, 600.00, 'available', 'Robust pickup truck for heavy duty work'),
('Mercedes', 'Sprinter', 2022, 'MNO7890', 'bus', 'manual', 'diesel', 20, 1200.00, 'maintenance', 'Comfortable passenger bus for large groups');

INSERT IGNORE INTO bookings (user_id, vehicle_id, pickup_date, return_date, pickup_location, return_location, total_days, total_amount, booking_status, payment_status) VALUES
(3, 1, '2024-01-15', '2024-01-20', 'Lusaka City Center', 'Lusaka City Center', 5, 1750.00, 'completed', 'paid'),
(3, 3, '2024-02-10', '2024-02-15', 'Lusaka Airport', 'Lusaka City Center', 5, 4000.00, 'active', 'paid'),
(4, 2, '2024-03-01', '2024-03-05', 'Ndola Office', 'Ndola Office', 4, 2000.00, 'confirmed', 'paid');

INSERT IGNORE INTO driver_applications (user_id, nrc_number, date_of_birth, address, city, license_number, license_class, license_expiry, experience, vehicle_types, availability, status) VALUES
(3, '123456/78/1', '1990-05-15', '123 Main Street', 'Lusaka', 'DL123456', 'B', '2025-12-31', '5+', 'Sedan,SUV', 'immediately', 'approved'),
(4, '987654/32/1', '1985-08-22', '456 Oak Avenue', 'Ndola', 'DL654321', 'C', '2026-06-30', '3-5', 'Truck,Bus', '2weeks', 'pending');