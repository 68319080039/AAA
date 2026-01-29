CREATE DATABASE IF NOT EXISTS aaa_db;
USE aaa_db;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login DATETIME
);

-- Logs Table for Accounting
CREATE TABLE IF NOT EXISTS logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(100) NOT NULL,
    details TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Default Admin (Password: 1234)
-- Using the generated hash from setup
INSERT INTO users (username, password, role) 
VALUES ('admin', '$2y$10$gZtuV2XqrrlZNBWQCa4COuwYOINX9xeppOMauu1e4yp9BPL3v3aTq', 'admin')
ON DUPLICATE KEY UPDATE password = VALUES(password);