-- Database: dtr_db
CREATE DATABASE IF NOT EXISTS dtr_db;
USE dtr_db;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    user_type ENUM('faculty', 'admin') NOT NULL DEFAULT 'faculty',
    profile_picture VARCHAR(255) DEFAULT 'default.png',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE
);

-- Insert sample admin user
INSERT INTO users (username, email, password, first_name, last_name, user_type, profile_picture) 
VALUES ('admin', 'admin@dtr.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System', 'Administrator', 'admin', 'default.png');

-- Insert sample faculty user
INSERT INTO users (username, email, password, first_name, last_name, user_type, profile_picture) 
VALUES ('faculty', 'faculty@dtr.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'John', 'Doe', 'faculty', 'default.png');