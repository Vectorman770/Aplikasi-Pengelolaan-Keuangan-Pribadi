<?php
// Dipanggil di awal setiap halaman.
// Halaman yang boleh dibuka tanpa login (login, register, logout)
// menulis $halamanPublik = true; SEBELUM memanggil file ini.
session_start();
require_once __DIR__ . '/autoload.php';
require_once __DIR__ . '/helpers.php';

$config = require __DIR__ . '/../config/config.php';

try {
    $db = new Database($config);
} catch (Exception $e) {
    die('<h3>Aplikasi tidak dapat dibuka</h3><p>' . e($e->getMessage()) . '</p>');
}

if (empty($halamanPublik)) {
    if (!Auth::sudahLogin()) {
        setPesan('warning', 'Silakan login terlebih dahulu');
        header('Location: login.php');
        exit;
    }
    $userId = Auth::idUser();
    $namaUser = Auth::namaUser();
}
