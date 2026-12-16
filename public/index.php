<?php
require_once __DIR__ . '/../src/bootstrap.php';

try {
    $laporan = new Laporan($db, $userId);
    $total = $laporan->totalPerJenis();
    $saldo = $laporan->totalSaldo();
    $terbaru = $laporan->terbaru(5);
    $perKategori = $laporan->pengeluaranPerKategori();
    $akunList = (new Akun($db, $userId))->semua();
} catch (Exception $e) {
    setPesan('danger', $e->getMessage());
    $total = ['pemasukan' => 0, 'pengeluaran' => 0];
    $saldo = 0;
    $terbaru = $perKategori = $akunList = [];
}

$judul = 'Dashboard';
$aktif = 'dashboard';
require __DIR__ . '/../views/header.php';
?>
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card text-bg-success h-100"><div class="card-body">
            <div>Total Pemasukan</div>
            <h3><?= rupiah($total['pemasukan']) ?></h3>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card text-bg-danger h-100"><div class="card-body">
            <div>Total Pengeluaran</div>
            <h3><?= rupiah($total['pengeluaran']) ?></h3>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card text-bg-primary h-100"><div class="card-body">
            <div>Saldo Total</div>
            <h3><?= rupiah($saldo) ?></h3>
        </div></div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card"><div class="card-header fw-bold">5 Transaksi Terakhir</div>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead><tr><th>Tanggal</th><th>Kategori</th><th>Akun</th><th class="text-end">Nominal</th></tr></thead>
                <tbody>
                <?php foreach ($terbaru as $t): ?>
                    <tr>
                        <td><?= e($t['tanggal']) ?></td>
                        <td><?= e($t['kategori']) ?></td>
                        <td><?= e($t['akun']) ?></td>
                        <td class="text-end <?= $t['jenis'] === 'pemasukan' ? 'text-success' : 'text-danger' ?>">
                            <?= $t['jenis'] === 'pemasukan' ? '+' : '-' ?><?= rupiah((float) $t['nominal']) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$terbaru): ?>
                    <tr><td colspan="4" class="text-center text-muted py-3">Belum ada transaksi</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div></div>
        <div class="card mt-3"><div class="card-header fw-bold">Saldo per Akun</div>
            <ul class="list-group list-group-flush">
                <?php foreach ($akunList as $a): ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <span><?= e($a['nama']) ?></span><strong><?= rupiah((float) $a['saldo']) ?></strong>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card"><div class="card-header fw-bold">Pengeluaran per Kategori</div>
        <div class="card-body">
            <?php if ($perKategori): ?>
                <canvas id="grafik"></canvas>
            <?php else: ?>
                <p class="text-muted text-center my-3">Belum ada data pengeluaran</p>
            <?php endif; ?>
        </div></div>
    </div>
</div>

<?php if ($perKategori): ?>
<script>
new Chart(document.getElementById('grafik'), {
    type: 'doughnut',
    data: {
        labels: <?= json_encode(array_column($perKategori, 'nama')) ?>,
        datasets: [{ data: <?= json_encode(array_map('floatval', array_column($perKategori, 'total'))) ?> }]
    }
});
</script>
<?php endif; ?>
<?php require __DIR__ . '/../views/footer.php'; ?>
