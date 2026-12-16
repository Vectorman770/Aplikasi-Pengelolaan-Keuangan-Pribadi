<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judul) ?> - Dompetku</title>
<style>
body{font-family:Arial,sans-serif;background:#f3f5f9;margin:0}
nav{background:#1e6fd9;padding:12px;display:flex;gap:14px;flex-wrap:wrap}
nav a,nav b{color:#fff;text-decoration:none}
main{max-width:850px;margin:20px auto;padding:0 12px}
table{width:100%;border-collapse:collapse;background:#fff;margin:10px 0}
td,th{padding:8px;border-bottom:1px solid #ddd;text-align:left}
form.isian{background:#fff;padding:12px;display:flex;gap:6px;flex-wrap:wrap}
input,select,button{padding:7px}
.masuk{color:green} .keluar{color:red}
.pesan{background:#fdd;color:#a00;padding:8px;margin:8px 0}
.kotak{display:inline-block;background:#fff;padding:12px 18px;margin:4px 4px 4px 0;border-radius:6px}
</style>
</head>
<body>
<?php if ($auth->sudahLogin()): ?>
<nav>
    <b>💰 Dompetku</b>
    <a href="dashboard.php">Dashboard</a>
    <a href="dompet.php">Dompet</a>
    <a href="kategori.php">Kategori</a>
    <a href="transaksi.php">Transaksi</a>
    <a href="login.php?keluar=1">Logout</a>
</nav>
<?php endif; ?>
<main>
<h2><?= e($judul) ?></h2>
<?php if (!empty($pesan)): ?><div class="pesan"><?= e($pesan) ?></div><?php endif; ?>
