<?php
require_once 'init.php';

$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['hapus'])) {
            $kategoriRepo->hapus($_POST['id']);
        } else {
            $kategoriRepo->simpan(new Kategori($_POST['nama'], $_POST['jenis']));
        }
        pindah('kategori.php');
    } catch (Exception $e) {
        $pesan = $e->getMessage();
    }
}

$judul = "Kategori";
include 'header.php';
?>
<form method="post" class="isian">
    <input name="nama" placeholder="Nama kategori" required>
    <select name="jenis">
        <option value="masuk">Pemasukan</option>
        <option value="keluar">Pengeluaran</option>
    </select>
    <button>+ Tambah</button>
</form>

<table>
    <tr><th>Nama</th><th>Jenis</th><th>Aksi</th></tr>
    <?php foreach ($kategoriRepo->semua() as $k): ?>
    <tr>
        <td><?= e($k->getNama()) ?></td>
        <td class="<?= $k->getJenis() ?>"><?= $k->getJenis() ?></td>
        <td><form method="post">
            <input type="hidden" name="id" value="<?= $k->getId() ?>">
            <button name="hapus">Hapus</button>
        </form></td>
    </tr>
    <?php endforeach; ?>
</table>
</main></body></html>
