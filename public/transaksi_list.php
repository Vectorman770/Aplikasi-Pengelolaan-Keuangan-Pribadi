<?php
require_once __DIR__ . '/../src/bootstrap.php';

$jenis = in_array($_GET['jenis'] ?? '', ['pemasukan', 'pengeluaran'], true) ? $_GET['jenis'] : null;
$bulan = preg_match('/^\d{4}-\d{2}$/', $_GET['bulan'] ?? '') ? $_GET['bulan'] : null;

try {
    $data = (new Laporan($db, $userId))->semua($jenis, $bulan);
} catch (Exception $e) {
    setPesan('danger', $e->getMessage());
    $data = [];
}

$judul = 'Daftar Transaksi';
$aktif = 'daftar';
require __DIR__ . '/../views/header.php';
?>
<form class="row g-2 mb-3" method="get">
    <div class="col-auto">
        <select name="jenis" class="form-select">
            <option value="">Semua jenis</option>
            <option value="pemasukan" <?= $jenis === 'pemasukan' ? 'selected' : '' ?>>Pemasukan</option>
            <option value="pengeluaran" <?= $jenis === 'pengeluaran' ? 'selected' : '' ?>>Pengeluaran</option>
        </select>
    </div>
    <div class="col-auto"><input type="month" name="bulan" class="form-control" value="<?= e($bulan) ?>"></div>
    <div class="col-auto">
        <button class="btn btn-success">Filter</button>
        <a href="transaksi_list.php" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<div class="card"><div class="table-responsive">
<table class="table table-hover mb-0">
    <thead><tr><th>Tanggal</th><th>Jenis</th><th>Kategori</th><th>Akun</th><th>Catatan</th><th class="text-end">Nominal</th></tr></thead>
    <tbody>
    <?php foreach ($data as $t): ?>
        <tr>
            <td><?= e($t['tanggal']) ?></td>
            <td><span class="badge text-bg-<?= $t['jenis'] === 'pemasukan' ? 'success' : 'danger' ?>"><?= e($t['jenis']) ?></span></td>
            <td><?= e($t['kategori']) ?></td>
            <td><?= e($t['akun']) ?></td>
            <td><?= e($t['catatan']) ?></td>
            <td class="text-end"><?= rupiah((float) $t['nominal']) ?></td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$data): ?>
        <tr><td colspan="6" class="text-center text-muted py-3">Tidak ada transaksi</td></tr>
    <?php endif; ?>
    </tbody>
</table>
</div></div>
<?php require __DIR__ . '/../views/footer.php'; ?>
