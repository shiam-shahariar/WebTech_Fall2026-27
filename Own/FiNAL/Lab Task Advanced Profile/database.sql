-- Create the database and comprehensive_users table for Lab Task Advanced Profile.
-- Run in phpMyAdmin > SQL.
CREATE DATABASE IF NOT EXISTS lab_advanced_profile;
USE lab_advanced_profile;

CREATE TABLE IF NOT EXISTS comprehensive_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    gender VARCHAR(20) NOT NULL,
    department VARCHAR(80) NOT NULL,
    skills VARCHAR(255) NOT NULL,
    address TEXT NOT NULL,
    profile_picture VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
