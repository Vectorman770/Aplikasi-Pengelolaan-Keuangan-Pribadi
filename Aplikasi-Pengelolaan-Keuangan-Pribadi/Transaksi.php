<?php
require_once 'init.php';

$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['hapus'])) {
            $transaksiRepo->hapus($_POST['id']);
        } else {
            $dompet   = $dompetRepo->cari($_POST['dompet_id'] ?? 0);
            $kategori = $kategoriRepo->cari($_POST['kategori_id'] ?? 0);
            if (!$dompet || !$kategori) throw new Exception("Pilih dompet dan kategori dulu");

            $data = [$dompet, $kategori, (float)$_POST['jumlah'], $_POST['keterangan'], $_POST['tanggal']];
            $transaksi = $_POST['jenis'] === 'masuk' ? new Pemasukan(...$data) : new Pengeluaran(...$data);
            $transaksiRepo->simpan($transaksi);
        }
        pindah('transaksi.php');
    } catch (Exception $e) {
        $pesan = $e->getMessage();
    }
}

$judul = "Transaksi";
include 'header.php';
?>
<form method="post" class="isian">
    <select name="jenis">
        <option value="masuk">Pemasukan</option>
        <option value="keluar">Pengeluaran</option>
    </select>
    <select name="dompet_id">
        <?php foreach ($dompetRepo->semua() as $d): ?>
        <option value="<?= $d->getId() ?>"><?= e($d->getNama()) ?></option>
        <?php endforeach; ?>
    </select>
    <select name="kategori_id">
        <?php foreach ($kategoriRepo->semua() as $k): ?>
        <option value="<?= $k->getId() ?>"><?= e($k->getNama()) ?> (<?= $k->getJenis() ?>)</option>
        <?php endforeach; ?>
    </select>
    <input name="jumlah" type="number" min="1" placeholder="Jumlah" required>
    <input name="keterangan" placeholder="Keterangan">
    <input name="tanggal" type="date" value="<?= date('Y-m-d') ?>" required>
    <button>+ Simpan</button>
</form>

<table>
    <tr><th>Transaksi</th><th>Dompet</th><th>Keterangan</th><th>Aksi</th></tr>
    <?php foreach ($transaksiRepo->semua() as $t): ?>
    <tr>
        <td class="<?= $t->getJenis() ?>"><?= e($t->cetak()) ?></td>
        <td><?= e($t->getDompet()->getNama()) ?></td>
        <td><?= e($t->getKeterangan()) ?></td>
        <td><form method="post">
            <input type="hidden" name="id" value="<?= $t->getId() ?>">
            <button name="hapus">Hapus</button>
        </form></td>
    </tr>
    <?php endforeach; ?>
</table>
</main></body></html>
