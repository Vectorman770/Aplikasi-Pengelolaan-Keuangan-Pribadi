<?php
// ============ LP6: INTERFACE (kontrak) ============
interface BisaDicetak  { public function cetak(): string; }
interface BisaDihitung { public function pengaruhSaldo(): float; }

interface RepositoryInterface {
    public function semua(): array;
    public function cari(int $id): ?Entitas;
    public function simpan(Entitas $data): void;
    public function hapus(int $id): void;
}

// ============ LP4: KELAS INDUK ============
abstract class Entitas {
    public function __construct(protected ?int $id = null) {}   // LP5: constructor promotion

    public function getId(): ?int { return $this->id; }
    public function info(): string { return "ID #" . $this->id; }
}

// ============ LP3: ENKAPSULASI (private + getter/setter) ============
class Dompet extends Entitas {
    private string $nama;
    private float $saldoAwal;

    public function __construct(string $nama, float $saldoAwal = 0, ?int $id = null) {
        parent::__construct($id);                 // LP4: panggil konstruktor induk
        $this->setNama($nama);
        $this->setSaldoAwal($saldoAwal);
    }

    public function setNama(string $nama): void {
        if (trim($nama) === '') throw new InvalidArgumentException("Nama dompet wajib diisi");
        $this->nama = trim($nama);
    }
    public function setSaldoAwal(float $saldo): void {
        if ($saldo < 0) throw new InvalidArgumentException("Saldo awal tidak boleh negatif");
        $this->saldoAwal = $saldo;
    }
    public function getNama(): string     { return $this->nama; }
    public function getSaldoAwal(): float { return $this->saldoAwal; }

    // LP4: OVERRIDING (menulis ulang method induk)
    public function info(): string { return parent::info() . " | " . $this->nama; }
}

class Kategori extends Entitas {
    private string $nama;
    private string $jenis;

    public function __construct(string $nama, string $jenis, ?int $id = null) {
        parent::__construct($id);
        if (trim($nama) === '') throw new InvalidArgumentException("Nama kategori wajib diisi");
        if (!in_array($jenis, ['masuk', 'keluar'])) throw new InvalidArgumentException("Jenis harus masuk/keluar");
        $this->nama  = trim($nama);
        $this->jenis = $jenis;
    }
    public function getNama(): string  { return $this->nama; }
    public function getJenis(): string { return $this->jenis; }
}

// ============ LP5: ABSTRACT CLASS + LP6: MULTIPLE INTERFACE ============
// ASOSIASI: Transaksi "memiliki" objek Dompet dan objek Kategori
abstract class Transaksi extends Entitas implements BisaDicetak, BisaDihitung {
    public function __construct(
        protected Dompet $dompet,
        protected Kategori $kategori,
        private float $jumlah,
        protected string $keterangan,
        protected string $tanggal,
        ?int $id = null
    ) {
        parent::__construct($id);
        if ($jumlah <= 0) throw new InvalidArgumentException("Jumlah harus lebih dari 0");
        if ($kategori->getJenis() !== $this->getJenis()) {
            throw new InvalidArgumentException("Kategori tidak sesuai dengan jenis transaksi");
        }
    }

    public function getJumlah(): float      { return $this->jumlah; }
    public function getDompet(): Dompet     { return $this->dompet; }
    public function getKategori(): Kategori { return $this->kategori; }
    public function getKeterangan(): string { return $this->keterangan; }
    public function getTanggal(): string    { return $this->tanggal; }

    abstract public function getJenis(): string;      // wajib diisi kelas anak

    public function cetak(): string {                 // method biasa, diwarisi anak
        return "$this->tanggal - {$this->kategori->getNama()}: " . rupiah($this->jumlah);
    }
}

// LP4: final = kelas ini tidak boleh diwariskan lagi
// LP5: POLIMORFISME -> pengaruhSaldo() sama nama, hasil beda
final class Pemasukan extends Transaksi {
    public function getJenis(): string     { return 'masuk'; }
    public function pengaruhSaldo(): float { return $this->getJumlah(); }     // +
}

final class Pengeluaran extends Transaksi {
    public function getJenis(): string     { return 'keluar'; }
    public function pengaruhSaldo(): float { return -$this->getJumlah(); }    // -
}