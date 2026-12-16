<?php
// File pembuka: dipanggil di setiap halaman
error_reporting(E_ALL);
ini_set('display_errors', 1);          // tampilkan error agar tidak layar putih kosong

if (PHP_VERSION_ID < 80000) {
    die("Aplikasi ini butuh PHP 8.0 atau lebih baru. Versi Anda: " . PHP_VERSION);
}

session_start();

// Koneksi database (XAMPP: user root, password kosong)
try {
    $db = new PDO("mysql:host=localhost;dbname=dompetku;charset=utf8mb4", "root", "", [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die("Koneksi database gagal. Pastikan MySQL menyala dan database.sql sudah diimport.<br>Detail: " . e($e->getMessage()));
}

// ===== LP2: FUNGSI =====
function rupiah($angka) { return "Rp " . number_format($angka, 0, ',', '.'); }
function e($teks)       { return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8'); }
function pindah($url)   { header("Location: $url"); exit; }

// ===== LP2: memakai kelas dari file lain =====
require_once 'model.php';
require_once 'layanan.php';

// ===== Merakit objek (Dependency Injection) =====
$dompetRepo    = new DompetRepository($db);
$kategoriRepo  = new KategoriRepository($db);
$transaksiRepo = new TransaksiRepository($db, $dompetRepo, $kategoriRepo);
$keuangan      = new KeuanganService($dompetRepo, $transaksiRepo);
$auth          = new AuthService(new UserRepository($db));

// Halaman selain login wajib login dulu
if (!$auth->sudahLogin() && basename($_SERVER['PHP_SELF']) !== 'login.php') {
    pindah('login.php');
}