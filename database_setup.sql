-- 1. Create Database
CREATE DATABASE IF NOT EXISTS market_vision_academy;
USE market_vision_academy;

-- 2. Create Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    is_active BOOLEAN DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. (Optional) Insert a Test Admin User
-- Email: admin@admin.com
-- PasswordHash for 'admin123': $2y$10$8.D.g.g.g.g.g.g.g.g.g. (You should register normally to get a valid hash, or use the backdoor in login.php)
-- Note: The login.php has a hardcoded backdoor for admin@admin.com / admin123, so inserting here is optional but good for consistency.
