<?php
require_once __DIR__ . '/../src/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $nama = trim($_POST['nama'] ?? '');
        $saldo = (float) ($_POST['saldo'] ?? 0);
        if ($nama === '') {
            throw new Exception('Nama akun tidak boleh kosong');
        }
        if ($saldo < 0) {
            throw new NominalTidakValidException('Saldo awal tidak boleh negatif');
        }
        (new Akun($db, $userId))->tambah($nama, $saldo);
        setPesan('success', 'Akun berhasil ditambahkan');
    } catch (Exception $e) {
        setPesan('danger', $e->getMessage());
    }
    header('Location: akun.php');
    exit;
}

$data = (new Akun($db, $userId))->semua();
$judul = 'Akun';
$aktif = 'akun';
require __DIR__ . '/../views/header.php';
?>
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card"><div class="card-header fw-bold">Tambah Akun</div>
        <div class="card-body">
            <form method="post">
                <div class="mb-3"><label class="form-label">Nama akun</label>
                    <input type="text" name="nama" class="form-control" maxlength="50" placeholder="mis. Bank BCA" required></div>
                <div class="mb-3"><label class="form-label">Saldo awal (Rp)</label>
                    <input type="number" name="saldo" class="form-control" min="0" step="any" value="0"></div>
                <button class="btn btn-success w-100">Tambah</button>
            </form>
        </div></div>
    </div>
    <div class="col-lg-8">
        <div class="card"><table class="table mb-0">
            <thead><tr><th>Nama</th><th class="text-end">Saldo</th></tr></thead>
            <tbody>
            <?php foreach ($data as $a): ?>
                <tr><td><?= e($a['nama']) ?></td><td class="text-end"><?= rupiah((float) $a['saldo']) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    </div>
</div>
<?php require __DIR__ . '/../views/footer.php'; ?>
