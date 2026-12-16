<?php
require_once 'init.php';
$judul = "Dashboard";
include 'header.php';
?>
<div class="kotak">Total Saldo<br><b><?= rupiah($keuangan->totalSaldo()) ?></b></div>
<div class="kotak">Pemasukan<br><b class="masuk"><?= rupiah($keuangan->total('masuk')) ?></b></div>
<div class="kotak">Pengeluaran<br><b class="keluar"><?= rupiah($keuangan->total('keluar')) ?></b></div>

<h3>Saldo per Dompet</h3>
<table>
    <?php foreach ($dompetRepo->semua() as $d): ?>
    <tr><td><?= e($d->getNama()) ?></td><td><?= rupiah($keuangan->saldo($d)) ?></td></tr>
    <?php endforeach; ?>
</table>

<h3>5 Transaksi Terakhir</h3>
<table>
    <?php foreach (array_slice($transaksiRepo->semua(), 0, 5) as $t): ?>
    <tr><td class="<?= $t->getJenis() ?>"><?= e($t->cetak()) ?></td></tr>
    <?php endforeach; ?>
</table>
</main></body></html>
