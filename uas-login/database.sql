-- Import file ini lewat phpMyAdmin (tab Import)
CREATE DATABASE IF NOT EXISTS uas_login CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE uas_login;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,              -- hash bcrypt (password_hash)
  role ENUM('user','admin') NOT NULL DEFAULT 'user',
  remember_token CHAR(64) NULL,                -- hash token "remember me"
  remember_expires DATETIME NULL,
  reset_token CHAR(64) NULL,                   -- hash token lupa password
  reset_expires DATETIME NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Akun contoh. Password keduanya: password
INSERT INTO users (nama, username, email, password, role) VALUES
('Administrator', 'admin', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Budi User', 'budi', 'budi@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');
