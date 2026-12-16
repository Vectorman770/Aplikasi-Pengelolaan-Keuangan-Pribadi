<?php
$halamanPublik = true;
require_once __DIR__ . '/../src/bootstrap.php';

if (Auth::sudahLogin()) {
    header('Location: index.php');
    exit;
}

$namaLama = $emailLama = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaLama = $_POST['nama'] ?? '';
    $emailLama = $_POST['email'] ?? '';
    try {
        if (($_POST['password'] ?? '') !== ($_POST['konfirmasi'] ?? '')) {
            throw new Exception('Konfirmasi password tidak cocok');
        }

        $user = new User($db);
        $userId = $user->daftar($namaLama, $emailLama, $_POST['password'] ?? '');

        // Data awal untuk pengguna baru
        $akun = new Akun($db, $userId);
        foreach (['Tunai', 'Bank', 'E-Wallet'] as $nama) {
            $akun->tambah($nama, 0);
        }
        $kategori = new Kategori($db, $userId);
        foreach (['Gaji', 'Bonus'] as $nama) {
            $kategori->tambah($nama, 'pemasukan');
        }
        foreach (['Makan', 'Transport', 'Belanja'] as $nama) {
            $kategori->tambah($nama, 'pengeluaran');
        }

        Auth::masuk($user);
        setPesan('success', 'Selamat datang di DompetKu, ' . $user->getNama() . '!');
        header('Location: index.php');
        exit;
    } catch (Exception $e) {
        setPesan('danger', $e->getMessage());
    }
}

$judul = 'Daftar';
require __DIR__ . '/../views/header.php';
?>
<div class="row justify-content-center"><div class="col-md-6 col-lg-4">
<div class="card"><div class="card-header fw-bold">Buat Akun Baru</div>
<div class="card-body">
    <form method="post">
        <div class="mb-3"><label class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" value="<?= e($namaLama) ?>" maxlength="100" required autofocus></div>
        <div class="mb-3"><label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= e($emailLama) ?>" required></div>
        <div class="mb-3"><label class="form-label">Password (min. 6 karakter)</label>
            <input type="password" name="password" class="form-control" minlength="6" required></div>
        <div class="mb-3"><label class="form-label">Konfirmasi password</label>
            <input type="password" name="konfirmasi" class="form-control" required></div>
        <button class="btn btn-success w-100">Daftar</button>
    </form>
    <p class="text-center mt-3 mb-0 small">Sudah punya akun? <a href="login.php">Masuk</a></p>
</div></div>
</div></div>
<?php require __DIR__ . '/../views/footer.php'; ?>
