<?php
// Variabel yang diharapkan dari halaman: $judul, $aktif
$judul = $judul ?? 'DompetKu';
$aktif = $aktif ?? '';
$namaUser = $namaUser ?? null; // null di halaman login/register
$menu = [
    'dashboard' => ['index.php', 'Dashboard'],
    'tambah'    => ['transaksi_tambah.php', 'Tambah Transaksi'],
    'daftar'    => ['transaksi_list.php', 'Daftar Transaksi'],
    'kategori'  => ['kategori.php', 'Kategori'],
    'akun'      => ['akun.php', 'Akun'],
];
$pesan = ambilPesan();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul) ?> - DompetKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-success mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">💰 DompetKu</a>
        <?php if ($namaUser !== null): ?>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <?php foreach ($menu as $kunci => [$url, $label]): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $aktif === $kunci ? 'active fw-bold' : '' ?>" href="<?= $url ?>"><?= $label ?></a>
                    </li>
                <?php endforeach; ?>
                <li class="nav-item ms-lg-3 text-white-50 small">Halo, <?= e($namaUser) ?></li>
                <li class="nav-item ms-lg-2">
                    <a class="btn btn-sm btn-light" href="logout.php">Keluar</a>
                </li>
            </ul>
        </div>
        <?php endif; ?>
    </div>
</nav>
<div class="container pb-5">
<?php if ($pesan): ?>
    <div class="alert alert-<?= e($pesan['tipe']) ?> alert-dismissible fade show">
        <?= e($pesan['isi']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
