-- ============================================
-- INTERNSHIP APPLICATION SYSTEM - DATABASE
-- ============================================
-- This file contains the complete database schema
-- Run this SQL script in your MySQL database to create all required tables

-- Create database (optional - uncomment if needed)
-- CREATE DATABASE IF NOT EXISTS internship_db;
-- USE internship_db;

-- ============================================
-- TABLE: users
-- ============================================
-- Stores user account information for registration and login
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- TABLE: applications
-- ============================================
-- Stores internship applications submitted by users
CREATE TABLE IF NOT EXISTS applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    mobile VARCHAR(20) NOT NULL,
    role ENUM('PHP', 'Video Editor', 'Mobile App') NOT NULL,
    experience ENUM('Beginner', 'Intermediate', 'Advanced') NOT NULL,
    skills TEXT NOT NULL,
    portfolio_link VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- INDEXES (for better query performance)
-- ============================================
-- Index on email for faster login lookups
CREATE INDEX idx_email ON users(email);

-- Index on user_id for faster JOIN queries
CREATE INDEX idx_user_id ON applications(user_id);

-- Index on role and experience for faster filtering
CREATE INDEX idx_role ON applications(role);
CREATE INDEX idx_experience ON applications(experience);

-- ============================================
-- SAMPLE ADMIN USER (Optional)
-- ============================================
-- Password: admin123 (hashed using password_hash)
-- You can change this password after first login
-- INSERT INTO users (name, email, password) VALUES 
-- ('Admin User', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
