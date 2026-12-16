<?php
// ======== REPOSITORY: hanya mengurus database (Single Responsibility) ========
class DompetRepository implements RepositoryInterface {
    public function __construct(private PDO $db) {}      // DEPENDENCY: PDO diberikan dari luar

    public function semua(): array {
        $hasil = [];
        foreach ($this->db->query("SELECT * FROM dompet ORDER BY nama") as $r) {
            $hasil[] = new Dompet($r['nama'], $r['saldo_awal'], $r['id']);
        }
        return $hasil;
    }
    public function cari(int $id): ?Entitas {
        $st = $this->db->prepare("SELECT * FROM dompet WHERE id = ?");
        $st->execute([$id]);
        $r = $st->fetch();
        return $r ? new Dompet($r['nama'], $r['saldo_awal'], $r['id']) : null;
    }
    public function simpan(Entitas $data): void {
        if (!$data instanceof Dompet) throw new InvalidArgumentException("Data harus berupa Dompet");
        $this->db->prepare("INSERT INTO dompet (nama, saldo_awal) VALUES (?, ?)")
                 ->execute([$data->getNama(), $data->getSaldoAwal()]);
    }
    public function hapus(int $id): void {
        try {
            $this->db->prepare("DELETE FROM dompet WHERE id = ?")->execute([$id]);
        } catch (PDOException $e) {
            throw new RuntimeException("Dompet masih dipakai transaksi, tidak bisa dihapus");
        }
    }
}

class KategoriRepository implements RepositoryInterface {
    public function __construct(private PDO $db) {}

    public function semua(): array {
        $hasil = [];
        foreach ($this->db->query("SELECT * FROM kategori ORDER BY jenis, nama") as $r) {
            $hasil[] = new Kategori($r['nama'], $r['jenis'], $r['id']);
        }
        return $hasil;
    }
    public function cari(int $id): ?Entitas {
        $st = $this->db->prepare("SELECT * FROM kategori WHERE id = ?");
        $st->execute([$id]);
        $r = $st->fetch();
        return $r ? new Kategori($r['nama'], $r['jenis'], $r['id']) : null;
    }
    public function simpan(Entitas $data): void {
        if (!$data instanceof Kategori) throw new InvalidArgumentException("Data harus berupa Kategori");
        $this->db->prepare("INSERT INTO kategori (nama, jenis) VALUES (?, ?)")
                 ->execute([$data->getNama(), $data->getJenis()]);
    }
    public function hapus(int $id): void {
        try {
            $this->db->prepare("DELETE FROM kategori WHERE id = ?")->execute([$id]);
        } catch (PDOException $e) {
            throw new RuntimeException("Kategori masih dipakai transaksi, tidak bisa dihapus");
        }
    }
}

class TransaksiRepository implements RepositoryInterface {
    // DEPENDENCY: butuh repository dompet & kategori untuk membentuk objek Transaksi
    public function __construct(
        private PDO $db,
        private RepositoryInterface $dompetRepo,
        private RepositoryInterface $kategoriRepo
    ) {}

    private function buat(array $r): Transaksi {
        $dompet   = $this->dompetRepo->cari($r['dompet_id']);
        $kategori = $this->kategoriRepo->cari($r['kategori_id']);
        if (!$dompet instanceof Dompet || !$kategori instanceof Kategori) {
            throw new RuntimeException("Transaksi #{$r['id']} rusak: dompet/kategori tidak ditemukan");
        }
        $data = [$dompet, $kategori, $r['jumlah'], $r['keterangan'] ?? '', $r['tanggal'], $r['id']];
        return $r['jenis'] === 'masuk' ? new Pemasukan(...$data) : new Pengeluaran(...$data);
    }

    public function semua(): array {
        $hasil = [];
        foreach ($this->db->query("SELECT * FROM transaksi ORDER BY tanggal DESC, id DESC") as $r) {
            $hasil[] = $this->buat($r);
        }
        return $hasil;
    }
    public function cari(int $id): ?Entitas {
        $st = $this->db->prepare("SELECT * FROM transaksi WHERE id = ?");
        $st->execute([$id]);
        $r = $st->fetch();
        return $r ? $this->buat($r) : null;
    }
    public function simpan(Entitas $data): void {
        if (!$data instanceof Transaksi) throw new InvalidArgumentException("Data harus berupa Transaksi");
        $this->db->prepare("INSERT INTO transaksi (dompet_id, kategori_id, jenis, jumlah, keterangan, tanggal)
                            VALUES (?, ?, ?, ?, ?, ?)")
                 ->execute([$data->getDompet()->getId(), $data->getKategori()->getId(),
                            $data->getJenis(), $data->getJumlah(), $data->getKeterangan(), $data->getTanggal()]);
    }
    public function hapus(int $id): void {
        $this->db->prepare("DELETE FROM transaksi WHERE id = ?")->execute([$id]);
    }
}

class UserRepository {
    public function __construct(private PDO $db) {}

    public function cariByUsername(string $username): ?array {
        $st = $this->db->prepare("SELECT * FROM users WHERE username = ?");
        $st->execute([$username]);
        return $st->fetch() ?: null;
    }
}

// ======== SERVICE: aturan perhitungan ========
// Bergantung pada INTERFACE, bukan kelas konkret (Dependency Inversion)
class KeuanganService {
    public function __construct(
        private RepositoryInterface $dompetRepo,
        private RepositoryInterface $transaksiRepo
    ) {}

    // Saldo = saldo awal + pengaruh transaksi (polimorfisme: + untuk masuk, - untuk keluar)
    public function saldo(Dompet $dompet): float {
        $saldo = $dompet->getSaldoAwal();
        foreach ($this->transaksiRepo->semua() as $t) {
            if ($t->getDompet()->getId() === $dompet->getId()) {
                $saldo += $t->pengaruhSaldo();
            }
        }
        return $saldo;
    }

    public function totalSaldo(): float {
        $total = 0;
        foreach ($this->dompetRepo->semua() as $d) {
            $total += $this->saldo($d);
        }
        return $total;
    }

    public function total(string $jenis): float {       // total 'masuk' atau 'keluar'
        $total = 0;
        foreach ($this->transaksiRepo->semua() as $t) {
            if ($t->getJenis() === $jenis) $total += $t->getJumlah();
        }
        return $total;
    }
}

// ======== AUTH: hanya urusan login ========
class AuthService {
    public function __construct(private UserRepository $repo) {}

    public function login(string $username, string $password): bool {
        $user = $this->repo->cariByUsername($username);
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user['username'];
            return true;
        }
        return false;
    }
    public function sudahLogin(): bool { return isset($_SESSION['user']); }
    public function logout(): void     { session_destroy(); }
}