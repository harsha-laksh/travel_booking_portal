-- SQL script to create users table for Travel Booking Portal
CREATE DATABASE IF NOT EXISTS travel_booking;
USE travel_booking;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(15) NOT NULL,
    passport_number VARCHAR(20) NOT NULL,
    dob DATE NOT NULL,
    address VARCHAR(255) NOT NULL,
    wallet_balance DECIMAL(10,2) DEFAULT 0,
    travel_preference VARCHAR(50) NOT NULL,
    travel_type VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
