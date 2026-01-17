-- DATABASE UNTUK VERSI RENTAN
CREATE DATABASE IF NOT EXISTS vulnerable_db;
USE vulnerable_db;

-- Tabel users dengan password plaintext (SANGAT BERBAHAYA)
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL, -- Password disimpan plaintext!
    email VARCHAR(100)
);

-- Data contoh dengan password lemah
INSERT INTO users (username, password, email) VALUES
('admin', 'admin123', 'admin@example.com'),
('user1', 'password123', 'user1@example.com'),
('user2', '123456', 'user2@example.com');

-- Tabel comments tanpa sanitasi (rentan XSS)
CREATE TABLE comments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    comment TEXT NOT NULL, -- Input langsung disimpan tanpa filter
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Contoh komentar dengan XSS
INSERT INTO comments (user_id, comment) VALUES
(1, 'Selamat datang di situs rentan!'),
(1, 'Test komentar <script>alert("XSS Vulnerable!")</script>');

-- Tabel log
CREATE TABLE logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    action VARCHAR(255),
    ip_address VARCHAR(45),
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);