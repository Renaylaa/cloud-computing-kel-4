CREATE DATABASE sweet_bakery;

USE sweet_bakery;

CREATE TABLE pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    produk TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);