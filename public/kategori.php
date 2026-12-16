<?php
require_once __DIR__ . '/../src/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $nama = trim($_POST['nama'] ?? '');
        $jenis = $_POST['jenis'] ?? '';
        if ($nama === '') {
            throw new Exception('Nama kategori tidak boleh kosong');
        }
        if (!in_array($jenis, ['pemasukan', 'pengeluaran'], true)) {
            throw new Exception('Jenis kategori tidak valid');
        }
        (new Kategori($db, $userId))->tambah($nama, $jenis);
        setPesan('success', 'Kategori berhasil ditambahkan');
    } catch (Exception $e) {
        setPesan('danger', $e->getMessage());
    }
    header('Location: kategori.php');
    exit;
}

$data = (new Kategori($db, $userId))->semua();
$judul = 'Kategori';
$aktif = 'kategori';
require __DIR__ . '/../views/header.php';
?>
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card"><div class="card-header fw-bold">Tambah Kategori</div>
        <div class="card-body">
            <form method="post">
                <div class="mb-3"><label class="form-label">Nama</label>
                    <input type="text" name="nama" class="form-control" maxlength="50" required></div>
                <div class="mb-3"><label class="form-label">Jenis</label>
                    <select name="jenis" class="form-select">
                        <option value="pengeluaran">Pengeluaran</option>
                        <option value="pemasukan">Pemasukan</option>
                    </select></div>
                <button class="btn btn-success w-100">Tambah</button>
            </form>
        </div></div>
    </div>
    <div class="col-lg-8">
        <div class="card"><table class="table mb-0">
            <thead><tr><th>Nama</th><th>Jenis</th></tr></thead>
            <tbody>
            <?php foreach ($data as $k): ?>
                <tr><td><?= e($k['nama']) ?></td>
                    <td><span class="badge text-bg-<?= $k['jenis'] === 'pemasukan' ? 'success' : 'danger' ?>"><?= e($k['jenis']) ?></span></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    </div>
</div>
<?php require __DIR__ . '/../views/footer.php'; ?>
