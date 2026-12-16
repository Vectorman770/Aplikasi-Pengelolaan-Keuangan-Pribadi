<?php
require_once __DIR__ . '/../src/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $jenis = $_POST['jenis'] ?? '';
        $nominal = (float) ($_POST['nominal'] ?? 0);
        $tanggal = $_POST['tanggal'] ?? '';
        $catatan = trim($_POST['catatan'] ?? '');

        $tglValid = DateTime::createFromFormat('Y-m-d', $tanggal);
        if (!$tglValid || $tglValid->format('Y-m-d') !== $tanggal) {
            throw new Exception('Format tanggal tidak valid');
        }

        $akun = (new Akun($db, $userId))->muat((int) ($_POST['akun_id'] ?? 0));
        $kategori = (new Kategori($db, $userId))->muat((int) ($_POST['kategori_id'] ?? 0));

        // Polymorphism: variabel $transaksi bisa berisi Pemasukan ATAU Pengeluaran
        $transaksi = match ($jenis) {
            'pemasukan'   => new Pemasukan($db, $akun, $kategori, $nominal, $tanggal, $catatan),
            'pengeluaran' => new Pengeluaran($db, $akun, $kategori, $nominal, $tanggal, $catatan),
            default       => throw new Exception('Jenis transaksi tidak valid'),
        };
        $transaksi->simpan();

        setPesan('success', 'Transaksi berhasil disimpan');
        header('Location: transaksi_list.php');
        exit;
    } catch (SaldoTidakCukupException | NominalTidakValidException $e) {
        setPesan('warning', $e->getMessage());
    } catch (Exception $e) {
        setPesan('danger', $e->getMessage());
    }
    header('Location: transaksi_tambah.php');
    exit;
}

$akunList = (new Akun($db, $userId))->semua();
$kategoriList = (new Kategori($db, $userId))->semua();

$judul = 'Tambah Transaksi';
$aktif = 'tambah';
require __DIR__ . '/../views/header.php';
?>
<div class="row justify-content-center"><div class="col-lg-6">
<div class="card"><div class="card-header fw-bold">Tambah Transaksi</div>
<div class="card-body">
<form method="post">
    <div class="mb-3">
        <label class="form-label d-block">Jenis</label>
        <div class="btn-group" role="group">
            <input type="radio" class="btn-check" name="jenis" id="jPengeluaran" value="pengeluaran" checked>
            <label class="btn btn-outline-danger" for="jPengeluaran">Pengeluaran</label>
            <input type="radio" class="btn-check" name="jenis" id="jPemasukan" value="pemasukan">
            <label class="btn btn-outline-success" for="jPemasukan">Pemasukan</label>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label">Akun</label>
        <select name="akun_id" class="form-select" required>
            <?php foreach ($akunList as $a): ?>
                <option value="<?= (int) $a['id'] ?>"><?= e($a['nama']) ?> (<?= rupiah((float) $a['saldo']) ?>)</option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Kategori</label>
        <select name="kategori_id" id="kategori" class="form-select" required>
            <?php foreach ($kategoriList as $k): ?>
                <option value="<?= (int) $k['id'] ?>" data-jenis="<?= e($k['jenis']) ?>"><?= e($k['nama']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Nominal (Rp)</label>
        <input type="number" name="nominal" class="form-control" min="1" step="any" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Tanggal</label>
        <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Catatan</label>
        <input type="text" name="catatan" class="form-control" maxlength="255">
    </div>
    <button class="btn btn-success w-100">Simpan</button>
</form>
</div></div>
</div></div>

<script>
// Hanya tampilkan kategori yang sesuai dengan jenis yang dipilih
const radios = document.querySelectorAll('input[name="jenis"]');
const pilihan = document.getElementById('kategori');
const semua = Array.from(pilihan.options);
function saring() {
    const jenis = document.querySelector('input[name="jenis"]:checked').value;
    pilihan.innerHTML = '';
    semua.filter(o => o.dataset.jenis === jenis).forEach(o => pilihan.appendChild(o));
}
radios.forEach(r => r.addEventListener('change', saring));
saring();
</script>
<?php require __DIR__ . '/../views/footer.php'; ?>
