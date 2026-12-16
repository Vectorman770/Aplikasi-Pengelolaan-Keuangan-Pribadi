<?php
require_once 'init.php';

if (isset($_GET['keluar'])) {          // logout
    $auth->logout();
    pindah('login.php');
}

$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($auth->login($_POST['username'], $_POST['password'])) {
        pindah('dashboard.php');
    }
    $pesan = "Username atau password salah";
}

$judul = "Login";
include 'header.php';
?>
<form method="post" class="isian">
    <input name="username" placeholder="Username" required>
    <input name="password" type="password" placeholder="Password" required>
    <button>Masuk</button>
</form>
<small>Contoh: admin / admin123</small>
</main></body></html>
