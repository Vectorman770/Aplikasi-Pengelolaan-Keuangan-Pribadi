-- Untuk impor manual lewat phpMyAdmin (opsional: setup.php melakukannya otomatis)
CREATE DATABASE IF NOT EXISTS dompetku;
USE dompetku;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS akun (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    nama VARCHAR(50) NOT NULL,
    saldo DECIMAL(15,2) NOT NULL DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE IF NOT EXISTS kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    nama VARCHAR(50) NOT NULL,
    jenis ENUM('pemasukan','pengeluaran') NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE IF NOT EXISTS transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    akun_id INT NOT NULL,
    kategori_id INT NOT NULL,
    jenis ENUM('pemasukan','pengeluaran') NOT NULL,
    nominal DECIMAL(15,2) NOT NULL,
    catatan VARCHAR(255),
    tanggal DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (akun_id) REFERENCES akun(id),
    FOREIGN KEY (kategori_id) REFERENCES kategori(id)
);
