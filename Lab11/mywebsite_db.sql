-- =============================================
-- MyWebsite Database Setup
-- Lab 11 — Full-Stack PHP with Bootstrap
-- =============================================

CREATE DATABASE IF NOT EXISTS mywebsite_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE mywebsite_db;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id       INT          AUTO_INCREMENT PRIMARY KEY,
    name     VARCHAR(100) NOT NULL,
    email    VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP  DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample data (password is "Password1!" hashed with BCrypt)
INSERT INTO users (name, email, password) VALUES
('Saeed Akbar',  'saeed@gmail.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Demo User',    'demo@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
-- Note: sample password for both is "password"

-- To create a real user, use register.php (passwords are BCrypt hashed automatically)
