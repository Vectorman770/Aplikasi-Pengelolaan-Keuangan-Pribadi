-- Jalankan SEKALI di phpMyAdmin (tab SQL) pada database dompetku yang sudah ada.
-- PERHATIAN: data tes lama (transaksi, akun, kategori) akan dihapus.
USE dompetku;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

DELETE FROM transaksi;
DELETE FROM akun;
DELETE FROM kategori;

ALTER TABLE akun
    ADD COLUMN user_id INT NOT NULL AFTER id,
    ADD FOREIGN KEY (user_id) REFERENCES users(id);

ALTER TABLE kategori
    ADD COLUMN user_id INT NOT NULL AFTER id,
    ADD FOREIGN KEY (user_id) REFERENCES users(id);
