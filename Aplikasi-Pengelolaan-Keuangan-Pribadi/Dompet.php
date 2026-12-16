<?php
require_once 'init.php';

$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['hapus'])) {
            $dompetRepo->hapus($_POST['id']);
        } else {
            $dompetRepo->simpan(new Dompet($_POST['nama'], (float)$_POST['saldo_awal']));
        }
        pindah('dompet.php');
    } catch (Exception $e) {
        $pesan = $e->getMessage();
    }
}

$judul = "Dompet";
include 'header.php';
?>
<form method="post" class="isian">
    <input name="nama" placeholder="Nama dompet" required>
    <input name="saldo_awal" type="number" min="0" value="0">
    <button>+ Tambah</button>
</form>

<table>
    <tr><th>Dompet</th><th>Saldo</th><th>Aksi</th></tr>
    <?php foreach ($dompetRepo->semua() as $d): ?>
    <tr>
        <td><?= e($d->info()) ?></td>
        <td><?= rupiah($keuangan->saldo($d)) ?></td>
        <td><form method="post">
            <input type="hidden" name="id" value="<?= $d->getId() ?>">
            <button name="hapus">Hapus</button>
        </form></td>
    </tr>
    <?php endforeach; ?>
</table>
</main></body></html>
