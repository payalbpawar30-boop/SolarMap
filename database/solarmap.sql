CREATE DATABASE IF NOT EXISTS solarmap CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE solarmap;

CREATE TABLE IF NOT EXISTS users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    is_admin TINYINT(1) NOT NULL DEFAULT 0,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
) ENGINE=InnoDB;


CREATE TABLE IF NOT EXISTS cities (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    city_name VARCHAR(255) NOT NULL UNIQUE,
    average_sunlight DECIMAL(5,2) NOT NULL DEFAULT 5.00 COMMENT 'Average sun hours per day',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS installers (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    company_name VARCHAR(255) NOT NULL,
    city_id BIGINT UNSIGNED NOT NULL,
    phone VARCHAR(30) NOT NULL,
    address VARCHAR(255) NOT NULL,
    rating DECIMAL(2,1) NOT NULL DEFAULT 0.0,
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    description TEXT NULL,
    logo VARCHAR(255) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    CONSTRAINT fk_installers_city FOREIGN KEY (city_id) REFERENCES cities(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS calculations (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NULL,
    city_id BIGINT UNSIGNED NOT NULL,
    monthly_bill DECIMAL(10,2) NOT NULL,
    roof_area DECIMAL(10,2) NOT NULL,
    electricity_rate DECIMAL(8,2) NOT NULL DEFAULT 0.00,
    panel_efficiency DECIMAL(5,2) NOT NULL DEFAULT 20.00,
    system_size DECIMAL(8,2) NOT NULL COMMENT 'kW',
    installation_cost DECIMAL(12,2) NOT NULL,
    annual_savings DECIMAL(12,2) NOT NULL,
    monthly_savings DECIMAL(10,2) NOT NULL,
    co2_reduction DECIMAL(10,2) NOT NULL COMMENT 'kg per year',
    roi DECIMAL(6,2) NOT NULL COMMENT 'percentage',
    payback_period DECIMAL(6,2) NOT NULL COMMENT 'years',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    CONSTRAINT fk_calculations_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    CONSTRAINT fk_calculations_city FOREIGN KEY (city_id) REFERENCES cities(id) ON DELETE CASCADE
) ENGINE=InnoDB;


INSERT INTO users (name, email, password, is_admin, email_verified_at, created_at, updated_at) VALUES
('SolarMap Admin', 'admin@solarmap.test', '$2y$12$8Kz1cQhq2Zt9mYFq1w2pTuJx0G5s6r7v8YQb1zZLh0aQe1kq0Ff9a', 1, NOW(), NOW(), NOW()),
('Demo User', 'demo@solarmap.test', '$2y$12$8Kz1cQhq2Zt9mYFq1w2pTuJx0G5s6r7v8YQb1zZLh0aQe1kq0Ff9a', 0, NOW(), NOW(), NOW());


INSERT INTO cities (city_name, average_sunlight, created_at, updated_at) VALUES
('Mumbai', 5.20, NOW(), NOW()),
('Delhi', 5.60, NOW(), NOW()),
('Bengaluru', 5.40, NOW(), NOW()),
('Pune', 5.50, NOW(), NOW()),
('Nashik', 5.70, NOW(), NOW()),
('Ahmedabad', 5.90, NOW(), NOW()),
('Jaipur', 6.00, NOW(), NOW()),
('Chennai', 5.30, NOW(), NOW()),
('Hyderabad', 5.45, NOW(), NOW()),
('Nagpur', 5.80, NOW(), NOW());


INSERT INTO installers (company_name, city_id, phone, address, rating, price, description, created_at, updated_at) VALUES
('Sunrise Solar Solutions', 1, '+91-9820011223', 'Andheri East, Mumbai', 4.7, 65000, 'Certified rooftop solar installer serving Mumbai with quality panels and after-sales support.', NOW(), NOW()),
('GreenVolt Energy', 1, '+91-9820033445', 'Powai, Mumbai', 4.3, 58000, 'Certified rooftop solar installer serving Mumbai with quality panels and after-sales support.', NOW(), NOW()),
('SolarTech Delhi', 2, '+91-9871122334', 'Connaught Place, Delhi', 4.6, 62000, 'Certified rooftop solar installer serving Delhi with quality panels and after-sales support.', NOW(), NOW()),
('Bright Future Solar', 2, '+91-9871155667', 'Dwarka, Delhi', 4.1, 55000, 'Certified rooftop solar installer serving Delhi with quality panels and after-sales support.', NOW(), NOW()),
('EcoRay Installers', 3, '+91-9900112233', 'Whitefield, Bengaluru', 4.8, 70000, 'Certified rooftop solar installer serving Bengaluru with quality panels and after-sales support.', NOW(), NOW()),
('SunPower Bengaluru', 3, '+91-9900445566', 'Koramangala, Bengaluru', 4.4, 60000, 'Certified rooftop solar installer serving Bengaluru with quality panels and after-sales support.', NOW(), NOW()),
('Solaris Pune', 4, '+91-9765112233', 'Hinjewadi, Pune', 4.5, 59000, 'Certified rooftop solar installer serving Pune with quality panels and after-sales support.', NOW(), NOW()),
('NextGen Solar Pune', 4, '+91-9765445566', 'Kothrud, Pune', 4.2, 54000, 'Certified rooftop solar installer serving Pune with quality panels and after-sales support.', NOW(), NOW()),
('Nashik Solar Hub', 5, '+91-9822112233', 'College Road, Nashik', 4.6, 57000, 'Certified rooftop solar installer serving Nashik with quality panels and after-sales support.', NOW(), NOW()),
('Godavari Green Energy', 5, '+91-9822445566', 'Gangapur Road, Nashik', 4.3, 52000, 'Certified rooftop solar installer serving Nashik with quality panels and after-sales support.', NOW(), NOW()),
('Ahmedabad SunTech', 6, '+91-9723112233', 'Satellite, Ahmedabad', 4.7, 61000, 'Certified rooftop solar installer serving Ahmedabad with quality panels and after-sales support.', NOW(), NOW()),
('Jaipur Ray Power', 7, '+91-9782112233', 'Malviya Nagar, Jaipur', 4.4, 56000, 'Certified rooftop solar installer serving Jaipur with quality panels and after-sales support.', NOW(), NOW()),
('Chennai Solar Grid', 8, '+91-9840112233', 'Adyar, Chennai', 4.5, 63000, 'Certified rooftop solar installer serving Chennai with quality panels and after-sales support.', NOW(), NOW()),
('Hyderabad Solar Works', 9, '+91-9848112233', 'Gachibowli, Hyderabad', 4.6, 60500, 'Certified rooftop solar installer serving Hyderabad with quality panels and after-sales support.', NOW(), NOW()),
('Nagpur Clean Energy', 10, '+91-9860112233', 'Dharampeth, Nagpur', 4.2, 53000, 'Certified rooftop solar installer serving Nagpur with quality panels and after-sales support.', NOW(), NOW());

