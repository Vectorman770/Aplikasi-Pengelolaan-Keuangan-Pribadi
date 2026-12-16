<?php
$halamanPublik = true;
require_once __DIR__ . '/../src/bootstrap.php';

if (Auth::sudahLogin()) {
    header('Location: index.php');
    exit;
}

$emailLama = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emailLama = $_POST['email'] ?? '';
    try {
        $user = (new User($db))->login($emailLama, $_POST['password'] ?? '');
        Auth::masuk($user);
        header('Location: index.php');
        exit;
    } catch (AutentikasiGagalException $e) {
        setPesan('danger', $e->getMessage());
    } catch (Exception $e) {
        setPesan('danger', 'Terjadi kesalahan: ' . $e->getMessage());
    }
}

$judul = 'Masuk';
require __DIR__ . '/../views/header.php';
?>
<div class="row justify-content-center"><div class="col-md-5 col-lg-4">
<div class="card"><div class="card-header fw-bold">Masuk ke DompetKu</div>
<div class="card-body">
    <form method="post">
        <div class="mb-3"><label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= e($emailLama) ?>" required autofocus></div>
        <div class="mb-3"><label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required></div>
        <button class="btn btn-success w-100">Masuk</button>
    </form>
    <p class="text-center mt-3 mb-0 small">Belum punya akun? <a href="register.php">Daftar</a></p>
</div></div>
</div></div>
<?php require __DIR__ . '/../views/footer.php'; ?>
