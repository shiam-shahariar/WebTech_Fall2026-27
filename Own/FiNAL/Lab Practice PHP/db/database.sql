-- Create the database and users table for Lab Practice PHP.
-- Run in phpMyAdmin > SQL.
CREATE DATABASE IF NOT EXISTS lab_practice_php;
USE lab_practice_php;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    address TEXT NOT NULL,
    nid_path VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
